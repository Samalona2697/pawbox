<?php

namespace App\Providers;

use App\Services\Cart;
use App\Services\Payment\PaymentGateway;
use App\Services\Payment\SimulatorGateway;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Cart::class, fn ($app) => new Cart($app['session.store']));

        // Ganti dengan gateway sungguhan (Midtrans/Xendit/...) saat bagian pembayaran sudah diputuskan.
        $this->app->bind(PaymentGateway::class, SimulatorGateway::class);
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        // @rupiah(149000) -> Rp 149.000
        Blade::directive('rupiah', fn ($expr) => "<?php echo 'Rp '.number_format($expr, 0, ',', '.'); ?>");

        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $view->with([
                'cartCount' => app(Cart::class)->count(),
                'unreadCount' => $user ? $user->unreadNotifications()->count() : 0,
            ]);
        });
    }
}
