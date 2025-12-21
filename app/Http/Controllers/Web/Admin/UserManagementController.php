<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Display a listing of users với filtering và search
     */
    public function index(Request $request)
    {
        // Redirect to student tab if no role specified
        if (! $request->filled('role')) {
            return redirect()->route('admin.users.index', ['role' => 'student']);
        }

        // Eager load relationships based on role
        if ($request->role == 'lecturer') {
            $query = User::with(['roles', 'batches']);
        } else {
            $query = User::with(['roles', 'studentBatches.batch']);
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        // Filter by active state
        if ($request->filled('active')) {
            $active = $request->active;
            if ($active === '1' || $active === 1 || $active === true || $active === 'true') {
                $query->where('active', true);
            } elseif ($active === '0' || $active === 0 || $active === false || $active === 'false') {
                $query->where('active', false);
            }
        }

        // Search by username, display_name, email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'LIKE', "%{$search}%")
                    ->orWhere('display_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Filter by major
        if ($request->filled('major')) {
            $query->where('major', $request->major);
        }

        // Filter by Academic Year
        if ($request->filled('academic_year')) {
            $query->whereHas('studentBatches.batch.semester', function ($q) use ($request) {
                $q->where('academic_year', $request->academic_year);
            });
        }

        // Filter by Batch
        if ($request->filled('batch')) {
            $batchId = $request->batch;
            $query->where(function ($q) use ($batchId) {
                // Students in the batch
                $q->whereHas('studentBatches', function ($sq) use ($batchId) {
                    $sq->where('batch_id', $batchId);
                })
                // OR Lecturers REGISTERED in the batch
                    ->orWhereHas('batches', function ($sq) use ($batchId) {
                        $sq->where('batch_id', $batchId);
                    })
                // OR Lecturers supervising projects in the batch (Main supervisor)
                    ->orWhereHas('superviseProjects1', function ($sq) use ($batchId) {
                        $sq->where('batch_id', $batchId);
                    })
                // OR Lecturers supervising projects in the batch (Co-supervisor)
                    ->orWhereHas('superviseProjects2', function ($sq) use ($batchId) {
                        $sq->where('batch_id', $batchId);
                    });
            });
        }

        // Sort by major if requested
        if ($request->filled('sort') && $request->sort === 'major') {
            $query->orderBy('major', $request->get('direction', 'asc'));
        } else {
            // Default sort
            $query->orderBy('created_at', 'desc');
        }

        $limit = $request->input('limit', 15);
        $users = $query->paginate($limit);

        // Fix pagination to preserve filters and sorting
        $users->appends($request->only(['role', 'search', 'active', 'sort', 'direction', 'major', 'limit', 'batch', 'academic_year']));

        // Statistics
        $stats = [
            'total' => User::count(),
            'students' => User::whereHas('roles', function ($q) {
                $q->where('name', 'student');
            })->count(),
            'lecturers' => User::whereHas('roles', function ($q) {
                $q->where('name', 'lecturer');
            })->count(),
            'admins' => User::whereHas('roles', function ($q) {
                $q->where('name', 'admin');
            })->count(),
            'active' => User::where('active', true)->count(),
            'inactive' => User::where('active', false)->count(),
        ];

        // Available roles for filter
        $roles = Role::orderBy('name')->get();

        // Available Academic Years
        $academicYears = \App\Models\Semester::distinct()
            ->orderBy('academic_year', 'desc')
            ->pluck('academic_year');

        // All batches with semester for JS filtering
        $batches = \App\Models\Batch::with('semester')->orderBy('start_date', 'desc')->get();

        // Get current batch (based on current date)
        $currentBatch = \App\Models\Batch::where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        // Get batches available for registration (open and ongoing)
        $registrationBatches = \App\Models\Batch::with('semester')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->whereHas('semester', function ($q) {
                $q->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
            })
            ->orderBy('start_date', 'desc')
            ->get();

        return view('admin.users.index', compact('users', 'stats', 'roles', 'batches', 'registrationBatches', 'academicYears', 'currentBatch'));
    }

    /**
     * Activate a user (set active=true)
     */
    public function activate($id)
    {
        $user = User::with('roles')->findOrFail($id);

        if ($user->active) {
            return back()->with('info', 'Tài khoản đã ở trạng thái hoạt động.');
        }

        $user->active = true;
        $user->save();

        return back()->with('success', "Đã mở khóa tài khoản {$user->username}.");
    }

    /**
     * Deactivate a user (set active=false) with guards
     */
    public function deactivate($id)
    {
        $currentUserId = Auth::id();
        $user = User::with('roles')->findOrFail($id);

        // Prevent self-deactivation
        if ($user->id === $currentUserId) {
            return back()->withErrors(['error' => 'Không thể tự khóa tài khoản của chính mình.']);
        }

        // Prevent locking the last active admin
        $isAdmin = $user->roles->contains(fn ($r) => $r->name === 'admin');
        if ($isAdmin) {
            $activeAdmins = User::where('active', true)->whereHas('roles', function ($q) {
                $q->where('name', 'admin');
            })->count();
            if ($activeAdmins <= 1) {
                return back()->withErrors(['error' => 'Không thể khóa quản trị viên cuối cùng còn hoạt động.']);
            }
        }

        $user->active = false;
        $user->save();

        return back()->with('success', "Đã khóa tài khoản {$user->username}.");
    }

    /**
     * Bulk set active status for multiple users
     */
    public function bulkSetActive(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'active' => 'required|boolean',
        ]);

        $currentUserId = Auth::id();
        $targetActive = (bool) $request->active;
        $updated = 0;
        $errors = [];

        foreach ($request->user_ids as $uid) {
            try {
                $user = User::with('roles')->findOrFail($uid);

                // Skip self
                if ($user->id === $currentUserId) {
                    $errors[] = "Bỏ qua {$user->username}: Không thể tự thay đổi trạng thái của mình.";

                    continue;
                }

                $user->active = $targetActive;
                $user->save();
                $updated++;
            } catch (\Exception $e) {
                $errors[] = "Lỗi với User ID $uid: ".$e->getMessage();
            }
        }

        if ($updated > 0) {
            $msg = "Đã cập nhật trạng thái cho $updated người dùng.";
            if (count($errors) > 0) {
                return back()->with('success', $msg)->withErrors($errors);
            }

            return back()->with('success', $msg);
        }

        return back()->withErrors($errors ?: ['error' => 'Không có người dùng nào được cập nhật.']);
    }

    /**
     * Show import form
     */
    public function importStart()
    {
        return view('admin.users.import');
    }

    /**
     * Download student import template
     */
    public function downloadStudentTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $headers = ['STT', 'KHOA', 'KHOA_HOC', 'MSV', 'HO_VA_TEN', 'HO', 'TEN', 'LOP', 'EMAIL'];
        $sheet->fromArray($headers, null, 'A1');

        // Style header row
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ];
        $sheet->getStyle('A1:I1')->applyFromArray($headerStyle);

        // Add sample data
        $sampleData = [
            [1, 'CNTT', '60', '2051063001', 'Nguyễn Văn A', 'Nguyễn Văn', 'A', 'DHKTPM16A', 'nguyenvana@example.com'],
            [2, 'CNTT', '60', '2051063002', 'Trần Thị B', 'Trần Thị', 'B', 'DHKTPM16B', 'tranthib@example.com'],
            [3, 'CNTT', '59', '1951063003', 'Lê Văn C', 'Lê Văn', 'C', 'DHATTT16A', 'levanc@example.com'],
        ];
        $sheet->fromArray($sampleData, null, 'A2');

        // Auto-size columns
        foreach (range('A', 'I') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Add borders
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A1:I4')->applyFromArray($styleArray);

        // Download
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'mau_import_sinh_vien_'.date('YmdHis').'.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Download lecturer import template
     */
    public function downloadLecturerTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $headers = ['STT', 'MA_GV', 'HO_VA_TEN', 'HO', 'TEN', 'EMAIL', 'LINH_VUC', 'BO_MON'];
        $sheet->fromArray($headers, null, 'A1');

        // Style header row
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '70AD47']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ];
        $sheet->getStyle('A1:H1')->applyFromArray($headerStyle);

        // Add sample data
        $sampleData = [
            [1, 'GV001', 'TS. Nguyễn Văn X', 'Nguyễn Văn', 'X', 'nguyenvanx@example.com', 'Trí tuệ nhân tạo', 'Công nghệ phần mềm'],
            [2, 'GV002', 'PGS.TS. Trần Thị Y', 'Trần Thị', 'Y', 'tranthiy@example.com', 'An toàn thông tin', 'Hệ thống thông tin'],
            [3, 'GV003', 'ThS. Lê Văn Z', 'Lê Văn', 'Z', 'levanz@example.com', 'Khoa học dữ liệu', 'Khoa học máy tính'],
        ];
        $sheet->fromArray($sampleData, null, 'A2');

        // Auto-size columns
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Add borders
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A1:H4')->applyFromArray($styleArray);

        // Download
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'mau_import_giang_vien_'.date('YmdHis').'.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username|regex:/^[a-zA-Z0-9_]+$/',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'display_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20|regex:/^[\d\s\-\+\(\)]+$/',
            'major' => 'nullable|string|max:100',
            'class' => 'nullable|string|max:50',
            'role' => 'required|exists:roles,name',
        ], [
            'username.required' => 'Tên đăng nhập là bắt buộc',
            'username.unique' => 'Tên đăng nhập đã tồn tại',
            'username.regex' => 'Tên đăng nhập chỉ được chứa chữ cái, số và dấu gạch dưới',
            'email.unique' => 'Email đã được sử dụng',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'role.required' => 'Vui lòng chọn vai trò',
        ]);

        try {
            // Create user
            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'display_name' => $request->display_name,
                'phone' => $request->phone,
                'major' => $request->major,
                'class' => $request->class,
            ]);

            // Assign role
            $role = Role::where('name', $request->role)->first();
            if ($role) {
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                ]);
            }

            // Create welcome notification if Notification model exists
            if (class_exists('App\Models\Notification')) {
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Chào mừng đến với hệ thống!',
                    'message' => "Tài khoản của bạn đã được tạo thành công. Tên đăng nhập: {$user->username}. Vui lòng đổi mật khẩu sau lần đăng nhập đầu tiên.",
                    'type' => 'info',
                    'is_read' => false,
                ]);
            }

            return redirect()->route('admin.users.index')
                ->with('success', "Tạo người dùng thành công! Tài khoản: {$user->username}, Email: {$user->email}, Vai trò: ".ucfirst($request->role));

        } catch (\Exception $e) {

            return back()->withErrors(['error' => 'Lỗi tạo người dùng: '.$e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified user
     */
    public function show($id)
    {
        // Add studentBatches.batch to eager load
        $user = User::with(['roles', 'studentBatches.batch', 'batches'])->findOrFail($id);

        // Pass all batches for the edit modal
        $allBatches = \App\Models\Batch::with('semester')->orderBy('start_date', 'desc')->get();

        // Load relationships only if they exist
        if (method_exists($user, 'projects') && $user->isStudent()) {
            $user->load('projects.supervisor1');
        }

        if (method_exists($user, 'superviseProjects1') && $user->isLecturer()) {
            $user->load(['superviseProjects1', 'superviseProjects2']);
        }

        if (method_exists($user, 'notifications')) {
            $user->load('notifications');
        }

        if (method_exists($user, 'aspirations')) {
            $user->load('aspirations');
        }

        // Get all available roles
        $availableRoles = Role::orderBy('name')->get();

        // Get all lecturers for supervisor dropdown
        $lecturers = User::whereHas('roles', function ($q) {
            $q->where('name', 'lecturer');
        })->get();

        // Get user statistics - safer approach
        $userStats = [
            'total_notifications' => 0,
            'unread_notifications' => 0,
            // ... add specific student stats if needed
        ];

        // Determine which view to return based on user role
        if ($user->isStudent()) {
            return view('admin.users.student_show', compact('user', 'availableRoles', 'userStats', 'lecturers', 'allBatches'));
        } elseif ($user->isLecturer()) {
            return view('admin.users.lecturer_show', compact('user', 'availableRoles', 'userStats', 'lecturers', 'allBatches'));
        } else {
            return view('admin.users.admin_show', compact('user', 'availableRoles', 'userStats', 'lecturers', 'allBatches'));
        }
    }

    public function updateSupervisor(Request $request, $id)
    {
        $request->validate([
            'supervisor_id1' => 'nullable|exists:users,id',
            'supervisor_id2' => 'nullable|exists:users,id|different:supervisor_id1',
        ]);

        $user = User::findOrFail($id);

        // Ensure user is student
        if (! $user->isStudent()) {
            return back()->withErrors(['error' => 'Người dùng này không phải là sinh viên.']);
        }

        // Check if both are null -> user might want to remove assignment
        $isRemoving = is_null($request->supervisor_id1) && is_null($request->supervisor_id2);

        $project = $user->projects()->latest()->first();

        if ($project) {
            // CHECK PERMISSION
            if (! $project->canEditSupervisor()) {
                return back()->withErrors(['error' => '❌ Không thể sửa GVHD: Đồ án đã chấm điểm hoặc đã hết hạn phân công.']);
            }

            if ($isRemoving) {
                $project->delete();
                $msg = 'Đã xóa phân công GVHD và hủy đề tài.';
            } else {
                // Determine status: in_progress if has supervisor, draft if not
                $status = $request->supervisor_id1 ? 'in_progress' : 'draft';

                $project->supervisor_id1 = $request->supervisor_id1;
                $project->supervisor_id2 = $request->supervisor_id2;
                $project->status = $status;
                $project->save();
                $msg = 'Đã cập nhật thông tin GVHD.';
            }
        } else {
            // Only create project if we are actually assigning someone
            if ($isRemoving) {
                return back()->with('success', 'Không có thay đổi nào (chưa có đồ án để cập nhật).');
            }

            // Create new project placeholder
            $latestBatch = \App\Models\Batch::latest()->first();
            if (! $latestBatch) {
                return back()->withErrors(['error' => 'Không tìm thấy đợt đồ án nào để tạo đồ án.']);
            }

            \App\Models\Project::create([
                'student_id' => $user->id,
                'batch_id' => $latestBatch->id,
                'supervisor_id1' => $request->supervisor_id1,
                'supervisor_id2' => $request->supervisor_id2,
                'title' => 'Chưa cập nhật tên đề tài',
                'description' => 'Được tạo bởi Admin',
                'status' => 'draft',
                'code' => \App\Models\Project::generateCode($latestBatch, $user),
            ]);
            $msg = 'Đã tạo đồ án mới và phân công GVHD.';
        }
    }

    public function updateBatches(Request $request, $id)
    {
        $request->validate([
            'batch_id' => 'nullable|exists:batches,id',
        ]);

        $user = User::findOrFail($id);

        // Ensure user is student
        if (! $user->isStudent()) {
            return back()->withErrors(['error' => 'Người dùng này không phải là sinh viên.']);
        }

        // Use transaction for safe updates
        \Illuminate\Support\Facades\DB::transaction(function () use ($user, $request) {
            // Delete all existing batch registrations
            $existingBatches = $user->studentBatches()->get();
            foreach ($existingBatches as $sb) {
                $sb->delete(); // This will trigger the deleted event and cleanup
            }

            // Create new batch registration if batch_id is provided
            if ($request->filled('batch_id')) {
                \App\Models\StudentBatch::create([
                    'student_id' => $user->id,
                    'batch_id' => $request->batch_id,
                    'registered_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Đã cập nhật đợt đăng ký.');
    }

    public function destroyInactive($id)
    {
        $user = User::findOrFail($id);

        // Check if user has aspirations or projects
        $hasAspirations = $user->aspirations()->exists();
        $hasProjects = $user->projects()->exists();

        if ($hasAspirations || $hasProjects) {
            return back()->withErrors(['error' => 'Không thể xóa: Sinh viên đã đăng ký nguyện vọng hoặc có đồ án.']);
        }

        try {
            $user->delete();

            return redirect()->route('admin.users.index')
                ->with('success', "Đã xóa tài khoản không phù hợp: {$user->username}");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi khi xóa: '.$e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_]+$/', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'display_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20|regex:/^[\d\s\-\+\(\)]+$/',
            'major' => 'nullable|string|max:100',
            'class' => 'nullable|string|max:50',
            'role' => 'required|exists:roles,name',
        ], [
            'username.unique' => 'Tên đăng nhập đã tồn tại',
            'email.unique' => 'Email đã được sử dụng',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        try {
            // Update user info
            $updateData = [
                'username' => $request->username,
                'email' => $request->email,
                'display_name' => $request->display_name,
                'phone' => $request->phone,
                'major' => $request->major,
                'class' => $request->class,
                'active' => $request->has('active') ? true : false,
            ];

            // Update password if provided
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            // Update role if changed
            $currentRole = $user->roles->first();
            if (! $currentRole || $currentRole->name !== $request->role) {
                // Remove old roles
                $user->roles()->detach();

                // Add new role
                $role = Role::where('name', $request->role)->first();
                if ($role) {
                    UserRole::create([
                        'user_id' => $user->id,
                        'role_id' => $role->id,
                    ]);
                }

                // Notify user about role change if Notification exists
                if (class_exists('App\Models\Notification')) {
                    \App\Models\Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Vai trò tài khoản đã được cập nhật',
                        'message' => 'Vai trò của bạn đã được thay đổi thành: '.ucfirst($request->role).'. Vui lòng đăng nhập lại để cập nhật quyền hạn.',
                        'type' => 'info',
                        'is_read' => false,
                    ]);
                }
            }

            return redirect()->route('admin.users.show', $user->id)
                ->with('success', 'Cập nhật thông tin người dùng thành công!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi cập nhật: '.$e->getMessage()])->withInput();
        }
    }

    /**
     * Process import - Step 1: Upload File
     */
    public function importProcess(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120', // 5MB max
        ]);

        try {
            // Save to temp storage
            $path = $request->file('file')->store('temp_imports');

            return response()->json([
                'success' => true,
                'path' => $path,
                'message' => 'File uploaded successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Process import - Step 2: Stream Processing
     */
    public function importStream(Request $request)
    {
        $path = $request->input('path');
        if (! $path || ! \Illuminate\Support\Facades\Storage::exists($path)) {
            echo 'data: '.json_encode(['type' => 'error', 'message' => 'File not found'])."\n\n";
            flush();

            return;
        }

        // Disable output buffering
        if (ob_get_level()) {
            ob_end_clean();
        }

        return response()->stream(function () use ($path, $request) {
            try {
                $role = $request->input('role', 'student');
                $fullPath = \Illuminate\Support\Facades\Storage::path($path);

                // Load data
                $data = \Maatwebsite\Excel\Facades\Excel::toArray(new \App\Imports\StudentImport, $fullPath);

                if (empty($data) || empty($data[0])) {
                    $this->sendStreamEvent('error', 'File is empty or invalid format');

                    return;
                }

                $rows = $data[0];
                $total = count($rows);

                $label = ($role === 'student') ? 'Sinh viên' : 'Giảng viên';
                $this->sendStreamEvent('start', "Bắt đầu xử lý $total dòng dữ liệu ($label)...", ['total' => $total]);

                if ($role === 'student') {
                    $this->streamImportStudents($rows, $total);
                } else {
                    $this->streamImportLecturers($rows, $total);
                }

            } catch (\Exception $e) {
                $this->sendStreamEvent('error', 'Server Error: '.$e->getMessage());
            } finally {
                // Delete temp file
                if (\Illuminate\Support\Facades\Storage::exists($path)) {
                    \Illuminate\Support\Facades\Storage::delete($path);
                }
            }
        }, 200, [
            'Cache-Control' => 'no-cache',
            'Content-Type' => 'text/event-stream',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    private function sendStreamEvent($type, $message, $data = [])
    {
        $payload = array_merge(['type' => $type, 'message' => $message], $data);
        echo 'data: '.json_encode($payload)."\n\n";
        if (ob_get_length()) {
            ob_flush();
        }
        flush();
    }

    private function parseMajor($str)
    {
        $str = strtoupper($str);
        $map = [
            'CNTT' => 'Công nghệ Thông tin',
            'KTPM' => 'Kỹ thuật Phần mềm',
            'HTTT' => 'Hệ thống Thông tin',
            'ANM' => 'An ninh Mạng',
            'TTNT' => 'Trí tuệ Nhân tạo và Khoa học Dữ liệu',
            'PM' => 'Kỹ thuật Phần mềm',
            'TH' => 'Công nghệ Thông tin',
            'HT' => 'Hệ thống Thông tin',
        ];
        foreach ($map as $k => $v) {
            if (str_contains($str, $k)) {
                return $v;
            }
        }

        return 'Công nghệ Thông tin';
    }

    /**
     * Update user role - AJAX endpoint
     */
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::findOrFail($id);

        try {
            // Remove old roles
            $user->roles()->detach();

            // Add new role
            $role = Role::where('name', $request->role)->first();
            if ($role) {
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                ]);
            }

            // Create notification if available
            if (class_exists('App\Models\Notification')) {
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Vai trò tài khoản đã được cập nhật',
                    'message' => 'Vai trò của bạn đã được thay đổi thành: '.ucfirst($request->role).'. Vui lòng đăng nhập lại để cập nhật quyền hạn.',
                    'type' => 'warning',
                    'is_read' => false,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật vai trò thành: '.ucfirst($request->role),
                'new_role' => ucfirst($request->role),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi cập nhật vai trò: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $username = $user->username;

        // Prevent self-deletion
        if ($user && $user instanceof User && $user->id === Auth::id()) {
            return back()->withErrors(['error' => 'Không thể xóa tài khoản của chính mình!']);
        }

        try {
            // User model will automatically cleanup files via boot method
            $user->delete();

            return redirect()->route('admin.users.index')
                ->with('success', "Xóa người dùng {$username} thành công!");

        } catch (\Exception $e) {

            return back()->withErrors(['error' => 'Lỗi xóa người dùng: '.$e->getMessage()]);
        }
    }

    /**
     * Bulk delete users
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $deletedCount = 0;
        $errors = [];
        $currentUserId = Auth::id();

        foreach ($request->user_ids as $userId) {
            // Skip current user
            if ($userId == $currentUserId) {
                $errors[] = 'Bỏ qua: Không thể xóa tài khoản của chính mình';

                continue;
            }

            try {
                $user = User::findOrFail($userId);
                $username = $user->username;

                // Auto cleanup files via model boot
                $user->delete();
                $deletedCount++;

            } catch (\Exception $e) {
                $errors[] = "Lỗi xóa user ID {$userId}: ".$e->getMessage();
            }
        }

        if ($deletedCount > 0) {
            // bulk deletion completed
        }

        if (empty($errors)) {
            return back()->with('success', "Xóa thành công {$deletedCount} người dùng!");
        } else {
            $message = "Xóa {$deletedCount} người dùng thành công.";
            if (! empty($errors)) {
                $message .= ' Lỗi: '.implode(', ', $errors);
            }

            return back()->with('warning', $message);
        }
    }

    /**
     * Reset user password
     */
    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'new_password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        try {
            $user->update([
                'password' => Hash::make($request->new_password),
            ]);

            // Notify user if Notification exists
            if (class_exists('App\Models\Notification')) {
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Mật khẩu đã được reset',
                    'message' => 'Mật khẩu của bạn đã được admin reset. Vui lòng đăng nhập bằng mật khẩu mới và đổi mật khẩu ngay lập tức.',
                    'type' => 'warning',
                    'is_read' => false,
                ]);
            }

            return back()->with('success', 'Reset mật khẩu thành công! Đã gửi thông báo cho người dùng.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi reset mật khẩu: '.$e->getMessage()]);
        }
    }

    /**
     * Helper: Stream Import Students
     */
    protected function streamImportStudents($rows, $total)
    {
        $processed = 0;
        $inserted = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $processed++;
            usleep(20000); // 20ms delay

            // 1. Check valid row
            $msv = trim($row['msv'] ?? '');
            if (empty($msv)) {
                $this->sendStreamEvent('info', "Dòng $processed: Bỏ qua (Thiếu MSV)",
                    ['current' => $processed, 'percent' => round($processed / $total * 100)]);

                continue;
            }

            // 2. Check Duplicate
            if (User::where('username', $msv)->exists()) {
                $skipped++;
                $this->sendStreamEvent('info', "Dòng $processed: Bỏ qua MSV $msv (Đã tồn tại)",
                    ['current' => $processed, 'percent' => round($processed / $total * 100)]);

                continue;
            }

            // 3. Condition Check
            $condition = $row['duchua_du_dk'] ?? ($row['duchua_du_dieu_kien'] ?? '');
            if (! empty($condition) && str_contains(mb_strtolower($condition), 'chưa')) {
                $this->sendStreamEvent('info', "Dòng $processed: Bỏ qua MSV $msv (Không đủ đk)",
                    ['current' => $processed, 'percent' => round($processed / $total * 100)]);

                continue;
            }

            // 4. Create User
            $displayName = $row['ho_va_ten'] ?? $msv;
            $class = trim($row['lop'] ?? ($row['lop_hoc_danh_nghia'] ?? ''));
            $major = $this->parseMajor($class ?: ($row['khoa'] ?? ''));

            $user = User::create([
                'username' => $msv,
                'email' => $msv.'@tlu.edu.vn', // Default email pattern
                'password' => Hash::make($msv.'cntt'),
                'display_name' => $displayName,
                'active' => true,
                'class' => $class,
                'major' => $major,
            ]);

            $studentRole = Role::where('name', 'student')->first();
            if ($studentRole) {
                $user->roles()->attach($studentRole->id);
            }

            $inserted++;
            $this->sendStreamEvent('progress', "Đã thêm SV: $displayName ($msv)",
                ['current' => $processed, 'percent' => round($processed / $total * 100)]);
        }

        $this->sendStreamEvent('complete', "Hoàn tất! Thêm mới: $inserted, Bỏ qua: $skipped", ['reload' => true]);
    }

    /**
     * Helper: Stream Import Lecturers (Placeholder)
     */
    protected function streamImportLecturers($rows, $total)
    {
        // Placeholder for Lecturer Import Logic
        // TODO: Implement actual parsing based on Lecturer Excel structure

        $processed = 0;
        foreach ($rows as $row) {
            $processed++;
            usleep(50000); // Slower delay for demo

            $this->sendStreamEvent('info', "Đang kiểm tra dòng $processed... (Mock)",
                ['current' => $processed, 'percent' => round($processed / $total * 100)]);
        }

        $this->sendStreamEvent('complete', 'Hoàn tất giả lập! (Chức năng đang phát triển)', ['reload' => false]);
    }
}
