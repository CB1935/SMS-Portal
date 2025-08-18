<?php

namespace Modules\PaymentGateway\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Factory;
use Modules\PaymentGateway\PaymentGatewayProvider\AdminCredentials;
use Modules\PaymentGateway\PaymentGatewayProvider\MasterResellerCredentials;
use Modules\PaymentGateway\PaymentGatewayProvider\ResellerCredentials;
use Modules\PaymentGateway\PaymentGatewayProvider\ResellerCustomerCredentials;

class PaymentGatewayServiceProvider extends ServiceProvider
{
    /**
     * @var string $moduleName
     */
    protected $moduleName = 'PaymentGateway';

    /**
     * @var string $moduleNameLower
     */
    protected $moduleNameLower = 'paymentgateway';

    /**
     * Boot the application events.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->moduleName, 'Database/Migrations'));
        $this->app->singleton('PaymentCredentials', function ($app) {
            if (auth('customer')->user()->type == 'reseller_customer') {
                return new ResellerCustomerCredentials();
            }else if ((auth('customer')->user()->type == 'master_reseller_customer' || auth('customer')->user()->type == 'reseller') && auth('customer')->user()->added_by != 'admin') {
                return new ResellerCredentials();
            }else if (auth('customer')->user()->type == 'master_reseller' || auth('customer')->user()->type == 'normal' || auth('customer')->user()->added_by == 'admin') {
                return new AdminCredentials();
            }else if (auth('customer')->user()->type == 'reseller' && auth('customer')->user()->added_by == 'admin') {
                return new AdminCredentials();
            }
        });
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register config.
     *
     * @return void
     */
    protected function registerConfig()
    {
        $this->publishes([
            module_path($this->moduleName, 'Config/config.php') => config_path($this->moduleNameLower . '.php'),
        ], 'config');
        $this->mergeConfigFrom(
            module_path($this->moduleName, 'Config/config.php'), $this->moduleNameLower
        );
    }

    /**
     * Register views.
     *
     * @return void
     */
    public function registerViews()
    {
        $viewPath = resource_path('views/modules/' . $this->moduleNameLower);

        $sourcePath = module_path($this->moduleName, 'Resources/views');

        $this->publishes([
            $sourcePath => $viewPath
        ], ['views', $this->moduleNameLower . '-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->moduleNameLower);
    }

    /**
     * Register translations.
     *
     * @return void
     */
    public function registerTranslations()
    {
        $langPath = resource_path('lang/modules/' . $this->moduleNameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->moduleNameLower);
        } else {
            $this->loadTranslationsFrom(module_path($this->moduleName, 'Resources/lang'), $this->moduleNameLower);
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (\Config::get('view.paths') as $path) {
            if (is_dir($path . '/modules/' . $this->moduleNameLower)) {
                $paths[] = $path . '/modules/' . $this->moduleNameLower;
            }
        }
        return $paths;
    }
}
