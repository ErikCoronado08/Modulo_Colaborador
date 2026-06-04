<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;
use App\Models\PersonalAccessToken; // <-- AHORA IMPORTAMOS NUESTRO MODELO

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Le indicamos a Sanctum que use nuestro nuevo modelo para MongoDB
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }
}