<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;

use App\Models\Category; 
use App\Models\Brand;
use App\Models\Tag;
use App\Models\Setting;
use App\Models\PartnerLogo;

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

            //----SHARE TO ALL ROUTES-------

            $siteSettings    = Setting::first();

            $categories      = Category::where('is_active',1)->get();
            $brands          = Brand::where('is_active',1)->get();
            $tags            = Tag::where('is_active',1)->get();
            $partner_logos   = PartnerLogo::where('is_active',1)->get();
            
            $categoriesArray = [];
            $brandsArray     = [];
            
            view()->share(compact('categoriesArray','brandsArray','categories','brands','tags','partner_logos','siteSettings'));
            
            //----------------------------------------------------------------------------

            //----SHARE WITH SPECIFIC VIEW---

        }
    }
    
}