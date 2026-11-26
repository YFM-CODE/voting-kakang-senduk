<?php

namespace App\Providers;

use App\Interfaces\KontestanInterface;
use App\Interfaces\PeriodeVotingInterface;
use App\Interfaces\VotingInterface;
use App\Repositories\KontestanRepository;
use App\Repositories\PeriodeVotingRepository;
use App\Repositories\VotingRepository;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            KontestanInterface::class,
            KontestanRepository::class
        );
        $this->app->bind(
            VotingInterface::class,
            VotingRepository::class
        );
        $this->app->bind(
            PeriodeVotingInterface::class,
            PeriodeVotingRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
