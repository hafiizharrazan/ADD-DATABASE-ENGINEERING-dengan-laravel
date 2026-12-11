<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Hanya admin yang boleh melihat daftar pengguna
        Gate::define('view-admin-dashboard', fn (User $user) => $user->hasRole('admin'));

        // Akses laporan ditentukan oleh permission milik role (tabel permission_role)
        Gate::define('reports.view', fn (User $user) => $user->hasPermission('reports.view'));

        // Maksimal 5 percobaan login per menit untuk kombinasi email + IP
        RateLimiter::for('praktikum-login', function (Request $request) {
            return Limit::perMinute(5)->by(
                strtolower((string) $request->input('email')).'|'.$request->ip()
            );
        });
    }
}