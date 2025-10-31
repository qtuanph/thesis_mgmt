<?php
/**
 * Script để tạo test data cho Notification features
 * Chạy: php database/test_notifications_demo.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

echo "🚀 Creating test notifications...\n\n";

// 1. Get users by role
$students = User::whereHas('roles', function($q) {
    $q->where('name', 'student');
})->limit(5)->get();

$lecturers = User::whereHas('roles', function($q) {
    $q->where('name', 'lecturer');
})->limit(3)->get();

$admins = User::whereHas('roles', function($q) {
    $q->where('name', 'admin');
})->limit(2)->get();

echo "✅ Found:\n";
echo "   - Students: " . $students->count() . "\n";
echo "   - Lecturers: " . $lecturers->count() . "\n";
echo "   - Admins: " . $admins->count() . "\n\n";

// 2. Create sample notifications for students
if ($students->count() > 0) {
    echo "📨 Creating notifications for students...\n";
    
    foreach ($students as $student) {
        // Info notification
        Notification::create([
            'user_id' => $student->id,
            'title' => 'Thông báo về lịch học',
            'message' => 'Lịch học môn Đồ án tốt nghiệp đã được cập nhật. Vui lòng kiểm tra lại.',
            'type' => 'info',
            'is_read' => false
        ]);
        
        // Warning notification
        Notification::create([
            'user_id' => $student->id,
            'title' => 'Cảnh báo: Deadline nộp báo cáo',
            'message' => 'Deadline nộp báo cáo tiến độ là 30/10/2025. Vui lòng hoàn thành đúng hạn.',
            'type' => 'warning',
            'is_read' => rand(0, 1) // Random read/unread
        ]);
    }
    
    echo "   ✓ Created 2 notifications per student\n\n";
}

// 3. Create sample notifications for lecturers
if ($lecturers->count() > 0) {
    echo "📨 Creating notifications for lecturers...\n";
    
    foreach ($lecturers as $lecturer) {
        // Success notification
        Notification::create([
            'user_id' => $lecturer->id,
            'title' => 'Sinh viên đã nộp báo cáo',
            'message' => 'Sinh viên Nguyễn Văn A đã nộp báo cáo tiến độ tháng 10. Vui lòng kiểm tra và phản hồi.',
            'type' => 'success',
            'is_read' => false
        ]);
        
        // System notification
        Notification::create([
            'user_id' => $lecturer->id,
            'title' => 'Hệ thống bảo trì',
            'message' => 'Hệ thống sẽ bảo trì vào 2h sáng ngày 29/10/2025. Vui lòng lưu công việc trước khi đóng.',
            'type' => 'system',
            'is_read' => true
        ]);
    }
    
    echo "   ✓ Created 2 notifications per lecturer\n\n";
}

// 4. Create sample notifications for admins
if ($admins->count() > 0) {
    echo "📨 Creating notifications for admins...\n";
    
    foreach ($admins as $admin) {
        // Error notification
        Notification::create([
            'user_id' => $admin->id,
            'title' => 'Lỗi hệ thống cần xử lý',
            'message' => 'Phát hiện lỗi trong module quản lý đồ án. Cần kiểm tra và sửa chữa ngay.',
            'type' => 'error',
            'is_read' => false
        ]);
        
        // Danger notification
        Notification::create([
            'user_id' => $admin->id,
            'title' => 'Cảnh báo bảo mật',
            'message' => 'Phát hiện nhiều lần đăng nhập thất bại từ IP lạ. Vui lòng kiểm tra log hệ thống.',
            'type' => 'danger',
            'is_read' => false
        ]);
    }
    
    echo "   ✓ Created 2 notifications per admin\n\n";
}

// 5. Create some old notifications (for testing filters)
echo "📅 Creating old notifications...\n";

if ($students->count() > 0) {
    $oldStudent = $students->first();
    
    Notification::create([
        'user_id' => $oldStudent->id,
        'title' => 'Thông báo cũ đã đọc',
        'message' => 'Đây là thông báo từ tuần trước.',
        'type' => 'info',
        'is_read' => true,
        'created_at' => now()->subDays(7)
    ]);
    
    Notification::create([
        'user_id' => $oldStudent->id,
        'title' => 'Thông báo cũ chưa đọc',
        'message' => 'Đây là thông báo chưa đọc từ 3 ngày trước.',
        'type' => 'warning',
        'is_read' => false,
        'created_at' => now()->subDays(3)
    ]);
}

echo "   ✓ Created old notifications\n\n";

// 6. Summary
$totalNotifications = Notification::count();
$unreadNotifications = Notification::where('is_read', false)->count();

echo "========================================\n";
echo "✨ SUMMARY\n";
echo "========================================\n";
echo "Total notifications created: " . $totalNotifications . "\n";
echo "Unread notifications: " . $unreadNotifications . "\n";
echo "Read notifications: " . ($totalNotifications - $unreadNotifications) . "\n\n";

echo "🎯 Next steps:\n";
echo "1. Login as admin\n";
echo "2. Go to /admin/notifications\n";
echo "3. Test all features:\n";
echo "   - Filters (status, type, role)\n";
echo "   - Search\n";
echo "   - View details\n";
echo "   - Bulk actions\n";
echo "   - Create new notification\n";
echo "   - Bulk send\n\n";

echo "✅ Done!\n";
