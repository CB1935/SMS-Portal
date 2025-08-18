<?php

namespace Modules\PaymentGateway\NumberPurchaseGateway;

use App\Models\BillingRequest;
use App\Models\Number;
use App\Models\NumberRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\PaymentGateway\Services\PaymentCredentials;
use Omnipay\Omnipay;
use PayPal\Api\Payment;

class PayPalPayment implements PaymentInterface
{
    public $paymentId;
    public $request;
    public $number;
    public $redirect_url;
    public $error_message;
    public $return_view;
    public $will_redirect= false;
    private $gateway;

    public function __construct()
    {
        $credentials = PaymentCredentials::get();
        if (!isset($credentials) || !isset($credentials->paypal_payment_mode) || !$credentials->paypal_payment_mode || (!$credentials->paypal_client_id || !$credentials->paypal_client_secret)) {
            throw new \Exception('Credentials not found. Please contact with the administrator');
        }
        $mode=isset($credentials->paypal_payment_mode) && $credentials->paypal_payment_mode && $credentials->paypal_payment_mode=='live'?'false':'true';
        $this->gateway = Omnipay::create('PayPal_Rest');
        $this->gateway->setClientId($credentials->paypal_client_id);
        $this->gateway->setSecret($credentials->paypal_client_secret);
        $this->gateway->setTestMode($mode);

    }

    public function pay()
    {
        // TODO: Implement pay() method.
    }

    public function number_request($numberReq){
        $this->numberReq = $numberReq;
        return $this;
    }

    public function request($request)
    {
        $this->paymentId = $request->paymentId;
        $this->request = $request;
        return $this;
    }

    public function number($number)
    {
        $this->number = $number;
        return $this;
    }

    public function getCredentials()
    {
        $credentials = json_decode(get_settings('payment_gateway'));
        if (!isset($credentials) || (!$credentials->paypal_client_id || !$credentials->paypal_client_secret)) {
            throw new \Exception('Credentials not found. Please contact with the administrator');
        }
        return $credentials;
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
            $response = $this->gateway->purchase(array(
                'amount' => $this->number->sell_price,
                'currency' => 'USD',
                'returnUrl' => route('paymentgateway::number.payment.process.success', ['number' => $this->numberReq->id, 'user' => $this->numberReq->customer_id]),
                'cancelUrl' => route('paymentgateway::number.payment.process.cancel'),
            ))->send();

            if ($response->isRedirect()) {
                $this->redirect_url = $response->redirect();
                $this->will_redirect = true;
                $this->return_view = null;

                // this will automatically forward the customer
            } else {
                Log::error($response->getMessage());
                $this->error_message = $response->getMessage();
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            $this->error_message = $e->getMessage();
        }

    }


}
