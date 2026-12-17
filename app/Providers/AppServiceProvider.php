<?php

namespace App\Providers;

use App\Contracts\DukcapilServiceInterface;
use App\Contracts\EriPolriServiceInterface;
use App\Contracts\PaymentGatewayInterface;
use App\Services\Integrations\SimulatedDukcapilService;
use App\Services\Integrations\SimulatedEriPolriService;
use App\Services\Integrations\SimulatedPaymentGateway;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if (! function_exists('iconv')) {
            require_once base_path('bootstrap/polyfills/bacon_qrcode_iconv.php');
        }

        $this->app->singleton(DukcapilServiceInterface::class, SimulatedDukcapilService::class);
        $this->app->singleton(EriPolriServiceInterface::class, SimulatedEriPolriService::class);
        $this->app->singleton(PaymentGatewayInterface::class, SimulatedPaymentGateway::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->runningUnitTests() && (
            $this->app->isProduction()
            || str_starts_with((string) config('app.url'), 'https://')
        )) {
            URL::forceScheme('https');
        }
    }
}
