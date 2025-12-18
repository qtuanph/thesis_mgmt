<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Constants\MilestoneName;
use App\Models\Batch;
use App\Models\Project;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProjectsProcessCommand extends Command
{
    protected $signature = 'projects:process';

    protected $description = 'Daily automation: lock students who fail submissions at batch end';

    public function handle(): int
    {
        $today = Carbon::today();
        $this->info('Running projects:process for '.$today->toDateString());

        DB::beginTransaction();
        try {
            $this->lockStudentsAtBatchEnd($today);
            DB::commit();
            $this->info('projects:process completed.');
            return 0;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('projects:process failed: '.$e->getMessage());
            return 1;
        }
    }

    private function lockStudentsAtBatchEnd(Carbon $today): void
    {
        // Handle batches that have ended (end_date <= today)
        $batches = Batch::whereDate('end_date', '<=', $today->toDateString())->get();
        foreach ($batches as $batch) {
            $this->info("Checking batch #{$batch->id} ({$batch->name}) for missing submissions");

            $projects = Project::where('batch_id', $batch->id)->with(['student', 'submissions.milestone'])->get();
            foreach ($projects as $project) {
                if (!$project->student) { continue; }

                // Rule: Must have final submission, and ideally all required to be graded
                $hasFinal = $project->submissions
                    ->filter(fn($s) => $s->milestone && $s->milestone->name === MilestoneName::THESIS_SUBMISSION)
                    ->isNotEmpty();

                $allRequired = $project->canBeGraded();

                if (! $hasFinal || ! $allRequired) {
                    if ($project->student->active) {
                        $project->student->active = false;
                        $project->student->save();

                        $reason = ! $hasFinal ? 'không nộp đồ án cuối cùng' : 'chưa hoàn tất các bài nộp bắt buộc';

                        Notification::create([
                            'user_id' => $project->student_id,
                            'title' => 'Tài khoản đã bị khóa (kết thúc đợt)',
                            'message' => 'Tài khoản của bạn đã bị khóa do '.$reason.' khi kết thúc đợt. Vui lòng liên hệ khoa để biết thêm chi tiết.',
                            'type' => 'warning',
                            'related_id' => $project->id,
                            'related_type' => 'project',
                            'is_read' => false,
                        ]);

                        $this->warn("Locked student #{$project->student->id} for project #{$project->id} - {$reason}");
                    }
                }
            }
        }
    }
}
