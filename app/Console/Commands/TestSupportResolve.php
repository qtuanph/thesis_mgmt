<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SupportRequest;

class TestSupportResolve extends Command
{
    protected $signature = 'support:test-resolve {support_id}';
    protected $description = 'Test support resolve functionality';

    public function handle()
    {
        $supportId = $this->argument('support_id');
        
        $support = SupportRequest::find($supportId);
        if (!$support) {
            $this->error("Support request {$supportId} not found");
            return 1;
        }
        
        $this->info("Testing resolve for support request {$supportId}");
        $this->info("Current status: {$support->status}");
        
        try {
            $support->resolve(1, 'Test resolve from command');
            
            $support->refresh();
            $this->info("New status: {$support->status}");
            $this->info("Resolved at: {$support->resolved_at}");
            $this->info("✅ Resolve test successful!");
            
        } catch (\Exception $e) {
            $this->error("❌ Resolve test failed: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
