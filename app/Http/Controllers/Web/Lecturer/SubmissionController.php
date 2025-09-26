<?php

namespace App\Http\Controllers\Web\Lecturer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Submission;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    /**
     * Display submissions of supervised students
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Submission::with(['project.student', 'milestone'])
                           ->whereHas('project', function($q) use ($user) {
                               $q->where('supervisor_id', $user->id);
                           });
        
        // Filter by project
        if ($request->has('project_id') && $request->project_id) {
            $query->where('project_id', $request->project_id);
        }
        
        // Filter by milestone type
        if ($request->has('type')) {
            if ($request->type === 'proposal') {
                $query->whereHas('milestone', function($q) {
                    $q->where('name', 'LIKE', '%đề cương%');
                });
            } elseif ($request->type === 'final') {
                $query->whereHas('milestone', function($q) {
                    $q->where('name', 'LIKE', '%đồ án cuối cùng%');
                });
            }
        }
        
        // Filter by feedback status
        if ($request->has('feedback_status')) {
            if ($request->feedback_status === 'pending') {
                $query->whereNull('feedback');
            } elseif ($request->feedback_status === 'completed') {
                $query->whereNotNull('feedback');
            }
        }
        
        $submissions = $query->orderBy('submitted_at', 'desc')->paginate(15);
        
        // Get supervised projects for filter
        $supervisedProjects = $user->superviseProjects()
                                  ->with('student')
                                  ->get();
        
        return view('lecturer.submissions.index', compact('submissions', 'supervisedProjects'));
    }

    /**
     * Show submission details
     */
    public function show($id)
    {
        $user = Auth::user();
        $submission = Submission::with([
                                    'project.student',
                                    'milestone',
                                    'feedbackBy'
                                ])
                                ->whereHas('project', function($q) use ($user) {
                                    $q->where('supervisor_id', $user->id);
                                })
                                ->findOrFail($id);
        
        return view('lecturer.submissions.show', compact('submission'));
    }

    /**
     * Provide preliminary feedback (not final grade)
     */
    public function provideFeedback(Request $request, $id)
    {
        $request->validate([
            'feedback' => 'required|string|max:2000'
        ]);

        $user = Auth::user();
        $submission = Submission::whereHas('project', function($q) use ($user) {
                                    $q->where('supervisor_id', $user->id);
                                })
                                ->findOrFail($id);
        
        $submission->update([
            'feedback' => $request->feedback,
            'feedback_by' => $user->id,
            'feedback_at' => now()
        ]);

        return redirect()->route('lecturer.submissions.show', $id)
                        ->with('success', 'Cập nhật feedback thành công!');
    }

    /**
     * Download submission file for supervised students
     */
    public function download($id)
    {
        $user = Auth::user();
        
        // Get submission và verify lecturer has permission
        $submission = Submission::with(['project.student', 'project.supervisor1', 'project.supervisor2'])
                                ->findOrFail($id);
        
        // Verify lecturer supervises this project
        if ($submission->project->supervisor_id1 !== $user->id && 
            $submission->project->supervisor_id2 !== $user->id) {
            abort(403, 'Bạn không có quyền truy cập bài nộp này');
        }
        
        // Verify file exists
        if (!$submission->file_path || !Storage::disk('local')->exists($submission->file_path)) {
            return back()->withErrors(['error' => 'File không tồn tại hoặc đã bị xóa']);
        }

        $originalName = $submission->original_filename ?? basename($submission->file_path);
        
        \Log::info("Lecturer downloaded student submission", [
            'lecturer' => $user->username,
            'student' => $submission->project->student->username,
            'submission_id' => $submission->id,
            'file_path' => $submission->file_path
        ]);

        return Storage::disk('local')->download($submission->file_path, $originalName);
    }

    /**
     * Track student progress
     */
    public function trackProgress($projectId)
    {
        $user = Auth::user();
        $project = Project::with(['student', 'batch.milestones', 'submissions.milestone'])
                          ->where('supervisor_id', $user->id)
                          ->findOrFail($projectId);
        
        return view('lecturer.submissions.progress', compact('project'));
    }
}
