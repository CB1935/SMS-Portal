<?php
namespace Modules\PaymentGateway\Services;

use Modules\PaymentGateway\PaymentGatewayProvider\AdminCredentials;

class PaymentCredentials{

    public static function resolveFacade($name){
        return app()[$name];
    }

    public static function __callStatic($method, $arguments)
    {
        return self::resolveFacade('PaymentCredentials')->$method(...$arguments);
    }
}
