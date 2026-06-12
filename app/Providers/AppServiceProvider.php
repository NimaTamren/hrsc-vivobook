<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. KUNCI MASTER: Berikan akses ke semua menu JIKA dia adalah Super Admin email ATAU dicentang sebagai Administrator
        Gate::before(function ($user, $ability) {
            if ($user->email === 'adminhrsc@gmail.com' || $user->is_admin) {
                return true;
            }
        });

        // 2. AKSES MENU BIASA
        Gate::define('access-registration', function ($user) {
            // Jika bukan admin, cek apakah dia punya hak akses 'registration' dari database
            $perms = $user->permissions ?? [];
            return isset($perms['registration']) && $perms['registration'] === 'full';
        });

        Gate::define('access-permit', function ($user) {
            $perms = $user->permissions ?? [];
            return isset($perms['permit']) && $perms['permit'] === 'full';
        });

        Gate::define('access-claim', function ($user) {
            $perms = $user->permissions ?? [];
            return isset($perms['claim']) && $perms['claim'] === 'full';
        });

        Gate::define('access-rates', function ($user) {
            $perms = $user->permissions ?? [];
            return isset($perms['rates']) && $perms['rates'] === 'full';
        });

        // 3. AKSES MENU KHUSUS ADMIN
        Gate::define('admin-only', function ($user) {
            // Gerbang ini murni hanya untuk yang is_admin bernilai true
            return (bool) $user->is_admin;
        });
    }
}
