<?php

use App\Http\Controllers\Web\Admin\AllocationController;
use App\Http\Controllers\Web\Admin\BatchController;
use App\Http\Controllers\Web\Admin\ChangeRequestController;
use App\Http\Controllers\Web\Admin\MilestoneController;
use App\Http\Controllers\Web\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Web\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Web\Admin\PublicLibraryController;
use App\Http\Controllers\Web\Admin\ReportController;
use App\Http\Controllers\Web\Admin\SemesterController;
use App\Http\Controllers\Web\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\Web\Admin\SupportController as AdminSupportController;
use App\Http\Controllers\Web\Admin\UserController as AdminUserController;
use App\Http\Controllers\Web\Admin\UserManagementController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\GuestController;
use App\Http\Controllers\Web\Lecturer\NotificationController as LecturerNotificationController;
use App\Http\Controllers\Web\Lecturer\ProjectController as LecturerProjectController;
use App\Http\Controllers\Web\Lecturer\SupportController as LecturerSupportController;
use App\Http\Controllers\Web\Lecturer\UserController as LecturerUserController;
use App\Http\Controllers\Web\Student\BatchController as StudentBatchController;
use App\Http\Controllers\Web\Student\ChangeRequestController as StudentChangeRequestController;
use App\Http\Controllers\Web\Student\NotificationController as StudentNotificationController;
use App\Http\Controllers\Web\Student\ProjectController as StudentProjectController;
use App\Http\Controllers\Web\Student\RegistrationController as StudentRegistrationController;
use App\Http\Controllers\Web\Student\SearchController as StudentSearchController;
use App\Http\Controllers\Web\Student\SubmissionController as StudentSubmissionController;
use App\Http\Controllers\Web\Student\SupervisorController as StudentSupervisorController;
use App\Http\Controllers\Web\Student\SupportController as StudentSupportController;
use App\Http\Controllers\Web\Student\UserController as StudentUserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Trang chủ
Route::view('/', 'index')->name('home');

// Guest routes - Public access - FIX: REDIRECT IF LOGGED IN
Route::prefix('guest')->name('guest.')->group(function () {
    // MIDDLEWARE: Redirect to dashboard if already logged in
    Route::middleware(['web', 'redirectIfAuthenticated'])->group(function () {
        Route::get('/library', [GuestController::class, 'library'])->name('library');
        Route::get('/project/{id}', [GuestController::class, 'projectDetail'])->name('project.detail');
        Route::get('/project/{id}/download', [GuestController::class, 'downloadProject'])->name('project.download');
        Route::get('/contact', [GuestController::class, 'contact'])->name('contact');
        Route::post('/contact', [GuestController::class, 'contactSubmit'])->name('contact.submit');
    });
});

// Auth Routes
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('logout', [AuthController::class, 'logoutGet'])->name('logout.get');

    Route::middleware(['auth'])->group(function () {
        Route::get('change-password', [AuthController::class, 'showChangePassword'])->name('change-password');
        Route::post('change-password', [AuthController::class, 'changePassword'])->name('change-password.submit');
    });
});

// Dashboard route sau login
Route::middleware(['auth', 'active'])->get('/dashboard', function () {
    $role = session('role') ?? null;

    return match ($role) {
        'student' => redirect()->route('student.dashboard'),
        'lecturer' => redirect()->route('lecturer.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        default => redirect()->route('home'),
    };
})->name('dashboard');

// Student Routes
Route::middleware(['auth', 'active', 'role:student'])->prefix('student')->name('student.')->group(function () {
    // Dashboard & Profile
    Route::get('/dashboard', [StudentUserController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [StudentUserController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentUserController::class, 'updateProfile'])->name('profile.update');

    // PROJECT MANAGEMENT - OPTION 2: SỬ DỤNG RESOURCE ROUTE
    Route::resource('project', StudentProjectController::class, [
        'only' => ['index', 'show', 'edit', 'update'],
        'names' => [
            'index' => 'project',
            'show' => 'project.show',
            'edit' => 'project.edit',
            'update' => 'project.update',
        ],
    ]);
    Route::post('project/update-title', [StudentProjectController::class, 'updateTitle'])->name('project.update-title');

    // TÌM KIẾM ĐỀ TÀI - CHUYỂN SANG SEARCHCONTROLLER
    Route::get('search-topics', [StudentSearchController::class, 'topics'])->name('search.topics');
    Route::get('public-project/{id}', [StudentSearchController::class, 'viewPublicProject'])->name('view.public.project');
    Route::get('download-public/{id}', [StudentSearchController::class, 'downloadPublicProject'])->name('download.public.project');

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [StudentNotificationController::class, 'index'])->name('index');
        Route::get('{id}', [StudentNotificationController::class, 'show'])->name('show');
        Route::post('{id}/mark-read', [StudentNotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('mark-multiple-read', [StudentNotificationController::class, 'markMultipleAsRead'])->name('mark-multiple-read');
        Route::post('mark-all-read', [StudentNotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('{id}', [StudentNotificationController::class, 'destroy'])->name('destroy');
        Route::delete('/', [StudentNotificationController::class, 'destroyMultiple'])->name('destroy-multiple');
        Route::delete('all/clear', [StudentNotificationController::class, 'destroyAll'])->name('destroy-all');
        Route::get('unread-count', [StudentNotificationController::class, 'getUnreadCount']);
    });

    // Registration
    Route::prefix('register')->name('register.')->group(function () {
        Route::get('/', [StudentRegistrationController::class, 'showRegistration'])->name('index');
        Route::post('batch', [StudentRegistrationController::class, 'registerBatch'])->name('batch');
        Route::post('supervisor', [StudentRegistrationController::class, 'registerSupervisor'])->name('supervisor');
        Route::post('supervisor/skip', [StudentRegistrationController::class, 'skipSupervisor'])->name('supervisor.skip');
        Route::get('topic/{project}', [StudentRegistrationController::class, 'showTopicRegistration'])->name('topic');
        Route::post('topic/{project}', [StudentRegistrationController::class, 'registerTopic'])->name('topic.submit');
    });

    // Batches
    Route::prefix('batches')->name('batches.')->group(function () {
        Route::get('/', [StudentBatchController::class, 'index'])->name('index');
        Route::get('{batch}', [StudentBatchController::class, 'show'])->name('show');
        Route::get('available/api', [StudentBatchController::class, 'getAvailableBatches'])->name('available');
        Route::get('{batch}/check-eligibility', [StudentBatchController::class, 'checkRegistrationEligibility'])->name('check-eligibility');
    });

    // Submissions
    Route::prefix('submissions')->name('submissions.')->group(function () {
        Route::get('/', [StudentSubmissionController::class, 'index'])->name('index');
        Route::get('create/{milestone}', [StudentSubmissionController::class, 'create'])->name('create');
        Route::post('store', [StudentSubmissionController::class, 'store'])->name('store');
        Route::get('{submission}', [StudentSubmissionController::class, 'show'])->name('show');
        Route::get('{submission}/download', [StudentSubmissionController::class, 'download'])->name('download');
        Route::delete('{submission}', [StudentSubmissionController::class, 'destroy'])->name('destroy');
    });

    // Supervisors
    Route::prefix('supervisors')->name('supervisors.')->group(function () {
        Route::get('/', [StudentSupervisorController::class, 'index'])->name('index');
        Route::get('change-request', [StudentSupervisorController::class, 'showChangeRequest'])->name('change-request');
        Route::post('change-request', [StudentSupervisorController::class, 'submitChangeRequest'])->name('change-request.submit');
        Route::get('add-supervisor2', [StudentSupervisorController::class, 'showAddSupervisor2'])->name('add-supervisor2');
        Route::post('add-supervisor2', [StudentSupervisorController::class, 'addSupervisor2'])->name('add-supervisor2.submit');
    });

    // Support
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/', [StudentSupportController::class, 'index'])->name('index');
        Route::get('create', [StudentSupportController::class, 'create'])->name('create');
        Route::post('/', [StudentSupportController::class, 'store'])->name('store');
        Route::get('{id}', [StudentSupportController::class, 'show'])->name('show');
        Route::post('{id}/message', [StudentSupportController::class, 'addMessage'])->name('add-message');
        Route::post('{id}/close', [StudentSupportController::class, 'close'])->name('close');
        Route::post('{id}/stop', [StudentSupportController::class, 'stopSupport'])->name('stop');
    });

    // Search
    Route::prefix('search')->group(function () {
        Route::get('/topics', [StudentSearchController::class, 'topics'])->name('search.topics');
        Route::get('/topics/{id}', [StudentSearchController::class, 'topicDetail'])->name('search.topic-detail');
        Route::get('/topics/{id}/download', [StudentSearchController::class, 'downloadTopic'])->name('search.download');
    });

    // Change Requests
    Route::prefix('change-requests')->name('change-requests.')->group(function () {
        Route::get('/', [StudentChangeRequestController::class, 'index'])->name('index');
        Route::get('/create', [StudentChangeRequestController::class, 'create'])->name('create');
        Route::post('/', [StudentChangeRequestController::class, 'store'])->name('store');
        Route::get('/{id}', [StudentChangeRequestController::class, 'show'])->name('show');
        Route::delete('/{id}', [StudentChangeRequestController::class, 'destroy'])->name('destroy');
    });
});

// Lecturer Routes
Route::middleware(['auth', 'active', 'role:lecturer'])->prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('dashboard', [LecturerUserController::class, 'dashboard'])->name('dashboard');
    Route::get('students', [LecturerUserController::class, 'viewStudents'])->name('students');
    Route::get('profile', [LecturerUserController::class, 'profile'])->name('profile');
    Route::put('profile', [LecturerUserController::class, 'updateProfile'])->name('profile.update');

    // Projects
    Route::get('projects/{id}', [LecturerProjectController::class, 'show'])->name('projects.show');
    Route::post('projects/{id}/send-reminder', [LecturerProjectController::class, 'sendReminder'])->name('projects.send-reminder');
    Route::post('projects/submissions/{id}/feedback', [LecturerProjectController::class, 'updateFeedback'])->name('projects.update-feedback');
    Route::get('students/{id}/contact', [LecturerProjectController::class, 'studentContact'])->name('students.contact');
    Route::post('students/{id}/send-message', [LecturerProjectController::class, 'sendQuickMessage'])->name('students.send-message');

    // Support
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/', [LecturerSupportController::class, 'index'])->name('index');
        Route::get('{id}', [LecturerSupportController::class, 'show'])->name('show');
        Route::post('{id}/message', [LecturerSupportController::class, 'addMessage'])->name('add-message');
    });

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [LecturerNotificationController::class, 'index'])->name('index');
        // Specific bulk routes FIRST to avoid being captured by `{id}` below
        Route::post('mark-multiple-read', [LecturerNotificationController::class, 'markMultipleAsRead'])->name('mark-multiple-read');
        Route::post('mark-all-read', [LecturerNotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('destroy-multiple', [LecturerNotificationController::class, 'destroyMultiple'])->name('destroy-multiple');
        Route::delete('destroy-all', [LecturerNotificationController::class, 'destroyAll'])->name('destroy-all');
        Route::get('unread-count', [LecturerNotificationController::class, 'getUnreadCount']);

        // Routes with {id} come AFTER and are constrained to numeric IDs
        Route::get('{id}', [LecturerNotificationController::class, 'show'])->name('show')->whereNumber('id');
        Route::post('{id}/mark-read', [LecturerNotificationController::class, 'markAsRead'])->name('mark-read')->whereNumber('id');
        Route::patch('{id}/read', [LecturerNotificationController::class, 'markAsRead'])->whereNumber('id');
        Route::delete('{id}', [LecturerNotificationController::class, 'destroy'])->name('destroy')->whereNumber('id');
    });
});

// Admin Routes
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminUserController::class, 'dashboard'])->name('dashboard');
    Route::get('profile', [AdminUserController::class, 'profile'])->name('profile');
    Route::put('profile', [AdminUserController::class, 'updateProfile'])->name('profile.update');

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::get('import', [UserManagementController::class, 'importStart'])->name('import');
        Route::get('import/template/student', [UserManagementController::class, 'downloadStudentTemplate'])->name('import.template.student');
        Route::get('import/template/lecturer', [UserManagementController::class, 'downloadLecturerTemplate'])->name('import.template.lecturer');
        Route::post('import', [UserManagementController::class, 'importProcess'])->name('import.process');
        Route::post('import/stream', [UserManagementController::class, 'importStream'])->name('import.stream');
        Route::get('create', [UserManagementController::class, 'create'])->name('create');
        Route::post('/', [UserManagementController::class, 'store'])->name('store');
        Route::get('{id}', [UserManagementController::class, 'show'])->name('show');
        Route::get('{id}/edit', [UserManagementController::class, 'edit'])->name('edit');
        Route::put('{id}', [UserManagementController::class, 'update'])->name('update');
        Route::post('{id}/supervisor', [UserManagementController::class, 'updateSupervisor'])->name('update.supervisor');
        Route::delete('{id}/inactive', [UserManagementController::class, 'destroyInactive'])->name('destroy.inactive');
        Route::delete('{id}', [UserManagementController::class, 'destroy'])->name('destroy');
        Route::post('bulk-delete', [UserManagementController::class, 'bulkDestroy'])->name('bulk-destroy');
        Route::post('{id}/reset-password', [UserManagementController::class, 'resetPassword'])->name('reset-password');
        Route::post('{id}/update-role', [UserManagementController::class, 'updateRole'])->name('update-role');
        Route::post('{id}/update-batches', [UserManagementController::class, 'updateBatches'])->name('update-batches');
        // Active toggles
        Route::post('{id}/activate', [UserManagementController::class, 'activate'])->name('activate');
        Route::post('{id}/deactivate', [UserManagementController::class, 'deactivate'])->name('deactivate');
        Route::post('bulk-set-active', [UserManagementController::class, 'bulkSetActive'])->name('bulk-set-active');
    });

    // Semesters
    Route::get('semesters/check-exists', [SemesterController::class, 'checkExists'])->name('semesters.check-exists');
    Route::resource('semesters', SemesterController::class);

    // Batches
    Route::get('batches/check-exists', [BatchController::class, 'checkBatchExists'])->name('batches.check-exists');
    Route::post('batches/{id}/bulk-register', [BatchController::class, 'bulkRegisterStudents'])->name('batches.bulk-register');
    Route::post('batches/bulk-unregister', [BatchController::class, 'bulkUnregister'])->name('batches.bulk-unregister');
    Route::get('batches/{id}/export-students', [BatchController::class, 'exportStudents'])->name('batches.export-students');
    Route::post('batches/{id}/regenerate-milestones', [BatchController::class, 'regenerateMilestones'])->name('batches.regenerate-milestones');

    // Lecturer Management in Batch
    Route::post('batches/{id}/lecturers', [BatchController::class, 'updateLecturers'])->name('batches.add-lecturer');
    Route::delete('batches/{id}/lecturers/{lecturerId}', [BatchController::class, 'removeLecturer'])->name('batches.remove-lecturer');
    Route::get('batches/{id}/available-lecturers', [BatchController::class, 'getAvailableLecturers'])->name('batches.available-lecturers');

    Route::resource('batches', BatchController::class);

    // Allocation
    Route::get('allocation/export', [AllocationController::class, 'export'])->name('allocation.export');
    Route::get('allocation', [AllocationController::class, 'index'])->name('allocation.index');
    Route::post('allocation/{batchId}/auto-assign', [AllocationController::class, 'autoAssign'])->name('allocation.auto-assign');
    Route::post('allocation/{batchId}/auto-assign/stream', [AllocationController::class, 'autoAssignStream'])->name('allocation.auto-assign-stream');
    Route::post('allocation/{batchId}/manual-assign', [AllocationController::class, 'manualAssign'])->name('allocation.manual-assign');

    // Milestones
    Route::get('milestones-all', [MilestoneController::class, 'indexAll'])->name('milestones.index-all');
    Route::get('milestones/batches-by-semester', [MilestoneController::class, 'getBatchesBySemester']);
    Route::get('milestones/batch/{batchId}', [MilestoneController::class, 'getMilestonesByBatch']);
    Route::post('milestones/batch/update', [MilestoneController::class, 'updateBatchMilestones']);
    Route::resource('milestones', MilestoneController::class);

    // Projects
    Route::resource('projects', AdminProjectController::class);
    Route::put('projects/{project}/grade', [AdminProjectController::class, 'updateGrade'])->name('projects.update-grade');
    Route::delete('projects/{project}/grade', [AdminProjectController::class, 'deleteGrade'])->name('projects.delete-grade'); // New route
    Route::put('projects/{id}/supervisor', [AdminProjectController::class, 'updateSupervisor'])->name('projects.update-supervisor');
    Route::post('projects/{id}/move-to-public', [AdminProjectController::class, 'moveToPublic'])->name('projects.move-to-public');
    Route::post('projects/{project}/send-warning', [AdminProjectController::class, 'sendWarningNotifications'])->name('projects.send-warning');
    Route::post('projects/bulk-send-warnings', [AdminProjectController::class, 'bulkSendWarnings'])->name('projects.bulk-send-warnings');

    // Submission Management
    Route::get('submissions/{id}', [AdminSubmissionController::class, 'show'])->name('submissions.show');
    Route::get('submissions/{id}/download', [AdminSubmissionController::class, 'download'])->name('submissions.download');
    Route::put('submissions/{id}/feedback', [AdminSubmissionController::class, 'updateFeedback'])->name('submissions.feedback');
    Route::delete('submissions/{id}', [AdminSubmissionController::class, 'destroy'])->name('submissions.destroy');

    // Notifications
    Route::post('notifications/bulk-send', [AdminNotificationController::class, 'bulkSend'])->name('notifications.bulk-send');
    Route::post('notifications/bulk-action', [AdminNotificationController::class, 'bulkAction'])->name('notifications.bulk-action');
    Route::post('notifications/mark-all-read', [AdminNotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('notifications/destroy-all', [AdminNotificationController::class, 'destroyAll'])->name('notifications.destroy-all');
    Route::resource('notifications', AdminNotificationController::class);

    // Support
    Route::prefix('support')->name('support.')->group(function () {
        Route::get('/', [AdminSupportController::class, 'index'])->name('index');
        Route::get('{support}', [AdminSupportController::class, 'show'])->name('show');
        Route::post('{support}/message', [AdminSupportController::class, 'addMessage'])->name('add-message');
        Route::put('{support}/status', [AdminSupportController::class, 'updateStatus'])->name('update-status');
        Route::post('{support}/assign', [AdminSupportController::class, 'assignTo'])->name('assign');
        Route::put('{support}/priority', [AdminSupportController::class, 'updatePriority'])->name('update-priority');
        Route::post('{support}/auto-assign', [AdminSupportController::class, 'autoAssign'])->name('auto-assign');
        Route::delete('{support}/assignments/{assignment}', [AdminSupportController::class, 'unassign'])->name('unassign');
    });

    // Change Requests
    Route::get('change-requests', [ChangeRequestController::class, 'index'])->name('change-requests.index');
    Route::get('change-requests/{id}', [ChangeRequestController::class, 'show'])->name('change-requests.show');
    Route::post('change-requests/{id}/approve', [ChangeRequestController::class, 'approve'])->name('change-requests.approve');
    Route::post('change-requests/{id}/reject', [ChangeRequestController::class, 'reject'])->name('change-requests.reject');
    Route::delete('change-requests/{id}', [ChangeRequestController::class, 'destroy'])->name('change-requests.destroy');
    Route::post('change-requests/bulk-action', [ChangeRequestController::class, 'bulkAction'])->name('change-requests.bulk-action');

    // Public Library Management
    Route::prefix('public-library')->name('public-library.')->group(function () {
        Route::get('/', [PublicLibraryController::class, 'index'])->name('index');
        Route::get('{id}', [PublicLibraryController::class, 'show'])->name('show');
        Route::get('{id}/edit', [PublicLibraryController::class, 'edit'])->name('edit');
        Route::put('{id}', [PublicLibraryController::class, 'update'])->name('update');
        Route::delete('{id}', [PublicLibraryController::class, 'destroy'])->name('destroy');
        Route::get('{id}/download', [PublicLibraryController::class, 'download'])->name('download');
    });

    // Reports & Analytics
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('submissions', [ReportController::class, 'submissions'])->name('submissions');
        Route::get('grades', [ReportController::class, 'grades'])->name('grades');
        Route::get('students', [ReportController::class, 'students'])->name('students');
        Route::get('public-library', [ReportController::class, 'publicLibrary'])->name('public-library');
        Route::post('export', [ReportController::class, 'export'])->name('export');
    });
});
