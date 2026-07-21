<?php

namespace Modules\PaymentGateway\NumberPurchaseGateway;

use Illuminate\Support\Facades\Log;
use App\Models\Customer;
use App\Models\Transactions;
use Carbon\Carbon;

class StripeCheckoutPayment implements PaymentInterface
{
    public $numberReq;
    public $redirect_url;
    public $error_message;
    public $return_view;
    public $will_redirect = false;

    public function __construct()
    {

    }

    public function pay()
    {
        // TODO: Implement pay() method.
    }

    public function number_request($numberReq)
    {
        $this->numberReq = $numberReq;
        return $this;
    }

    public function getCredentials()
    {
        $credentials = json_decode(get_settings('payment_gateway'));
        if (!$credentials->stripe_pub_key || !$credentials->stripe_secret_key) {
            throw new \Exception('Credentials not found. Please contact with the administrator');
        }
        return $credentials;
    }

    public function request($request)
    {
        $this->request = $request;
        return $this;
    }

    public function number($number)
    {
        $this->number = $number;
        return $this;
    }

    public function will_redirect()
    {
        // TODO: Implement will_redirect() method.
        return $this->will_redirect;
    }

    public function redirect_url()
    {
        // TODO: Implement redirect_url() method.
        return $this->redirect_url;
    }

    public function return_view()
    {
        // TODO: Implement redirect_url() method.
        return $this->return_view;
    }

    public function error_message()
    {
        // TODO: Implement error_message() method.
        return $this->error_message;
    }

    public function process()
    {

        try {
            $credentials= $this->getCredentials();
            $settings = json_decode(get_settings('local_setting'));
            $currency = strtolower(isset($settings->currency_code) ? $settings->currency_code : 'USD');

            \Stripe\Stripe::setApiKey($credentials->stripe_secret_key);
            $success = route('customer.numbers.purchase.bypayment');

            $stripe = new \Stripe\StripeClient(
                $credentials->stripe_secret_key
            );

            if (!empty($this->number->stripe_product_id)) {
                $product = $stripe->products->retrieve($this->number->stripe_product_id);
            } else {
                $product = $stripe->products->create([
                    'name' => 'number_' . $this->numberReq->id,
                ]);

                $this->number->stripe_product_id = $product->id;
                $this->number->save();
            }

            $auth_customer = Customer::where('id', $this->numberReq->customer_id)->first();
            $stripe_customerId = $auth_customer->settings()->where('name', 'stripe_customerId')->value('value');

           $price= $stripe->prices->create([
                'unit_amount' => $this->number->sell_price *100,
                'currency' => $currency,
                'recurring' => ['interval' => 'month'],
                'product' => $product->id,
                'metadata' => ['number_id' => $this->number->id,'customer'=>$auth_customer->id],
            ]);



        if ($stripe_customerId) {
            try {
                $customer = $stripe->customers->retrieve($stripe_customerId);
            } catch (\Stripe\Exception\InvalidRequestException $e) {

                $customer = $stripe->customers->create([
                    'email' => $auth_customer->email,
                    'name' => $auth_customer->fullName,
                ]);


                $setting = $auth_customer->settings()->firstOrNew(['name' => 'stripe_customerId']);
                $setting->value = $customer->id;
                $setting->save();
                cache()->flush();
            }
        } else {

            $customer = $stripe->customers->create([
                'email' => $auth_customer->email,
                'name' => $auth_customer->fullName,
            ]);

            $setting = $auth_customer->settings()->firstOrNew(['name' => 'stripe_customerId']);
            $setting->value = $customer->id;
            $setting->save();
            cache()->flush();
        }

            $checkout_session = \Stripe\Checkout\Session::create([
                'line_items' => [[
                    'price' => $price->id,
                    'quantity' => 1,
                ]],
                'mode' => 'subscription',
                'customer'=>$customer->id,
                'metadata' => ['number_id' => $this->number->id,'customer'=>$auth_customer->id],
                'success_url' => $success."?session_id={CHECKOUT_SESSION_ID}",
                // 'cancel_url' => route('paymentgateway::payment.number.process.cancel'),
                'cancel_url' => route('paymentgateway::number.payment.process.cancel'),
            ]);

            $number_request = $auth_customer->number_requests->where('id',$this->numberReq->id)->first();

            $isAssigned = $auth_customer->numbers->where('number_id', $this->number->id)->first();

            $number_request->status='accepted';
            $number_request->save();


            if($number_request->status=='accepted') {
                $transactions = Transactions::where('ref_id', $number_request->id)->first();
                if ($transactions) {
                    $transactions->status = 'paid';
                    $transactions->save();
                }
            }

            // $time = Carbon::now()->addYears(10);
            $time = Carbon::now()->addMonth();


            if ($isAssigned){
                // $isAssigned->update(['expire_date'=>$time]);
                if ($isAssigned->expire_date > now()) {
                    $expireDate = Carbon::parse($isAssigned->expire_date);
                    $isAssigned->update(['expire_date'=>$expireDate->addMonth()]);
                }else {
                    $isAssigned->update(['expire_date'=>$time]);
                }
            }else {
                $auth_customer->numbers()->create(['number_id' => $this->number->id,'dynamic_gateway_id'=>$this->number->dynamic_gateway_id ,'number' => $this->number->number, 'expire_date' => $time, 'cost' => $this->number->sell_price,
                    'sms_capability'=>$this->number->sms_capability,'mms_capability'=>$this->number->mms_capability,'voice_capability'=>$this->number->voice_capability,
                    'whatsapp_capability'=>$this->number->whatsapp_capability]);
            }

            $this->redirect_url = $checkout_session->url;
            $this->will_redirect = true;
            $this->return_view = null;

        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            $this->error_message= $ex->getMessage();
        }
    }

    /*Custom Function*/

}
