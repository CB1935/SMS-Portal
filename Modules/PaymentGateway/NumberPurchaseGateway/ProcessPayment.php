<?php

namespace Modules\PaymentGateway\NumberPurchaseGateway;

class ProcessPayment
{


    private $gateway;
    public $number;
    public $numberReq;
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

    public function number($number)
    {
        $this->number = $number;
        return $this;
    }
    public function numberRequest($numberReq){
        $this->numberReq = $numberReq;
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
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
        } else if ($this->gateway == 'card') {
            $gateway = new StripePayment();
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
        }else if ($this->gateway == 'paytm') {
            $gateway = new PaytmPayment();
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
        }else if ($this->gateway == 'paystack') {
            $gateway = new PaystackPayment();
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
        }else if ($this->gateway == 'mollie') {
            $gateway = new MolliePayment();
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
        }else if ($this->gateway == 'stripe_checkout') {
            $gateway = new StripeCheckoutPayment();
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
        }else if ($this->gateway == 'iyzico') {
            $gateway = new IyzicoPayment();
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
        }else if ($this->gateway == 'authorize_net') {
            $gateway = new AuthorizeNetPayment();
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
        }else if ($this->gateway == 'sslcommerz') {
            $gateway = new SSLCommerz();
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
        }else if ($this->gateway == 'uddoktapay') {
            $gateway = new Uddoktapay();
            $gateway->number($this->number);
            $gateway->request($this->request);
            $gateway->number_request($this->numberReq);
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
