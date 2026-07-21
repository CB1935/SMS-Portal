<?php

namespace Modules\PaymentGateway\PaymentGatewayProvider;

use App\Models\BillingRequest;
use Illuminate\Support\Facades\Log;
use Modules\PaymentGateway\Services\PaymentCredentials;

class StripePayment implements PaymentInterface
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
        try {
            $plan = $this->plan;
            $request = $this->request;
            $payment = $this->stripePayment($plan, $request);
            if (isset($payment->id)) {
                $planReq = $this->planReq;
                $planReq->status = 'accepted';
                $planReq->save();
                $user = auth('customer')->user();
                $customer = $user;
                $pre_plan = $customer->plan;
                if ($pre_plan) {
                    $pre_plan->update(['is_current'=>'no']);
                }
                $customer->plan()->create(['is_current'=>'yes','plan_id' => $this->plan->id, 'price' => $this->plan->price,'masking_rate'=>$this->plan->masking_rate,
                    'non_masking_rate'=>$this->plan->non_masking_rate,'module'=>$this->plan->module,'renew_date' => Carbon::now()]);

                BillingRequest::where(['customer_id' => $user->id, 'status' => 'pending'])->update(['status' => 'rejected']);
            }
            $this->redirect_url = null;
            $this->return_view = null;

        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            $this->error_message= $ex->getMessage();
        }
    }

    /*Custom Function*/
    function stripePayment($plan, $req)
    {
        $settings = json_decode(get_settings('local_setting'));
        $currency = strtolower(isset($settings->currency_code) ? $settings->currency_code : 'USD');

        $credentials = json_decode(get_settings('payment_gateway'));
        if (!$credentials->stripe_pub_key || !$credentials->stripe_secret_key) {
            throw new \Exception(trans('Invalid payment'));
        }

        $stripe = new \Stripe\StripeClient($credentials->stripe_secret_key);

        return $stripe->charges->create([
            'amount' => $plan->price * 100,
            'currency' => $currency,
            'source' => $req->stripeToken,
            'description' => 'User:' . auth('customer')->user()->email . ' changed plan to ' . $plan->title,
        ]);
    }
}
