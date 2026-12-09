<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('local') && !app()->runningInConsole()) {
            DB::listen(function ($query) {
                // dump($query->sql);
                //dump($query->bindings);
            });
        }
    }
}
