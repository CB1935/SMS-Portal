<?php

namespace Modules\PaymentGateway\PaymentGatewayProvider;

use Illuminate\Support\Facades\Log;
use Modules\PaymentGateway\Services\PaymentCredentials;
use App\Models\BillingRequest;
use App\Models\Transactions;
use App\Models\Customer;
use App\Models\Plan;
use Carbon\Carbon;
class StripeCheckoutPayment implements PaymentInterface
{
    public $planReq;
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

    public function plan_request($planReq)
    {
        $this->planReq = $planReq;
        return $this;
    }

    public function getCredentials()
    {
        $credentials= PaymentCredentials::get();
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

    public function plan($plan)
    {
        $this->plan = $plan;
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
//        dd('lol');
        try {
            $credentials= $this->getCredentials();
            $settings = json_decode(get_settings('local_setting'));
            $currency = strtolower(isset($settings->currency_code) ? $settings->currency_code : 'USD');

            \Stripe\Stripe::setApiKey($credentials->stripe_secret_key);
            $success = route('customer.billing.index');

            $stripe = new \Stripe\StripeClient(
                $credentials->stripe_secret_key
            );

           $product= $stripe->products->create([
                'name' => 'PLAN_'.$this->planReq->id,
            ]);


            $recurring_type = $this->plan->recurring_type;

            if ($recurring_type == 'custom') {
                $price= $stripe->prices->create([
                    'unit_amount' => $this->plan->price *100,
                    'currency' => $currency,
                    'product' => $product->id,
                ]);
                $checkout_session = \Stripe\Checkout\Session::create([
                    'line_items' => [[
                        'price' => $price->id,
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => $success."?session_id={CHECKOUT_SESSION_ID}",
                    'cancel_url' => route('paymentgateway::payment.process.cancel'),
                    'metadata' => ['planReq' => $this->planReq->id],
                ]);
            }else{
                if (substr($recurring_type, -2) === 'ly') {
                    $recurring_type = substr($recurring_type, 0, -2);
                }

            $price= $stripe->prices->create([
                    'unit_amount' => $this->plan->price *100,
                    'currency' => $currency,
                    'product' => $product->id,
                    'recurring' => ['interval' => $recurring_type],
                    'metadata' => ['planReq' => $this->planReq->id],
                ]);


                $checkout_session = \Stripe\Checkout\Session::create([
                    'line_items' => [[
                        'price' => $price->id,
                        'quantity' => 1,
                    ]],
                    'mode' => 'subscription',
                    'success_url' => $success."?session_id={CHECKOUT_SESSION_ID}",
                    'cancel_url' => route('paymentgateway::payment.process.cancel'),
                    'metadata' => ['planReq' => $this->planReq->id],
                ]);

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
