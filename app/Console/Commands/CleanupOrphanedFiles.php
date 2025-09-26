<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Submission;
use App\Models\User;
use App\Models\Project;

class CleanupOrphanedFiles extends Command
{
    protected $signature = 'files:cleanup {--dry-run : Show what would be deleted without actually deleting}';
    
    protected $description = 'Cleanup orphaned files in storage that no longer have database records';

    public function handle()
    {
        $isDryRun = $this->option('dry-run');
        
        $this->info('🧹 Starting file cleanup process...');
        
        if ($isDryRun) {
            $this->warn('🔍 DRY RUN MODE - No files will actually be deleted');
        }

        $this->cleanupSubmissionFiles($isDryRun);
        $this->cleanupEmptyFolders($isDryRun);
        $this->cleanupOrphanedUserFolders($isDryRun);
        
        $this->info('✅ File cleanup completed!');
    }

    private function cleanupSubmissionFiles($isDryRun)
    {
        $this->info('📁 Checking submission files...');
        
        $submissionFiles = Storage::disk('public')->allFiles('submissions');
        $validFilePaths = Submission::pluck('file_path')->toArray();
        
        $orphanedCount = 0;
        
        foreach ($submissionFiles as $filePath) {
            if (!in_array($filePath, $validFilePaths)) {
                $this->warn("🗑️  Orphaned file: {$filePath}");
                
                if (!$isDryRun) {
                    Storage::disk('public')->delete($filePath);
                }
                $orphanedCount++;
            }
        }
        
        $action = $isDryRun ? 'Found' : 'Deleted';
        $this->info("📊 {$action} {$orphanedCount} orphaned submission files");
    }

    private function cleanupEmptyFolders($isDryRun)
    {
        $this->info('📂 Checking for empty folders...');
        
        $directories = Storage::disk('public')->allDirectories('submissions');
        $emptyCount = 0;
        
        // Sort by depth (deepest first) để xóa từ trong ra ngoài
        usort($directories, function($a, $b) {
            return substr_count($b, '/') - substr_count($a, '/');
        });
        
        foreach ($directories as $directory) {
            $files = Storage::disk('public')->files($directory);
            $subdirs = Storage::disk('public')->directories($directory);
            
            if (empty($files) && empty($subdirs)) {
                $this->warn("📁 Empty folder: {$directory}");
                
                if (!$isDryRun) {
                    Storage::disk('public')->deleteDirectory($directory);
                }
                $emptyCount++;
            }
        }
        
        $action = $isDryRun ? 'Found' : 'Deleted';
        $this->info("📊 {$action} {$emptyCount} empty folders");
    }

    private function cleanupOrphanedUserFolders($isDryRun)
    {
        $this->info('👤 Checking for orphaned user folders...');
        
        $validProjectCodes = Project::pluck('code')->toArray();
        $validUsernames = User::pluck('username')->toArray();
        
        $batchDirectories = Storage::disk('public')->directories('submissions');
        $orphanedUserFolders = 0;
        
        foreach ($batchDirectories as $batchDir) {
            $projectDirectories = Storage::disk('public')->directories($batchDir);
            
            foreach ($projectDirectories as $projectDir) {
                $projectCode = basename($projectDir);
                
                // Check if project still exists
                if (!in_array($projectCode, $validProjectCodes)) {
                    $this->warn("👻 Orphaned project folder: {$projectDir}");
                    
                    if (!$isDryRun) {
                        Storage::disk('public')->deleteDirectory($projectDir);
                    }
                    $orphanedUserFolders++;
                }
            }
        }
        
        $action = $isDryRun ? 'Found' : 'Deleted';
        $this->info("📊 {$action} {$orphanedUserFolders} orphaned project folders");
    }
}
