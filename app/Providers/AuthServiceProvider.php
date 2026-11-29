<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Kebijakan (policy) untuk model aplikasi.
     */
    protected $policies = [
        //
    ];

    /**
     * Daftarkan layanan autentikasi/otorisasi.
     */
    public function boot(): void
    {
        //
    }
}
