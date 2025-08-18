<?php

namespace Modules\PaymentGateway\TopUpProvider;

class ProcessPayment
{


    private $gateway;
    public $credit;
    public $amount;
    public $credit_type;
    public $request;
    public $redirect_url;
    public $error_message;
    public $return_view;
    public $will_redirect= false;

    public function __construct()
    {

    }

    public function set_gateway($gateway)
    {
        $this->gateway = $gateway;
        return $this;
    }

    public  function topUpReq($topup){
        $this->topup_request=$topup;
        return $this;
    }
    public function credit($credit)
    {
        $this->credit = $credit;
        return $this;
    }

    public function amount($amount)
    {
        $this->amount = $amount;
        return $this;
    }
    public function creditType($creditType)
    {
        $this->credit_type = $creditType;
        return $this;
    }

    public function request($request)
    {
        $this->request = $request;
        return $this;
    }

    public function process()
    {
        if ($this->gateway == 'paypal') {
            $gateway = new PayPalPayment();
            $gateway->amount($this->amount);
            $gateway->request($this->request);
            $gateway->topUpRequest($this->topup_request);
        } else if ($this->gateway == 'card') {
            $gateway = new StripePayment();
            $gateway->amount($this->amount);
            $gateway->request($this->request);
            $gateway->topUpRequest($this->topup_request);
        }else if ($this->gateway == 'paytm') {
            $gateway = new PaytmPayment();
            $gateway->amount($this->amount);
            $gateway->request($this->request);
            $gateway->topUpRequest($this->topup_request);
        }else if ($this->gateway == 'paystack') {
            $gateway = new PaystackPayment();
            $gateway->amount($this->amount);
            $gateway->request($this->request);
            $gateway->topUpRequest($this->topup_request);
        }else if ($this->gateway == 'mollie') {
            $gateway = new MolliePayment();
            $gateway->amount($this->amount);
            $gateway->credit($this->credit);
            $gateway->request($this->request);
            $gateway->creditType($this->credit_type);
            $gateway->topUpRequest($this->topup_request);
        }else if ($this->gateway == 'stripe_checkout') {
            $gateway = new StripeCheckoutPayment();
            $gateway->amount($this->amount);
            $gateway->request($this->request);
            $gateway->topUpRequest($this->topup_request);
        }else if ($this->gateway == 'iyzico') {
            $gateway = new IyzicoPayment();
            $gateway->amount($this->amount);
            $gateway->credit($this->credit);
            $gateway->request($this->request);
            $gateway->creditType($this->credit_type);
            $gateway->topUpRequest($this->topup_request);
        }else if ($this->gateway == 'authorize_net') {
            $gateway = new AuthorizeNetPayment();
            $gateway->amount($this->amount);
            $gateway->credit($this->credit);
            $gateway->request($this->request);
            $gateway->creditType($this->credit_type);
            $gateway->topUpRequest($this->topup_request);
        }else if ($this->gateway == 'sslcommerz') {
            $gateway = new SSLCommerz();
            $gateway->amount($this->amount);
            $gateway->topUpRequest($this->topup_request);
            $gateway->credit($this->credit);
            $gateway->request($this->request);
            $gateway->creditType($this->credit_type);
        }else if ($this->gateway == 'uddoktapay') {
            $gateway = new UddoktaPay();
            $gateway->amount($this->amount);
            $gateway->topUpRequest($this->topup_request);
            $gateway->credit($this->credit);
            $gateway->request($this->request);
            $gateway->creditType($this->credit_type);
        }

        $payment = new Payment($gateway);
        $payment->trigger();

        $this->redirect_url =$payment->gateway->redirect_url();
        $this->will_redirect =$payment->gateway->will_redirect();
        $this->error_message =$payment->gateway->error_message();
        $this->return_view =$payment->gateway->return_view();

        return $this;

    }

}
