<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\Student\UserController as StudentUserController;
use App\Http\Controllers\Web\Lecturer\UserController as LecturerUserController;
use App\Http\Controllers\Web\Admin\UserController as AdminUserController;

// Trang giới thiệu / home
Route::view('/', 'index')->name('home');

// Auth Routes - including password change
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    
    // Logout - hỗ trợ cả GET và POST
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('logout', [AuthController::class, 'logoutGet'])->name('logout.get');
    
    // Password change (universal for all roles)
    Route::middleware(['auth'])->group(function () {
        Route::get('change-password', [AuthController::class, 'showChangePassword'])->name('change-password');
        Route::post('change-password', [AuthController::class, 'changePassword'])->name('change-password.submit');
    });
});

// Dashboard route sau login
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = Auth::user();
    $role = session('role') ?? null;

    return match ($role) {
        'student'  => redirect()->route('student.dashboard'),
        'lecturer' => redirect()->route('lecturer.dashboard'),
        'admin'    => redirect()->route('admin.dashboard'),
        default    => redirect()->route('home'),
    };
})->name('dashboard');

// Student Routes (Hợp nhất các khối lặp)
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    // USER MANAGEMENT - DASHBOARD VÀ PROFILE
    Route::get('dashboard', [StudentUserController::class, 'dashboard'])->name('dashboard');
    Route::get('profile', [StudentUserController::class, 'profile'])->name('profile');
    Route::put('profile', [StudentUserController::class, 'updateProfile'])->name('profile.update');
    
    // PROJECT MANAGEMENT
    Route::get('project', [App\Http\Controllers\Web\Student\ProjectController::class, 'index'])->name('project');
    Route::get('project/edit', [App\Http\Controllers\Web\Student\ProjectController::class, 'edit'])->name('project.edit');
    Route::put('project', [App\Http\Controllers\Web\Student\ProjectController::class, 'update'])->name('project.update');
    Route::get('project', [App\Http\Controllers\Web\Student\ProjectController::class, 'show'])->name('project'); // Hợp nhất từ khối thứ hai
    
    // TÌM KIẾM ĐỀ TÀI
    Route::get('search-topics', [App\Http\Controllers\Web\Student\ProjectController::class, 'searchTopics'])->name('search.topics');
    Route::get('public-project/{id}', [App\Http\Controllers\Web\Student\ProjectController::class, 'viewPublicProject'])->name('view.public.project');
    Route::get('download-public/{id}', [App\Http\Controllers\Web\Student\ProjectController::class, 'downloadPublicProject'])->name('download.public.project');
    Route::get('search/topics', [App\Http\Controllers\Web\Student\SearchController::class, 'topics'])->name('search.topics'); // Hợp nhất từ khối thứ hai
    
    // NOTIFICATIONS MANAGEMENT
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Student\NotificationController::class, 'index'])->name('index');
        Route::get('{id}', [App\Http\Controllers\Web\Student\NotificationController::class, 'show'])->name('show');
        Route::post('{id}/mark-read', [App\Http\Controllers\Web\Student\NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('mark-multiple-read', [App\Http\Controllers\Web\Student\NotificationController::class, 'markMultipleAsRead'])->name('mark-multiple-read');
        Route::post('mark-all-read', [App\Http\Controllers\Web\Student\NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('{id}', [App\Http\Controllers\Web\Student\NotificationController::class, 'destroy'])->name('destroy');
        Route::delete('/', [App\Http\Controllers\Web\Student\NotificationController::class, 'destroyMultiple'])->name('destroy-multiple');
        Route::delete('all/clear', [App\Http\Controllers\Web\Student\NotificationController::class, 'destroyAll'])->name('destroy-all');
        Route::get('unread-count', [App\Http\Controllers\Web\Student\NotificationController::class, 'getUnreadCount']);
    });
    
    // REGISTRATION ROUTES
    Route::prefix('register')->name('register.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Student\RegistrationController::class, 'showRegistration'])->name('index');
        Route::post('batch', [App\Http\Controllers\Web\Student\RegistrationController::class, 'registerBatch'])->name('batch');
        Route::post('supervisor', [App\Http\Controllers\Web\Student\RegistrationController::class, 'registerSupervisor'])->name('supervisor');
        Route::get('topic/{project}', [App\Http\Controllers\Web\Student\RegistrationController::class, 'showTopicRegistration'])->name('topic');
        Route::post('topic/{project}', [App\Http\Controllers\Web\Student\RegistrationController::class, 'registerTopic'])->name('topic.submit');
        
        // DEBUG ROUTE - CHỈ TRONG DEVELOPMENT
        Route::get('debug-status', function() {
            $user = Auth::user();
            $user->load(['projects', 'studentBatches.batch']);
            
            return response()->json([
                'user_id' => $user->id,
                'username' => $user->username,
                'has_project' => $user->projects ? true : false,
                'project_status' => $user->projects?->status,
                'project_title' => $user->projects?->title,
                'has_student_batch' => $user->studentBatches()->exists(),
                'should_show_completed' => $user->projects && in_array($user->projects->status, ['in_progress', 'completed', 'graded', 'archived']),
                'registration_completed' => $user->projects?->isRegistrationCompleted(),
                'debug_info' => [
                    'current_route' => request()->route()?->getName(),
                    'expected_redirect' => $user->projects && $user->projects->status !== 'draft' ? 'completed page' : 'registration form'
                ]
            ]);
        })->name('debug-status');
    });
    
    // BATCH INFORMATION
    Route::prefix('batches')->name('batches.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Student\BatchController::class, 'index'])->name('index');
        Route::get('{batch}', [App\Http\Controllers\Web\Student\BatchController::class, 'show'])->name('show');
        Route::get('available/api', [App\Http\Controllers\Web\Student\BatchController::class, 'getAvailableBatches'])->name('available');
        Route::get('{batch}/check-eligibility', [App\Http\Controllers\Web\Student\BatchController::class, 'checkRegistrationEligibility'])->name('check-eligibility');
    });
    
    // STUDENT SUBMISSION MANAGEMENT
    Route::prefix('submissions')->name('submissions.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Student\SubmissionController::class, 'index'])->name('index');
        Route::get('create/{milestone}', [App\Http\Controllers\Web\Student\SubmissionController::class, 'create'])->name('create');
        Route::post('store/{milestone}', [App\Http\Controllers\Web\Student\SubmissionController::class, 'store'])->name('store');
        Route::get('{submission}', [App\Http\Controllers\Web\Student\SubmissionController::class, 'show'])->name('show');
        Route::get('{submission}/download', [App\Http\Controllers\Web\Student\SubmissionController::class, 'download'])->name('download');
        Route::delete('{submission}', [App\Http\Controllers\Web\Student\SubmissionController::class, 'destroy'])->name('destroy');
    });
    
    // SUPERVISOR MANAGEMENT
    Route::prefix('supervisors')->name('supervisors.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Student\SupervisorController::class, 'index'])->name('index');
        Route::get('change-request', [App\Http\Controllers\Web\Student\SupervisorController::class, 'showChangeRequest'])->name('change-request');
        Route::post('change-request', [App\Http\Controllers\Web\Student\SupervisorController::class, 'submitChangeRequest'])->name('change-request.submit');
        
        // THÊM SUPERVISOR 2 ROUTES
        Route::get('add-supervisor2', [App\Http\Controllers\Web\Student\SupervisorController::class, 'showAddSupervisor2'])->name('add-supervisor2');
        Route::post('add-supervisor2', [App\Http\Controllers\Web\Student\SupervisorController::class, 'addSupervisor2'])->name('add-supervisor2.submit');
    });
    
    // SUPPORT SYSTEM
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Student\SupportController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\Web\Student\SupportController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Web\Student\SupportController::class, 'store'])->name('store');
        Route::get('{id}', [App\Http\Controllers\Web\Student\SupportController::class, 'show'])->name('show');
        Route::post('{id}/message', [App\Http\Controllers\Web\Student\SupportController::class, 'addMessage'])->name('add-message');
        Route::post('{id}/close', [App\Http\Controllers\Web\Student\SupportController::class, 'close'])->name('close');
        Route::post('{id}/stop', [App\Http\Controllers\Web\Student\SupportController::class, 'stopSupport'])->name('stop');
    });
});

// Lecturer Routes (Hợp nhất các khối lặp)
Route::middleware(['auth', 'role:lecturer'])->prefix('lecturer')->name('lecturer.')->group(function () {
    // Dashboard & Profile
    Route::get('dashboard', [LecturerUserController::class, 'dashboard'])->name('dashboard');
    Route::get('students', [LecturerUserController::class, 'viewStudents'])->name('students');
    Route::get('profile', [LecturerUserController::class, 'profile'])->name('profile');
    Route::put('profile', [LecturerUserController::class, 'updateProfile'])->name('profile.update');
    
    // Project Management
    Route::get('projects/{id}', [App\Http\Controllers\Web\Lecturer\ProjectController::class, 'show'])->name('projects.show');
    Route::post('projects/{id}/send-reminder', [App\Http\Controllers\Web\Lecturer\ProjectController::class, 'sendReminder'])->name('projects.send-reminder');
    Route::post('projects/submissions/{id}/feedback', [App\Http\Controllers\Web\Lecturer\ProjectController::class, 'updateFeedback'])->name('projects.update-feedback');
    
    // Student Contact
    Route::get('students/{id}/contact', [App\Http\Controllers\Web\Lecturer\ProjectController::class, 'studentContact'])->name('students.contact');
    Route::post('students/{id}/send-message', [App\Http\Controllers\Web\Lecturer\ProjectController::class, 'sendQuickMessage'])->name('students.send-message');
    
    // Support Management
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Lecturer\SupportController::class, 'index'])->name('index');
        Route::get('{id}', [App\Http\Controllers\Web\Lecturer\SupportController::class, 'show'])->name('show');
        Route::post('{id}/message', [App\Http\Controllers\Web\Lecturer\SupportController::class, 'addMessage'])->name('add-message');
    });
    
    // Notification Management
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'index'])->name('index');
        Route::get('{id}', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'show'])->name('show');
        Route::post('{id}/mark-read', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('mark-multiple-read', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'markMultipleAsRead'])->name('mark-multiple-read');
        Route::post('mark-all-read', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('{id}', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'destroy'])->name('destroy');
        Route::delete('destroy-multiple', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'destroyMultiple'])->name('destroy-multiple');
        Route::delete('destroy-all', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'destroyAll'])->name('destroy-all');
        Route::get('unread-count', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'getUnreadCount']);
        Route::patch('{id}/read', [App\Http\Controllers\Web\Lecturer\NotificationController::class, 'markAsRead'])->name('mark-read'); // Hợp nhất patch từ khối cuối
    });
});

// Admin Routes (Hợp nhất các khối lặp)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminUserController::class, 'dashboard'])->name('dashboard');
    Route::get('profile', [AdminUserController::class, 'profile'])->name('profile');
    Route::put('profile', [AdminUserController::class, 'updateProfile'])->name('profile.update');

    // USER MANAGEMENT - FULL CRUD
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'store'])->name('store');
        Route::get('{id}', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'show'])->name('show');
        Route::get('{id}/edit', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'edit'])->name('edit');
        Route::put('{id}', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'update'])->name('update');
        Route::delete('{id}', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'destroy'])->name('destroy');
        
        // AJAX & BULK OPERATIONS
        Route::post('bulk-delete', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::post('{id}/reset-password', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'resetPassword'])->name('reset-password');
        Route::post('{id}/update-role', [App\Http\Controllers\Web\Admin\UserManagementController::class, 'updateRole'])->name('update-role');
    });

    // Academic Management
    Route::resource('semesters', App\Http\Controllers\Web\Admin\SemesterController::class);

    // Batch Management
    Route::get('batches/check-exists', [App\Http\Controllers\Web\Admin\BatchController::class, 'checkBatchExists'])->name('batches.check-exists');
    Route::resource('batches', App\Http\Controllers\Web\Admin\BatchController::class);
    
    // Milestone Management
    Route::get('milestones-all', [App\Http\Controllers\Web\Admin\MilestoneController::class, 'indexAll'])->name('milestones.index-all');
    Route::get('milestones/batches-by-semester', [App\Http\Controllers\Web\Admin\MilestoneController::class, 'getBatchesBySemester']);
    Route::get('milestones/batch/{batchId}', [App\Http\Controllers\Web\Admin\MilestoneController::class, 'getMilestonesByBatch']);
    Route::post('milestones/batch/update', [App\Http\Controllers\Web\Admin\MilestoneController::class, 'updateBatchMilestones']);
    Route::resource('milestones', App\Http\Controllers\Web\Admin\MilestoneController::class);
    
    // Project Management
    Route::resource('projects', App\Http\Controllers\Web\Admin\ProjectController::class);
    Route::put('projects/{id}/grade', [App\Http\Controllers\Web\Admin\ProjectController::class, 'updateGrade'])->name('projects.update-grade');
    Route::put('projects/{id}/supervisor', [App\Http\Controllers\Web\Admin\ProjectController::class, 'updateSupervisor'])->name('projects.update-supervisor');
    Route::post('projects/{id}/move-to-public', [App\Http\Controllers\Web\Admin\ProjectController::class, 'moveToPublic'])->name('projects.move-to-public');
    Route::post('projects/{id}/send-warning', [App\Http\Controllers\Web\Admin\ProjectController::class, 'sendWarningNotifications'])->name('projects.send-warning');
    Route::post('projects/bulk-send-warnings', [App\Http\Controllers\Web\Admin\ProjectController::class, 'bulkSendWarnings'])->name('projects.bulk-send-warnings');
    
    // Submission Management
    Route::resource('submissions', App\Http\Controllers\Web\Admin\SubmissionController::class);
    Route::get('submissions/{id}/download', [App\Http\Controllers\Web\Admin\SubmissionController::class, 'download'])->name('submissions.download');
    
    // Notification Management
    Route::resource('notifications', App\Http\Controllers\Web\Admin\NotificationController::class);
    Route::post('notifications/bulk-send', [App\Http\Controllers\Web\Admin\NotificationController::class, 'bulkSend'])->name('notifications.bulk-send');
    Route::post('notifications/bulk-action', [App\Http\Controllers\Web\Admin\NotificationController::class, 'bulkAction'])->name('notifications.bulk-action');
    Route::delete('notifications/destroy-all', [App\Http\Controllers\Web\Admin\NotificationController::class, 'destroyAll'])->name('notifications.destroy-all');
    
    // Support System
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\Admin\SupportController::class, 'index'])->name('index');
        Route::get('{support}', [App\Http\Controllers\Web\Admin\SupportController::class, 'show'])->name('show');
        Route::post('{support}/message', [App\Http\Controllers\Web\Admin\SupportController::class, 'addMessage'])->name('add-message');
        Route::put('{support}/status', [App\Http\Controllers\Web\Admin\SupportController::class, 'updateStatus'])->name('update-status');
        Route::post('{support}/assign', [App\Http\Controllers\Web\Admin\SupportController::class, 'assignTo'])->name('assign');
        Route::put('{support}/priority', [App\Http\Controllers\Web\Admin\SupportController::class, 'updatePriority'])->name('update-priority');
        Route::post('{support}/auto-assign', [App\Http\Controllers\Web\Admin\SupportController::class, 'autoAssign'])->name('auto-assign');
        Route::delete('{support}/assignments/{assignment}', [App\Http\Controllers\Web\Admin\SupportController::class, 'unassign'])->name('unassign');
    });
    
    // Change Request Management
    Route::get('change-requests', [App\Http\Controllers\Web\Admin\ChangeRequestController::class, 'index'])->name('change-requests.index');
    Route::get('change-requests/{id}', [App\Http\Controllers\Web\Admin\ChangeRequestController::class, 'show'])->name('change-requests.show');
    Route::post('change-requests/{id}/approve', [App\Http\Controllers\Web\Admin\ChangeRequestController::class, 'approve'])->name('change-requests.approve');
    Route::post('change-requests/{id}/reject', [App\Http\Controllers\Web\Admin\ChangeRequestController::class, 'reject'])->name('change-requests.reject');
    Route::delete('change-requests/{id}', [App\Http\Controllers\Web\Admin\ChangeRequestController::class, 'destroy'])->name('change-requests.destroy');
    Route::post('change-requests/bulk-action', [App\Http\Controllers\Web\Admin\ChangeRequestController::class, 'bulkAction'])->name('change-requests.bulk-action');
});