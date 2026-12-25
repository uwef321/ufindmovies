<?php

namespace App\Providers;

use App\Catalog\Catalog;
use App\Catalog\DemoCatalog;
use App\Catalog\Tmdb\TmdbClient;
use App\Catalog\Tmdb\TmdbGenres;
use App\Catalog\TmdbCatalog;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(TmdbClient::class);
        $this->app->scoped(TmdbGenres::class);
        $this->app->scoped(Catalog::class, fn (Application $app): Catalog => $app->make(
            config('services.tmdb.token') ? TmdbCatalog::class : DemoCatalog::class,
        ));
    }

    public function boot(): void
    {
        Vite::useScriptTagAttributes(['blocking' => 'render']);
    }
}
