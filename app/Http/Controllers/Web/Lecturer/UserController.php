<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Lecturer;

use App\Http\Controllers\Controller;
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Lecturer dashboard with dual supervision overview
     */
    public function dashboard(): View
    {
        $user = Auth::user();

        // Eager load relationships
        $user->load([
            'roles',
            'superviseProjects1.student',
            'superviseProjects1.batch.semester',
            'superviseProjects2.student',
            'superviseProjects2.batch.semester',
            'notifications' => fn($q) => $q->where('is_read', false)->latest()->limit(5),
        ]);

        $allSupervisedProjects = $user->getAllSupervisedProjectsAttribute();

        $stats = [
            'supervised_projects'   => $allSupervisedProjects->count(),
            'pending_submissions'   => 0, // TODO: implement with submissions table
            'unread_notifications'  => $user->notifications->count(),
            'completed_projects'    => $allSupervisedProjects->where('status', 'completed')->count(),
            'in_progress_projects'  => $allSupervisedProjects->where('status', 'in_progress')->count(),
            'draft_projects'        => $allSupervisedProjects->where('status', 'draft')->count(),
        ];

        return view('lecturer.dashboard', compact('user', 'stats', 'allSupervisedProjects'));
    }

    /**
     * List supervised students (dual supervision)
     */
    public function viewStudents()
    {
        $user = Auth::user();

        $user->load([
            'superviseProjects1.student',
            'superviseProjects1.batch.semester',
            'superviseProjects1.supervisor1',
            'superviseProjects1.supervisor2',
            'superviseProjects2.student',
            'superviseProjects2.batch.semester',
            'superviseProjects2.supervisor1',
            'superviseProjects2.supervisor2',
        ]);

        $allSupervisedProjects = $user->getAllSupervisedProjectsAttribute();

        return view('lecturer.students.index', compact('allSupervisedProjects', 'user'));
    }

    /**
     * Lecturer profile with supervision stats
     */
    public function profile()
    {
        $user = Auth::user();

        $user->load([
            'roles',
            'superviseProjects1.student',
            'superviseProjects1.batch.semester',
            'superviseProjects2.student',
            'superviseProjects2.batch.semester',
        ]);

        $allSupervisedProjects = $user->getAllSupervisedProjectsAttribute();

        $profileData = [
            'role_name'          => $user->roles()->first()?->name ?? 'lecturer',
            'supervised_projects'=> $allSupervisedProjects,
            'total_students'     => $allSupervisedProjects->count(),
        ];

        return view('lecturer.profile.index', compact('user', 'profileData'));
    }

    /**
     * Prevent lecturers from updating their profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'display_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'major' => 'nullable|string|max:100', // Lĩnh vực nghiên cứu
            'class' => 'nullable|string|max:100', // Bộ môn
        ]);

        $user->update([
            'display_name' => $request->display_name,
            'phone' => $request->phone,
            'major' => $request->major,
            'class' => $request->class,
        ]);

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    /**
     * Redirect or deny unsupported RESTful methods
     */
    public function index()   { return redirect()->route('lecturer.dashboard'); }
    public function create()  { abort(403, 'Hành động không được phép.'); }
    public function store(Request $request) { abort(403, 'Hành động không được phép.'); }
    public function show(string $id) { abort(403, 'Hành động không được phép.'); }
    public function edit(string $id) { abort(403, 'Hành động không được phép.'); }
    public function update(Request $request, string $id) { abort(403, 'Hành động không được phép.'); }
    public function destroy(string $id) { abort(403, 'Hành động không được phép.'); }
}
