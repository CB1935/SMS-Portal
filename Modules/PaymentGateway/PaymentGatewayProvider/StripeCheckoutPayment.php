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
                    'currency' => 'aud',
                    'product' => $product->id,
                ]);
                $checkout_session = \Stripe\Checkout\Session::create([
                    'line_items' => [[
                        'price' => $price->id,
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => $success,
                    'cancel_url' => route('paymentgateway::payment.process.cancel'),
                ]);
            }else{
                if (substr($recurring_type, -2) === 'ly') {
                    $recurring_type = substr($recurring_type, 0, -2);
                }

            $price= $stripe->prices->create([
                    'unit_amount' => $this->plan->price *100,
                    'currency' => 'aud',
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
            $planReq = BillingRequest::where('id',$this->planReq->id)->first();
            $planReq->status = 'accepted';
            $planReq->save();

            $transaction= Transactions::where('ref_id',$planReq->id)->first();
            $transaction->status='paid';
            $transaction->save();


            $user = Customer::find($planReq->customer_id);
            $pre_plan = $user->plan;
            $wallet = $user->wallet()->first();

            // $plan = Plan::find($planReq->plan_id);
            $plan = $this->plan;

            if ($pre_plan) {
                $pre_plan->update(['is_current' => 'no']);
            }

            if ($plan->recurring_type == 'weekly') {
                $time = \Illuminate\Support\Carbon::now()->addWeek();
            } else if ($plan->recurring_type == 'monthly') {
                $time = \Carbon\Carbon::now()->addMonth();
            } else if ($plan->recurring_type == 'yearly') {
                $time = Carbon::now()->addYear();
            } else if ($plan->recurring_type == 'custom') {
                $date = json_decode($plan->custom_date);
                $time = isset($date->from) ? new \DateTime($date->from) : '';
            }

            $user->plan()->create([
                'is_current' => 'yes', 'price' => $plan->price, 'expire_date' => $time, 'plan_id' => $plan->id,
                'sms_sending_limit' => $plan->sms_sending_limit, 'max_contact' => $plan->max_contact, 'contact_group_limit' => $plan->contact_group_limit,
                'sms_unit_price' => $plan->sms_unit_price, 'free_sms_credit' => $plan->free_sms_credit, 'country' => $plan->country, 'coverage_ids' => $plan->coverage_ids,
                'api_availability' => $plan->api_availability, 'sender_id_verification' => $plan->sender_id_verification,
                'unlimited_sms_send' => $plan->unlimited_sms_send, 'unlimited_contact' => $plan->unlimited_contact, 'unlimited_contact_group' => $plan->unlimited_contact_group,
                'dlt' => $plan->dlt,
                'plan_type' => $plan->plan_use_type,
                'status' => 'accepted',
                'renew_date' => Carbon::now(),
                'current_credit' => $wallet->credit + $plan->free_sms_credit,
                'current_credit_date' => now()->format('Y-m-d H:i:s'),
            ]);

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
