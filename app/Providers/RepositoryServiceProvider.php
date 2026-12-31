<?php

namespace App\Providers;

use App\Repositories\BlogCategoryRepository;
use App\Repositories\BlogCategoryRepositoryEloquent;
use App\Repositories\BlogRepository;
use App\Repositories\BlogRepositoryEloquent;
use App\Repositories\BlogTagRepository;
use App\Repositories\BlogTagRepositoryEloquent;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    


    public function register(): void
    {
        $this->app->bind(BlogRepository::class, BlogRepositoryEloquent::class);
        $this->app->bind(BlogCategoryRepository::class, BlogCategoryRepositoryEloquent::class);
        $this->app->bind(BlogTagRepository::class, BlogTagRepositoryEloquent::class);
    }

    


    public function boot(): void
    {
        
    }
}
