<?php

namespace App\Providers;

use App\Interfaces\AuthRepositoryInterface;
use App\Interfaces\AuthServiceInterface;
use App\Interfaces\GeoSearchHistoryRepositoryInterface;
use App\Interfaces\GeoServiceInterface;
use App\Repositories\AuthRepository;
use App\Repositories\GeoSearchHistoryRepository;
use App\Services\AuthService;
use App\Services\GeoService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(GeoSearchHistoryRepositoryInterface::class, GeoSearchHistoryRepository::class);
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(GeoServiceInterface::class, GeoService::class);
    }

    public function boot()
    {
        //
    }
}
