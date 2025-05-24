<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        //Paginator::useBootstrap();
        //Paginator::useBootstrapThree();
        //Paginator::useBootstrapFour();
        //Paginator::useBootstrapFive();
        //Paginator::useTailwind();

        if(! $this->app->runningInConsole()) {

            // SHARE TO ALL ROUTES



            //----------------------------------


            // SHARE WITH SPECIFIC VIEW

        }


    }
    



}