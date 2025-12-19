<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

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
        \Illuminate\Pagination\Paginator::useBootstrapFive();

        // View Composer để tự động share $user cho tất cả dashboard layouts
        View::composer([
            'layouts.student_dashboard', 
            'layouts.lecturer_dashboard', 
            'layouts.admin_dashboard',
            'layouts.admin_layout'  // ADD THIS MISSING LAYOUT
        ], function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $user->load('roles'); // Load roles cho display
                $view->with('user', $user);
            }
        });
    }
}
