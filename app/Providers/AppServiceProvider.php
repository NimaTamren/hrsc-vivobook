<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Definisi Satpam Utama (Admin)
        Gate::define('admin-only', function (User $user) {
            return $user->is_admin;
        });

        // Definisi Satpam per Fitur (Memanggil fungsi hasAccess dari User.php)
        Gate::define('access-registration', function (User $user) {
            return $user->hasAccess('registration'); // Sesuaikan dengan nama key di database
        });

        Gate::define('access-permit', function (User $user) {
            return $user->hasAccess('permit');
        });

        Gate::define('access-claim', function (User $user) {
            return $user->hasAccess('claim');
        });

        Gate::define('access-rates', function (User $user) {
            // Biasanya manage rates ini sepasang sama claim, atau buat permission terpisah.
            // Asumsi: Kita buat permission 'rates' khusus untuk manage harga.
            return $user->hasAccess('rates'); 
        });
    }
}