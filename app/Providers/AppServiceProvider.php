<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        view()->composer('frontend.components.menu', function ($view) {
            $categories = Category::orderBy('name', 'ASC')->where('status', 1)->get();
            $view->with(compact('categories'));
        }); 
    }
}
