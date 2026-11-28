<?php

namespace App\Providers;

use App\Models\LearningLevel;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('components.layouts.student', function ($view): void {
            static $levels = null;

            if ($levels === null) {
                try {
                    $levels = LearningLevel::published()->get();
                } catch (Throwable) {
                    $levels = collect();
                }
            }

            $view->with('navLevels', $levels);
        });
    }
}
