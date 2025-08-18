<?php

namespace Modules\PaymentGateway\PaymentGatewayProvider;

use App\Models\BillingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PayPal\Api\Payment;

class AdminCredentials implements CredentialsInterface
{

    public function get()
    {
        $credentials = json_decode(get_settings('payment_gateway'));

        return $credentials;
    }
}
