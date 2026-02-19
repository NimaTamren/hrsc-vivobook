<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use App\Models\User; // <--- PERBAIKAN 1: WAJIB ADA INI

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // PERBAIKAN 2: Baris ini biasanya bikin error di Localhost. 
        // Aktifkan (hapus //) HANYA jika sudah upload ke Hosting cPanel.
        // $this->app->usePublicPath(base_path('../')); 
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Paksa HTTPS saat sudah online (production)
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Definisi Satpam "Admin Only"
        Gate::define('admin-only', function (User $user) {
            return $user->is_admin;
        });
    }
}
