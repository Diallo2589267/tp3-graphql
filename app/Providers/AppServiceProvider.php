<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repository\Eloquent\RentalRepository;
use App\Repository\Eloquent\ReviewRepository;
use App\Repository\Eloquent\UserRepository;
use App\Repository\RentalRepositoryInterface;
use App\Repository\ReviewRepositoryInterface;
use App\Repository\UserRepositoryInterface;


use App\Repository\CategoryRepositoryInterface;
use App\Repository\EquipmentRepositoryInterface;
use App\Repository\SportRepositoryInterface;

use App\Repository\Eloquent\CategoryRepository;
use App\Repository\Eloquent\EquipmentRepository;
use App\Repository\Eloquent\SportRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
         $this->app->bind(
        UserRepositoryInterface::class,
        UserRepository::class
    );

    $this->app->bind(
        RentalRepositoryInterface::class,
        RentalRepository::class
    );

    $this->app->bind(
        ReviewRepositoryInterface::class,
        ReviewRepository::class
    );

    $this->app->bind(
        CategoryRepositoryInterface::class,
        CategoryRepository::class
    );

    $this->app->bind(
        EquipmentRepositoryInterface::class,
        EquipmentRepository::class
    );

    $this->app->bind(
        SportRepositoryInterface::class,
        SportRepository::class
    );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
