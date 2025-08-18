<?php

namespace Modules\PaymentGateway\TopUpProvider;

use App\Models\BillingRequest;
use App\Models\TopUpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\PaymentGateway\Services\PaymentCredentials;

class SSLCommerz implements PaymentInterface
{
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

    public function getCredentials()
    {
        $credentials= PaymentCredentials::get();

        if (!isset($credentials->sslcommerz_status) || !$credentials->sslcommerz_store_id || $credentials->sslcommerz_status != 'active' ||
            !isset($credentials->sslcommerz_store_password) || !isset($credentials->sslcommerz_url)) {
            throw new \Exception('Credentials not found. Please contact with the administrator');
        }
        return $credentials;
    }

    public function topUpRequest($topup_request){
        $this->topup_request=$topup_request;
        return $this;
    }
    public function request($request)
    {
        $this->request = $request;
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
        $customer= auth('customer')->user();
        try {
            if (!$this->request->payment_number) {
                throw new \Exception('Phone number not found, provide phone number and try again');
            }

            $credentials = $this->getCredentials();

            $post_data = array();
            $post_data['store_id'] = $credentials->sslcommerz_store_id;
            $post_data['store_passwd'] = $credentials->sslcommerz_store_password;
            $post_data['total_amount'] = $this->amount;
            $post_data['currency'] = "BDT";
            $post_data['tran_id'] = "SSLCZ_TEST_" . uniqid();
            $post_data['success_url'] = route('paymentgateway::topup.ssl.success');
            $post_data['fail_url'] =  route('paymentgateway::payment.process.cancel');
            $post_data['cancel_url'] = route('paymentgateway::payment.process.cancel');

# EMI INFO
            $post_data['emi_option'] = "1";
            $post_data['emi_max_inst_option'] = "9";
            $post_data['emi_selected_inst'] = "9";

# CUSTOMER INFORMATION
            $post_data['cus_name'] = $customer->fullname;
            $post_data['cus_email'] = $customer->email;
            $post_data['cus_add1'] = "Demo-".$customer->id;
            $post_data['cus_add2'] = "Dhaka";
            $post_data['cus_city'] = "Dhaka";
            $post_data['cus_state'] = "Dhaka";
            $post_data['cus_postcode'] = "1000";
            $post_data['cus_country'] = "Bangladesh";
            $post_data['cus_phone'] = $this->request->payment_number;
            $post_data['cus_fax'] = $this->request->payment_number;

# SHIPMENT INFORMATION
            $post_data['ship_name'] = "Store Test";
            $post_data['ship_add1 '] = "A";
            $post_data['ship_add2'] = "B";
            $post_data['ship_city'] = "C";
            $post_data['ship_state'] = "D";
            $post_data['ship_postcode'] = "0000";
            $post_data['ship_country'] = "E";
            $post_data['shipping_method'] = "NO";

# OPTIONAL PARAMETERS
            $post_data['value_a'] =  $customer->id;
            $post_data['value_b'] =  $this->topup_request->id;
            $post_data['product_name'] = $this->credit_type;
            $post_data['product_category'] = $this->credit_type;
            $post_data['product_profile'] = "general";

            $post_data['product_amount'] = $this->amount;
            $post_data['vat'] = "0";
            $post_data['discount_amount'] = "0";
            $post_data['convenience_fee'] = "0";


//            $direct_api_url = "https://sandbox.sslcommerz.com/gwprocess/v4/api.php";
            $direct_api_url = $credentials->sslcommerz_url;

            $handle = curl_init();
            curl_setopt($handle, CURLOPT_URL, $direct_api_url);
            curl_setopt($handle, CURLOPT_TIMEOUT, 30);
            curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 30);
            curl_setopt($handle, CURLOPT_POST, 1);
            curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, FALSE); # KEEP IT FALSE IF YOU RUN FROM LOCAL PC


            $content = curl_exec($handle);
            $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);
            $info = json_decode($content);
            if(isset($info->status) && $info->status=='FAILED'){
                throw new \Exception(isset($info->failedreason)?$info->failedreason:'FAILED TO CONNECT WITH SSLCOMMERZ API');
            }
            if($code == 200 && !( curl_errno($handle))) {
                curl_close( $handle);
                $sslcommerzResponse = $content;
            } else {
                throw new \Exception('FAILED TO CONNECT WITH SSLCOMMERZ API');
                curl_close( $handle);
            }

# PARSE THE JSON RESPONSE
            $sslcz = json_decode($sslcommerzResponse, true );

            $this->redirect_url = $sslcz['GatewayPageURL'];
            $this->will_redirect = true;
            $this->return_view = null;
        }catch(\Exception $ex){
            Log::error($ex);
            $this->error_message= $ex->getMessage();
        }
    }

}


