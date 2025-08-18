<div class="row mb-5">
    <div class="col-5 col-sm-3">
        <div class="nav flex-column nav-tabs h-100" id="vert-tabs-tab" role="tablist" aria-orientation="vertical">
            @if(isset($gateway) && in_array('paypal', $gateway))
                <a class="nav-link " id="vert-tabs-home-tab" data-toggle="pill" href="#vert-tabs-home"
                   role="tab" aria-controls="vert-tabs-home" aria-selected="true">{{trans('Paypal')}}</a>
            @endif
            @if(isset($gateway) && in_array('stripe', $gateway))
                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-profile"
                   role="tab" aria-controls="vert-tabs-profile" aria-selected="false">{{trans('Stripe')}}</a>
            @endif
            @if(isset($gateway) && in_array('paytm', $gateway))
                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-paytm"
                   role="tab" aria-controls="vert-tabs-paytm" aria-selected="false">{{trans('Paytm')}}</a>
            @endif
            @if(isset($gateway) && in_array('mollie', $gateway))
                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-mollie"
                   role="tab" aria-controls="vert-tabs-mollie" aria-selected="false">{{trans('Mollie')}}</a>
            @endif
            @if(isset($gateway) && in_array('paystack', $gateway))
                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-paystack"
                   role="tab" aria-controls="vert-tabs-paystack" aria-selected="false">{{trans('PayStack')}}</a>
            @endif
            @if(isset($gateway) && in_array('flutterwave', $gateway))
                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-flutter_wave"
                   role="tab" aria-controls="vert-tabs-flutter_wave" aria-selected="false">{{trans('Flutterwave')}}</a>
            @endif
            @if(isset($gateway) && in_array('voguepay', $gateway))
                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-vogue_pay"
                   role="tab" aria-controls="vert-tabs-vogue_pay" aria-selected="false">{{trans('VoguePay')}}</a>
            @endif

            @if(isset($gateway) && in_array('iyzico', $gateway))
                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-iyzico" role="tab"
                   aria-controls="vert-tabs-iyzico" aria-selected="false">{{trans('Iyzico')}}</a>
            @endif
            @if(isset($gateway) && in_array('authorize_net', $gateway))
                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-authorize_net"
                   role="tab" aria-controls="vert-tabs-authorize_net"
                   aria-selected="false">{{trans('Authorize Net')}}</a>
            @endif
            @if(isset($gateway) && in_array('coinpayment', $gateway))
                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-coinpay" role="tab"
                   aria-controls="vert-tabs-authorize_net" aria-selected="false">{{trans('Coin Payment')}}</a>
                @endif
                @if(isset($gateway) && in_array('sslcommerz', $gateway))
                    <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-sslcommerz"
                       role="tab" aria-controls="vert-tabs-sslcommerz" aria-selected="false">{{trans('SSLCommerz')}}</a>
                @endif
                @if(isset($gateway) && in_array('uddoktapay', $gateway))
                    <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-uddoktapay"
                       role="tab" aria-controls="vert-tabs-uddoktapay" aria-selected="false">{{trans('SMSFromPay')}}</a>
                @endif

                <a class="nav-link" id="vert-tabs-profile-tab" data-toggle="pill" href="#vert-tabs-offline"
               role="tab" aria-controls="vert-tabs-offline" aria-selected="false">{{trans('Offline')}}</a>
        </div>
    </div>

    <div class="col-7 col-sm-9">
        <div class="tab-content" id="vert-tabs-tabContent">
            <div class="tab-pane text-left fade  show" id="vert-tabs-home" role="tabpanel"
                 aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="paypal_client_id">@lang('Client ID')</label>
                            <input
                                value="{{isset($gateway_values->paypal_client_id)?$gateway_values->paypal_client_id:''}}"
                                type="text" name="paypal_client_id" class="form-control" id="paypal_client_id"
                                placeholder="@lang('Client ID')">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="paypal_client_secret">@lang('Client Secret')</label>
                            <input
                                value="{{isset($gateway_values->paypal_client_secret)?$gateway_values->paypal_client_secret:''}}"
                                type="text" name="paypal_client_secret" class="form-control" id="paypal_client_secret"
                                placeholder="@lang('Client Secret')">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="paypal_client_secret">@lang('Payment Mode')</label>
                            <select name="paypal_payment_mode" class="form-control" id="">
                                <option
                                    {{isset($gateway_values->paypal_payment_mode) && $gateway_values->paypal_payment_mode=='sanbox'?'selected':''}} value="sanbox">{{trans('Sanbox')}}</option>
                                <option
                                    {{isset($gateway_values->paypal_payment_mode) && $gateway_values->paypal_payment_mode=='live'?'selected':''}} value="live">{{trans('Live')}}</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="paypal_client_secret">@lang('Paypal Status')</label>
                            <select name="paypal_status" class="form-control" id="">
                                <option
                                    {{isset($gateway_values->paypal_status) && $gateway_values->paypal_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->paypal_status) && $gateway_values->paypal_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="vert-tabs-profile" role="tabpanel" aria-labelledby="vert-tabs-profile-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="stripe_pub_key">@lang('Publishable key')</label>
                            <input
                                value="{{isset($gateway_values->stripe_pub_key)?$gateway_values->stripe_pub_key:''}}"
                                type="text" name="stripe_pub_key" class="form-control" id="stripe_pub_key"
                                placeholder="@lang('Publishable key')">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="stripe_secret_key">@lang('Secret Key')</label>
                            <input
                                value="{{isset($gateway_values->stripe_secret_key)?$gateway_values->stripe_secret_key:''}}"
                                type="text" name="stripe_secret_key" class="form-control" id="stripe_secret_key"
                                placeholder="@lang('Secret Key')">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="">@lang('Stripe Status')</label>
                            <select name="stripe_status" class="form-control" id="">
                                <option
                                    {{isset($gateway_values->stripe_status) &&$gateway_values->stripe_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->stripe_status) && $gateway_values->stripe_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane text-left fade " id="vert-tabs-paytm" role="tabpanel"
                 aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="paytm_environment">{{trans('Environment')}}</label>
                            <select id="paytm_environment" name="paytm_environment"
                                    class="form-control">
                                <option
                                    {{isset($gateway_values->paytm_environment) && $gateway_values->paytm_environment=='staging'?'selected':''}} value="staging">{{trans('Staging')}}</option>
                                <option
                                    {{isset($gateway_values->paytm_environment) && $gateway_values->paytm_environment=='production'?'selected':''}}  value="production">{{trans('Production')}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Merchant ID')}}</label>
                            <input
                                value="{{isset($gateway_values->paytm_mid)?$gateway_values->paytm_mid:''}}"
                                type="text" name="paytm_mid"
                                class="form-control"
                                placeholder="{{trans('Merchant ID')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Secret Key')}}</label>
                            <input
                                value="{{isset($gateway_values->paytm_secret_key)?$gateway_values->paytm_secret_key:''}}"
                                type="text" name="paytm_secret_key"
                                class="form-control"
                                placeholder="{{trans('Secret Key')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Website')}}</label>
                            <input
                                value="{{isset($gateway_values->paytm_website)?$gateway_values->paytm_website:''}}"
                                type="text" name="paytm_website"
                                class="form-control"
                                placeholder="{{trans('Website')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Transaction URL')}}</label>
                            <input
                                value="{{isset($gateway_values->paytm_txn_url)?$gateway_values->paytm_txn_url:''}}"
                                type="text" name="paytm_txn_url"
                                class="form-control"
                                placeholder="{{trans('Transaction URL')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label
                                for="paytm_status">{{trans('Status')}}</label>
                            <select id="paytm_status" name="paytm_status"
                                    class="form-control">
                                <option
                                    {{isset($gateway_values->paytm_status) && $gateway_values->paytm_status=='inactive'?'selected':''}}  value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->paytm_status) && $gateway_values->paytm_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane text-left fade " id="vert-tabs-mollie" role="tabpanel"
                 aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Api key')}}</label>
                            <input
                                value="{{isset($gateway_values->mollie_api_key)?$gateway_values->mollie_api_key:''}}"
                                type="text" name="mollie_api_key"
                                class="form-control"
                                placeholder="{{trans('Api key')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label
                                for="mollie_status">{{trans('Status')}}</label>
                            <select id="mollie_status" name="mollie_status"
                                    class="form-control">
                                <option
                                    {{isset($gateway_values->mollie_status) && $gateway_values->mollie_status=='inactive'?'selected':''}}  value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->mollie_status) && $gateway_values->mollie_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane text-left fade " id="vert-tabs-paystack" role="tabpanel"
                 aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Public Key')}}</label>
                            <input
                                value="{{isset($gateway_values->paystack_public_key)?$gateway_values->paystack_public_key:''}}"
                                type="text" name="paystack_public_key"
                                class="form-control"
                                placeholder="{{trans('Public Key')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Secret key')}}</label>
                            <input
                                value="{{isset($gateway_values->paystack_secret_key)?$gateway_values->paystack_secret_key:''}}"
                                type="text" name="paystack_secret_key"
                                class="form-control"
                                placeholder="{{trans('Secret key')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Payment URL')}}</label>
                            <input
                                value="{{isset($gateway_values->paystack_payment_url)?$gateway_values->paystack_payment_url:''}}"
                                type="text" name="paystack_payment_url"
                                class="form-control"
                                placeholder="{{trans('Payment URL')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Merchant Email').'('.trans('Optional').')'}}</label>
                            <input
                                value="{{isset($gateway_values->paystack_merchant_email)?$gateway_values->paystack_merchant_email:''}}"
                                type="text" name="paystack_merchant_email"
                                class="form-control"
                                placeholder="{{trans('Merchant Email')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label
                                for="paystack_status">{{trans('Status')}}</label>
                            <select id="paystack_status" name="paystack_status"
                                    class="form-control">
                                <option
                                    {{isset($gateway_values->paystack_status) && $gateway_values->paystack_status=='inactive'?'selected':''}}  value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->paystack_status) && $gateway_values->paystack_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>


            <div class="tab-pane text-left fade " id="vert-tabs-flutter_wave" role="tabpanel"
                 aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Public Key')}}</label>
                            <input
                                value="{{isset($gateway_values->flutter_wave_public_key)?$gateway_values->flutter_wave_public_key:''}}"
                                type="text" name="flutter_wave_public_key"
                                class="form-control"
                                placeholder="{{trans('Public Key')}}">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Status')}}</label>
                            <select name="flutter_wave_status" class="form-control" id="">
                                <option
                                    {{isset($gateway_values->flutter_wave_status) && $gateway_values->flutter_wave_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->flutter_wave_status) && $gateway_values->flutter_wave_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane text-left fade " id="vert-tabs-vogue_pay" role="tabpanel"
                 aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Merchant ID')}}</label>
                            <input
                                value="{{isset($gateway_values->v_merchant_id)?$gateway_values->v_merchant_id:''}}"
                                type="text" name="v_merchant_id"
                                class="form-control"
                                placeholder="{{trans('Merchant ID')}}">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Status')}}</label>
                            <select name="v_status" class="form-control" id="">
                                <option
                                    {{isset($gateway_values->v_status) && $gateway_values->v_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->v_status) && $gateway_values->v_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            <div class="tab-pane text-left fade " id="vert-tabs-iyzico" role="tabpanel"
                 aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('admin.settings.api_key')}}</label>
                            <input
                                value="{{isset($gateway_values->iyzico_api_key)?$gateway_values->iyzico_api_key:''}}"
                                type="text" name="iyzico_api_key"
                                class="form-control"
                                placeholder="{{trans('admin.settings.api_key')}}">
                        </div>
                        <div class="form-group">
                            <label>{{trans('admin.settings.secret_key')}}</label>
                            <input
                                value="{{isset($gateway_values->iyzico_secret_key)?$gateway_values->iyzico_secret_key:''}}"
                                type="text" name="iyzico_secret_key"
                                class="form-control"
                                placeholder="{{trans('admin.settings.secret_key')}}">
                        </div>
                        <div class="form-group">
                            <label>{{trans('Status')}}</label>
                            <select name="iyzico_status" class="form-control" id="">
                                <option
                                    {{isset($gateway_values->iyzico_status) && $gateway_values->iyzico_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->iyzico_status) && $gateway_values->iyzico_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            <div class="tab-pane text-left fade " id="vert-tabs-authorize_net" role="tabpanel"
                 aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('admin.settings.login_id')}}</label>
                            <input
                                value="{{isset($gateway_values->authorize_net_login_id)?$gateway_values->authorize_net_login_id:''}}"
                                type="text" name="authorize_net_login_id"
                                class="form-control"
                                placeholder="{{trans('admin.settings.login_id')}}">
                        </div>
                        <div class="form-group">
                            <label>{{trans('admin.settings.authorize_net_secret_key')}}</label>
                            <input
                                value="{{isset($gateway_values->authorize_net_secret_key)?$gateway_values->authorize_net_secret_key:''}}"
                                type="text" name="authorize_net_secret_key" class="form-control"
                                placeholder="{{trans('admin.settings.authorize_net_secret_key')}}">
                        </div>

                        <div class="form-group">
                            <label>{{trans('admin.settings.authorize_net_transaction_key')}}</label>
                            <input
                                value="{{isset($gateway_values->authorize_net_transaction_key)?$gateway_values->authorize_net_transaction_key:''}}"
                                type="text" name="authorize_net_transaction_key"
                                class="form-control"
                                placeholder="{{trans('admin.settings.authorize_net_transaction_key')}}">
                        </div>

                        <div class="form-group">
                            <label>{{trans('Status')}}</label>
                            <select name="authorize_net_status" class="form-control" id="">
                                <option
                                    {{isset($gateway_values->authorize_net_status) && $gateway_values->authorize_net_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->authorize_net_status) && $gateway_values->authorize_net_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>


            <div class="tab-pane text-left fade " id="vert-tabs-coinpay" role="tabpanel"
                 aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('admin.settings.private_key')}}</label>
                            <input
                                value="{{isset($gateway_values->private_key)?$gateway_values->private_key:''}}"
                                type="text" name="private_key"
                                class="form-control"
                                placeholder="{{trans('admin.settings.private_key')}}">
                        </div>
                        <div class="form-group">
                            <label>{{trans('admin.settings.public_key')}}</label>
                            <input
                                value="{{isset($gateway_values->public_key)?$gateway_values->public_key:''}}"
                                type="text" name="public_key" class="form-control"
                                placeholder="{{trans('admin.settings.public_key')}}">
                        </div>

                        <div class="form-group">
                            <label>{{trans('IPN Secret')}}</label>
                            <input
                                value="{{isset($gateway_values->ipn_secret)?$gateway_values->ipn_secret:''}}"
                                type="text" name="ipn_secret" class="form-control"
                                placeholder="{{trans('IPN Secret')}}">
                        </div>

                        <div class="form-group">
                            <label>{{trans('Merchant ID')}}</label>
                            <input
                                value="{{isset($gateway_values->merchant_id)?$gateway_values->merchant_id:''}}"
                                type="text" name="merchant_id" class="form-control"
                                placeholder="{{trans('Merchant ID')}}">
                        </div>

                        <div class="form-group">
                            <label>{{trans('Status')}}</label>
                            <select name="coinpay_status" class="form-control" id="">
                                <option
                                    {{isset($gateway_values->coinpay_status) && $gateway_values->coinpay_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option
                                    {{isset($gateway_values->coinpay_status) && $gateway_values->coinpay_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>

                    </div>

                </div>
            </div>

            <div class="tab-pane text-left fade " id="vert-tabs-sslcommerz" role="tabpanel" aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('admin.settings.store_id')}}</label>
                            <input
                                value="{{isset($gateway_values->sslcommerz_store_id)?$gateway_values->sslcommerz_store_id:''}}"
                                type="text" name="sslcommerz_store_id"
                                class="form-control"
                                placeholder="{{trans('admin.settings.enter_store_id')}}">
                        </div>
                        <div class="form-group">
                            <label>{{trans('admin.settings.store_password')}}</label>
                            <input
                                value="{{isset($gateway_values->sslcommerz_store_password)?$gateway_values->sslcommerz_store_password:''}}"
                                type="text" name="sslcommerz_store_password" class="form-control"
                                placeholder="{{trans('admin.settings.enter_store_password')}}">
                        </div>

                        <div class="form-group">
                            <label>{{trans('admin.settings.sslcommerz_url')}}</label>
                            <input
                                value="{{isset($gateway_values->sslcommerz_url)?$gateway_values->sslcommerz_url:''}}"
                                type="text" name="sslcommerz_url" class="form-control"
                                placeholder="{{trans('admin.settings.enter_sslcommerz_url')}}">
                        </div>

                        <div class="form-group">
                            <label>{{trans('Status')}}</label>
                            <select name="sslcommerz_status" class="form-control" id="">
                                <option {{isset($gateway_values->sslcommerz_status) && $gateway_values->sslcommerz_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option {{isset($gateway_values->sslcommerz_status) && $gateway_values->sslcommerz_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>

                    </div>

                </div>
            </div>

            <div class="tab-pane text-left fade " id="vert-tabs-uddoktapay" role="tabpanel" aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('admin.settings.api_key')}}</label>
                            <input
                                value="{{isset($payment_gateway->uddoktapay_apikey)?$payment_gateway->uddoktapay_apikey:''}}"
                                type="text" name="uddoktapay_apikey"
                                class="form-control"
                                placeholder="{{trans('admin.settings.api_key')}}">
                        </div>
                        <div class="form-group">
                            <label>{{trans('Payment URL')}}</label>
                            <input
                                value="{{isset($payment_gateway->uddoktapay_url)?$payment_gateway->uddoktapay_url:''}}"
                                type="text" name="uddoktapay_url" class="form-control"
                                placeholder="{{trans('Payment URL')}}">
                        </div>

                        <div class="form-group">
                            <label>{{trans('Status')}}</label>
                            <select name="uddoktapay_status" class="form-control" id="">
                                <option {{isset($payment_gateway->uddoktapay_status) && $payment_gateway->uddoktapay_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option {{isset($payment_gateway->uddoktapay_status) && $payment_gateway->uddoktapay_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>

                    </div>

                </div>
            </div>

            <div class="tab-pane text-left fade " id="vert-tabs-offline" role="tabpanel" aria-labelledby="vert-tabs-home-tab">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>{{trans('Information')}}</label>
                            <textarea name="offline_info" class="form-control" cols="3" rows="3">{{isset($gateway_values->offline_info)?$gateway_values->offline_info:''}}</textarea>
                        </div>

                        <div class="form-group mt-2">
                            <label>{{trans('Status')}}</label>
                            <select name="offline_status" class="form-control" id="">
                                <option {{isset($gateway_values->offline_status) && $gateway_values->offline_status=='inactive'?'selected':''}} value="inactive">{{trans('Inactive')}}</option>
                                <option {{isset($gateway_values->offline_status) && $gateway_values->offline_status=='active'?'selected':''}} value="active">{{trans('Active')}}</option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
