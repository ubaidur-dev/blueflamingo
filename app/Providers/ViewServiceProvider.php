<?php

namespace App\Providers;

use App\Helpers\CmsHelper;
use App\Models\Page;
use CmsBuilder\Services\Models\Service;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    


    public function register(): void
    {
        
    }

    


    public function boot(): void
    {
        View::composer('admin.layouts.partials.sidebar', function ($view) {
            $view->with('pages', Page::cms()->get());
            $view->with('modules', Page::module()->get());
        });

        View::composer('front.*', function ($view) {
            $view->with('navServices', Service::where('is_active', true)->orderBy('name')->get());

            
            
            
            
            
            
            if (! array_key_exists('pageData', $view->getData())) {
                $view->with('pageData', CmsHelper::getPageData('home'));
            }
        });
    }
}
