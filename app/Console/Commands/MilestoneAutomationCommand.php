<?php

namespace App\Console\Commands;

use App\Constants\MilestoneName;
use App\Models\Batch;
use App\Models\Milestone;
use App\Models\Notification;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MilestoneAutomationCommand extends Command
{
    protected $signature = 'milestones:automation';

    protected $description = 'Auto-assign supervisors at assignment window start and lock students who skip proposal after the window ends';

    public function handle(): int
    {
        $today = Carbon::today();

        $this->info('Running milestone automation for '.$today->toDateString());

        DB::beginTransaction();
        try {
            $this->autoAssignSupervisors($today);
            $this->lockStudentsSkippedProposal($today);

            DB::commit();
            $this->info('Milestone automation completed.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Automation failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }

    private function autoAssignSupervisors(Carbon $today): void
    {
        // Find assignment milestones starting today
        $milestones = Milestone::where('name', MilestoneName::SUPERVISOR_ASSIGNMENT)
            ->whereDate('start_date', '=', $today->toDateString())
            ->get();

        foreach ($milestones as $ms) {
            $batchId = $ms->batch_id;
            $this->info("Auto-assigning supervisors for batch #{$batchId}");

            $lecturers = User::whereHas('roles', function ($q) {
                $q->where('name', 'lecturer');
            })->get();

            if ($lecturers->isEmpty()) {
                $this->warn('No lecturers found, skipping assignment.');

                continue;
            }

            // Build load map: lecturer_id => number of supervised projects in this batch
            $load = [];
            foreach ($lecturers as $lec) {
                $count = Project::where('batch_id', $batchId)
                    ->where(function ($q) use ($lec) {
                        $q->where('supervisor_id1', $lec->id)
                            ->orWhere('supervisor_id2', $lec->id);
                    })
                    ->count();
                $load[$lec->id] = $count;
            }

            // Assign to students without supervisor1
            $projects = Project::where('batch_id', $batchId)
                ->whereNull('supervisor_id1')
                ->get();

            foreach ($projects as $project) {
                // pick lecturer with minimal load
                $lecturerId = collect($load)->sort()->keys()->first();
                if (! $lecturerId) {
                    continue;
                }
                $project->supervisor_id1 = $lecturerId;
                $project->save();

                // bump load
                $load[$lecturerId] = ($load[$lecturerId] ?? 0) + 1;

                // notify student
                Notification::create([
                    'user_id' => $project->student_id,
                    'title' => 'Đã phân công giảng viên hướng dẫn',
                    'message' => 'Hệ thống đã phân công giảng viên hướng dẫn cho bạn theo kế hoạch của đợt.',
                    'type' => 'info',
                    'related_id' => $project->id,
                    'related_type' => 'project',
                    'is_read' => false,
                ]);
            }
        }
    }

    private function lockStudentsSkippedProposal(Carbon $today): void
    {
        // Find proposal milestones that ended today or earlier and run lock
        $milestones = Milestone::where('name', MilestoneName::PROPOSAL_SUBMISSION)
            ->whereDate('end_date', '<=', $today->toDateString())
            ->get();

        foreach ($milestones as $ms) {
            $batchId = $ms->batch_id;
            $this->info("Locking students who skipped proposal in batch #{$batchId}");

            $projects = Project::where('batch_id', $batchId)->with('student')->get();

            foreach ($projects as $project) {
                // Check if this project has a proposal submission
                $hasProposal = $project->submissions()
                    ->whereHas('milestone', function ($q) {
                        $q->where('name', MilestoneName::PROPOSAL_SUBMISSION);
                    })
                    ->exists();

                if (! $hasProposal) {
                    $student = $project->student;
                    if (! $student) {
                        continue;
                    }

                    // Set inactive
                    $student->active = false;
                    $student->save();

                    // Notify student
                    Notification::create([
                        'user_id' => $student->id,
                        'title' => 'Tài khoản đã bị khóa',
                        'message' => 'Do không nộp đề cương đúng hạn, tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị để được hỗ trợ.',
                        'type' => 'warning',
                        'related_id' => $project->id,
                        'related_type' => 'project',
                        'is_read' => false,
                    ]);
                }
            }
        }
    }
}
