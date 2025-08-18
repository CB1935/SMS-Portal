<?php

namespace Modules\PaymentGateway\PaymentGatewayProvider;

use App\Models\BillingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PayPal\Api\Payment;

class ResellerCustomerCredentials implements CredentialsInterface
{

    public function get()
    {
        $reseller = \App\Models\Customer::where('id', auth('customer')->user()->admin_id)->with('settings')->first();
        $gateway=$reseller->settings->where('name', 'payment_gateway_values')->first();
        $credentials=isset($gateway->value)?json_decode($gateway->value):'';
        return $credentials;
    }
}
