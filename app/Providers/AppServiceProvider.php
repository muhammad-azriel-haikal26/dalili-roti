<?php

namespace App\Providers;

use App\Models\Pengaturan;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        Carbon::setLocale('id');
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            static $toko = null;

            if ($toko === null) {
                try {
                    $toko = Pengaturan::toko();
                } catch (\Throwable $e) {
                    $toko = [
                        'nama' => Pengaturan::DEFAULT_NAMA,
                        'alamat' => Pengaturan::DEFAULT_ALAMAT,
                        'ongkir_flat' => Pengaturan::DEFAULT_ONGKIR,
                        'no_wa_kasir' => Pengaturan::DEFAULT_WA,
                        'no_wa_admin' => Pengaturan::DEFAULT_WA,
                    ];
                }
            }

            $view->with('toko', $toko);
        });
    }
}
