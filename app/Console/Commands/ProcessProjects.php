<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Project;

class ProcessProjects extends Command
{
    protected $signature = 'projects:process';
    protected $description = 'Auto-finish overdue projects and migrate qualified ones to public library';

    public function handle()
    {
        $this->info('Starting project processing...');
        
        // Auto-finish overdue projects
        $finishedCount = Project::autoFinishProjects();
        $this->info("Auto-finished {$finishedCount} overdue projects");
        
        // Auto-migrate to public library
        $migratedCount = Project::autoMigrateToPublicLibrary();
        $this->info("Auto-migrated {$migratedCount} projects to public library");
        
        $this->info('Project processing completed!');
        
        return 0;
    }
}
