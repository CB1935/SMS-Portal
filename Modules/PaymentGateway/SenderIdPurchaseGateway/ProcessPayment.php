<?php

namespace Modules\PaymentGateway\SenderIdPurchaseGateway;

class ProcessPayment
{


    private $gateway;
    public $sender_id;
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

    public function senderId($number)
    {
        $this->sender_id = $number;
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
            $gateway->senderId($this->sender_id);
        } else if ($this->gateway == 'card') {
            $gateway = new StripePayment();
            $gateway->senderId($this->sender_id);
            $gateway->request($this->request);
        }else if ($this->gateway == 'paytm') {
            $gateway = new PaytmPayment();
            $gateway->senderId($this->sender_id);;
        }else if ($this->gateway == 'paystack') {
            $gateway = new PaystackPayment();
            $gateway->senderId($this->sender_id);
        }else if ($this->gateway == 'mollie') {
            $gateway = new MolliePayment();
            $gateway->senderId($this->sender_id);
        }else if ($this->gateway == 'stripe_checkout') {
            $gateway = new StripeCheckoutPayment();
            $gateway->senderId($this->sender_id);
        }else if ($this->gateway == 'iyzico') {
            $gateway = new IyzicoPayment();
            $gateway->senderId($this->sender_id);
            $gateway->request($this->request);
        }else if ($this->gateway == 'authorize_net') {
            $gateway = new AuthorizeNetPayment();
            $gateway->senderId($this->sender_id);
        }else if ($this->gateway == 'sslcommerz') {
            $gateway = new SSLCommerz();
            $gateway->senderId($this->sender_id);
            $gateway->request($this->request);
        }else if ($this->gateway == 'uddoktapay') {
            $gateway = new Uddoktapay();
            $gateway->senderId($this->sender_id);
            $gateway->request($this->request);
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
