# LOGIC KIỂM TRA MILESTONE - QUY TRÌNH THỜI GIAN

## 📋 Tổng quan
Hệ thống sử dụng Milestone để kiểm soát thời gian cho các hoạt động:
- ✅ **Nộp bài** - Chỉ được nộp trong khoảng thời gian milestone
- ✅ **Chọn giáo viên** - Chỉ được chọn trong milestone "Chọn giáo viên hướng dẫn"
- ✅ **Chấm điểm** - Chỉ được chấm trong milestone "Cập nhật điểm"

## 🕐 Quy tắc về Thời gian

### Database Schema
```sql
milestones:
  - start_date: DATE (YYYY-MM-DD) - CHỈ NGÀY, KHÔNG CÓ GIỜ
  - end_date: DATE (YYYY-MM-DD) - CHỈ NGÀY, KHÔNG CÓ GIỜ
```

### Model Cast
```php
// app/Models/Milestone.php
protected $casts = [
    'start_date' => 'date:Y-m-d', // CHỈ DATE, KHÔNG TIME
    'end_date' => 'date:Y-m-d',   // CHỈ DATE, KHÔNG TIME
];
```

### Logic So sánh (CHỈ NGÀY)
```php
// Lấy ngày hiện tại (bỏ giờ)
$today = Carbon::today(); // 00:00:00

// Parse milestone dates
$startDate = Carbon::parse($milestone->start_date)->startOfDay(); // 00:00:00
$endDate = Carbon::parse($milestone->end_date)->endOfDay();       // 23:59:59

// Kiểm tra
if ($today->lt($startDate)) {
    // Chưa đến thời gian
}
if ($today->gt($endDate)) {
    // Đã quá hạn
}
if ($today->between($startDate, $endDate)) {
    // Đang trong thời gian
}
```

## 📝 1. NỘP BÀI (Submissions)

### Controller: `SubmissionController@create`
**Logic:**
```php
// 1. Chưa đến thời gian
if ($today->lt($startDate)) {
    return "⏳ Chưa đến thời gian nộp bài";
}

// 2. Đã quá hạn
if ($today->gt($endDate)) {
    return "❌ Đã quá hạn nộp bài";
}

// 3. OK - Được phép nộp
return view('create_submission');
```

### Controller: `SubmissionController@store`
```php
// Kiểm tra lại khi submit form
if ($today->lt($startDate) || $today->gt($endDate)) {
    return "❌ Không thể nộp bài!";
}
```

### Milestones liên quan
- `Nộp đề cương`
- `Nộp báo cáo tiến độ`
- `Nộp đồ án cuối cùng`

---

## 🎯 2. CHẤM ĐIỂM (Grading)

### Controller: `ProjectController@updateGrade`
**Logic:**
```php
// Lấy milestone "Cập nhật điểm"
$gradingMilestone = Milestone::where('batch_id', $project->batch_id)
                            ->where('name', 'Cập nhật điểm')
                            ->first();

if ($gradingMilestone) {
    $today = Carbon::today();
    $startDate = Carbon::parse($gradingMilestone->start_date)->startOfDay();
    $endDate = Carbon::parse($gradingMilestone->end_date)->endOfDay();
    
    // Chưa đến thời gian
    if ($today->lt($startDate)) {
        return "⏳ Chưa đến thời gian chấm điểm!";
    }
    
    // Đã hết thời gian
    if ($today->gt($endDate)) {
        return "❌ Đã hết thời gian chấm điểm!";
    }
}

// OK - Được phép chấm điểm
// Tiếp tục kiểm tra đã nộp đủ bài chưa...
```

### View: `admin/projects/show.blade.php`
- Form chấm điểm chỉ hiện khi trong thời gian milestone
- Ngoài thời gian sẽ hiện thông báo

---

## 👨‍🏫 3. CHỌN GIÁO VIÊN (Supervisor Selection)

### Logic tương tự
```php
// Milestone: "Chọn giáo viên hướng dẫn"
$supervisorMilestone = Milestone::where('batch_id', $batchId)
                                ->where('name', 'Chọn giáo viên hướng dẫn')
                                ->first();

if ($supervisorMilestone) {
    $today = Carbon::today();
    $startDate = Carbon::parse($supervisorMilestone->start_date)->startOfDay();
    $endDate = Carbon::parse($supervisorMilestone->end_date)->endOfDay();
    
    if ($today->lt($startDate) || $today->gt($endDate)) {
        return "⏳ Không trong thời gian chọn giáo viên!";
    }
}
```

---

## 📊 4. HIỂN THỊ TRẠNG THÁI MILESTONE

### Trong Views
```blade
@php
    $today = \Carbon\Carbon::today();
    $startDate = \Carbon\Carbon::parse($milestone->start_date)->startOfDay();
    $endDate = \Carbon\Carbon::parse($milestone->end_date)->endOfDay();
    
    $isUpcoming = $today->lt($startDate);
    $isActive = $today->between($startDate, $endDate);
    $isExpired = $today->gt($endDate);
@endphp

@if($isActive)
    <span class="badge bg-success">Đang diễn ra</span>
@elseif($isUpcoming)
    <span class="badge bg-primary">Sắp tới</span>
@else
    <span class="badge bg-secondary">Đã kết thúc</span>
@endif
```

---

## 🔍 5. CÁC MILESTONE CHUẨN (6 Milestones)

### Theo thứ tự thời gian
1. **Chọn giáo viên hướng dẫn** - Sinh viên chọn GVHD
2. **Nộp đề cương** - Nộp file đề cương
3. **Nộp báo cáo tiến độ** - Nộp file báo cáo giữa kỳ
4. **Nộp đồ án cuối cùng** - Nộp file đồ án hoàn chỉnh
5. **Hội đồng đánh giá** - Thời gian hội đồng chấm
6. **Cập nhật điểm** - Admin/GVHD cập nhật điểm vào hệ thống

### Lưu ý
- Các milestone KHÔNG được chồng lấn thời gian
- Thứ tự milestone phải tuân thủ logic (không thể nộp đề cương sau khi đã nộp đồ án cuối)
- Admin có thể điều chỉnh ngày trong `admin/milestones/index-all`

---

## ✅ CHECKLIST ĐÃ TRIỂN KHAI

### ✅ Nộp bài (Submissions)
- [x] `SubmissionController@create` - Kiểm tra thời gian trước khi vào form
- [x] `SubmissionController@store` - Kiểm tra thời gian khi submit
- [x] Hiển thị thông báo rõ ràng (còn X ngày, đã quá hạn Y ngày)

### ✅ Chấm điểm (Grading)
- [x] `ProjectController@updateGrade` - Kiểm tra milestone "Cập nhật điểm"
- [x] Hiển thị thông báo khi chưa đến/đã hết thời gian

### ⏳ CẦN BỔ SUNG (Nếu cần)
- [ ] Chọn giáo viên - Kiểm tra milestone "Chọn giáo viên hướng dẫn"
- [ ] Tự động ẩn/hiện nút "Nộp bài" theo milestone
- [ ] Dashboard hiển thị milestone đang active

---

## 🎯 VÍ DỤ THỰC TẾ

### Scenario 1: Sinh viên nộp bài
```
Milestone: "Nộp đề cương"
  - start_date: 2025-11-01
  - end_date: 2025-11-15

Hôm nay: 2025-10-31
=> ⏳ Chưa đến thời gian (bắt đầu sau 1 ngày)

Hôm nay: 2025-11-10
=> ✅ Được phép nộp (còn 5 ngày)

Hôm nay: 2025-11-16
=> ❌ Đã quá hạn (quá hạn 1 ngày)
```

### Scenario 2: Admin chấm điểm
```
Milestone: "Cập nhật điểm"
  - start_date: 2025-12-20
  - end_date: 2025-12-31

Hôm nay: 2025-12-15
=> ⏳ Chưa đến thời gian chấm điểm (bắt đầu sau 5 ngày)

Hôm nay: 2025-12-25
=> ✅ Được phép chấm điểm (còn 6 ngày)

Hôm nay: 2026-01-01
=> ❌ Đã hết thời gian chấm điểm (hết hạn từ 31/12)
```

---

## 💡 LƯU Ý QUAN TRỌNG

### ⚠️ KHÔNG CÓ GIỜ!
```php
// ❌ SAI
$milestone->start_date = '2025-11-01 08:00:00'; // KHÔNG LƯU GIỜ

// ✅ ĐÚNG
$milestone->start_date = '2025-11-01'; // CHỈ NGÀY
```

### ⚠️ So sánh phải dùng Carbon::today()
```php
// ❌ SAI
$now = Carbon::now(); // Có giờ, phút, giây
if ($now->gt($milestone->end_date)) {} // Sai logic

// ✅ ĐÚNG
$today = Carbon::today(); // 00:00:00, bỏ giờ
if ($today->gt($endDate)) {} // Đúng logic
```

### ⚠️ endOfDay() cho end_date
```php
// Cho phép nộp bài CẢ NGÀY cuối cùng
$endDate = Carbon::parse($milestone->end_date)->endOfDay(); // 23:59:59

// VD: end_date = 2025-11-15
// => Cho phép nộp đến hết 23:59:59 ngày 15/11
```

---

## 📞 HỖ TRỢ

Nếu cần thêm tính năng kiểm tra milestone cho:
- Chọn giáo viên
- Đăng ký đồ án
- Hội đồng đánh giá
- ...

Chỉ cần áp dụng cùng logic trên vào controller tương ứng.
