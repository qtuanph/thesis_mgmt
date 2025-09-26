<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SupportRequest;
use App\Models\SupportMessage;
use App\Models\User;

class TestSupportMessaging extends Command
{
    protected $signature = 'support:test-messaging';
    protected $description = 'Test support messaging system';

    public function handle()
    {
        $this->info('=== TESTING SUPPORT MESSAGING SYSTEM ===');

        // Check tables exist
        $this->info('1. Checking database tables...');
        
        try {
            $supportCount = SupportRequest::count();
            $messageCount = SupportMessage::count();
            
            $this->info("✓ Support requests: {$supportCount}");
            $this->info("✓ Support messages: {$messageCount}");
        } catch (\Exception $e) {
            $this->error("❌ Database error: " . $e->getMessage());
            return 1;
        }

        // Check models
        $this->info('2. Testing model relationships...');
        
        $supportRequest = SupportRequest::with('messages')->first();
        if ($supportRequest) {
            $this->info("✓ Found support request ID: {$supportRequest->id}");
            $this->info("✓ Messages count: " . $supportRequest->messages->count());
            
            // Test adding a message
            $student = User::whereHas('roles', function($q) {
                $q->where('name', 'student');
            })->first();
            
            if ($student) {
                try {
                    $message = $supportRequest->addMessage(
                        $student->id,
                        'student',
                        'Test message from console command',
                        false,
                        false
                    );
                    
                    $this->info("✓ Successfully added test message ID: {$message->id}");
                } catch (\Exception $e) {
                    $this->error("❌ Failed to add message: " . $e->getMessage());
                }
            }
        } else {
            $this->warn("⚠ No support requests found");
        }

        $this->info('=== TEST COMPLETE ===');
        return 0;
    }
}
