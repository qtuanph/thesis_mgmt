<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Share lecturers data with change request modal
        View::composer('student.change-requests.create', function ($view) {
            $user = Auth::user();
            $lecturers = collect();

            if ($user && $user->projects && $user->projects->batch) {
                $batch = $user->projects->batch;
                $project = $user->projects;

                // Get lecturers from lecturer_batches table
                $lecturers = $batch->lecturers()
                    ->where('users.id', '!=', $project->supervisor_id1)
                    ->when($project->supervisor_id2, function ($q) use ($project) {
                        $q->where('users.id', '!=', $project->supervisor_id2);
                    })
                    ->orderBy('display_name', 'asc')
                    ->get();
            }

            $view->with('lecturers', $lecturers);
        });
    }
}
