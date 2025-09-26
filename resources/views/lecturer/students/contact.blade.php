@extends('layouts.lecturer_dashboard')

@section('page-title', 'Thông tin liên hệ sinh viên - Giảng viên')
@section('nav-students', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #28a745;">
        <i class="bi bi-person-lines-fill me-3"></i>THÔNG TIN LIÊN HỆ SINH VIÊN
    </h1>
    <p class="lead text-muted">Chi tiết thông tin và tiến độ học tập của sinh viên</p>
</div>

<!-- Student Header Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-person-badge me-2"></i>{{ $student->display_name ?? $student->username }}
                </h5>
                <small class="text-white opacity-75">MSSV: {{ $student->username }}</small>
            </div>
            <div class="col-auto">
                <div class="text-white text-end">
                    <div class="small opacity-75">Dự án</div>
                    <strong>{{ $supervisedProject->code }}</strong>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <!-- Contact Information -->
            <div class="col-md-6">
                <h6 class="fw-bold text-success mb-3">
                    <i class="bi bi-telephone me-2"></i>Thông tin liên hệ
                </h6>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted small">EMAIL</label>
                    <div class="p-3 bg-light rounded-3 border">
                        @if($student->email)
                            <i class="bi bi-envelope me-2 text-success"></i>
                            <a href="mailto:{{ $student->email }}" class="text-decoration-none">
                                {{ $student->email }}
                            </a>
                            <button class="btn btn-sm btn-outline-success ms-2" 
                                    onclick="copyToClipboard('{{ $student->email }}')">
                                <i class="bi bi-copy"></i>
                            </button>
                        @else
                            <span class="text-muted">Chưa cập nhật</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted small">SỐ ĐIỆN THOẠI</label>
                    <div class="p-3 bg-light rounded-3 border">
                        @if($student->phone)
                            <i class="bi bi-phone me-2 text-success"></i>
                            <a href="tel:{{ $student->phone }}" class="text-decoration-none">
                                {{ $student->phone }}
                            </a>
                            <button class="btn btn-sm btn-outline-success ms-2" 
                                    onclick="copyToClipboard('{{ $student->phone }}')">
                                <i class="bi bi-copy"></i>
                            </button>
                        @else
                            <span class="text-muted">Chưa cập nhật</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted small">KHOA/LỚP</label>
                    <div class="p-3 bg-light rounded-3 border">
                        <i class="bi bi-building me-2 text-success"></i>
                        {{ $student->department ?? 'Khoa Công nghệ thông tin' }}
                    </div>
                </div>

                <!-- Quick Contact Actions -->
                <div class="mt-4">
                    <h6 class="fw-bold text-success mb-3">
                        <i class="bi bi-chat-dots me-2"></i>Liên hệ nhanh
                    </h6>
                    <div class="d-flex gap-2 flex-wrap">
                        @if($student->email)
                            <a href="mailto:{{ $student->email }}?subject=Hỗ trợ đồ án - {{ $supervisedProject->code }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-envelope me-1"></i>Gửi Email
                            </a>
                        @endif
                        
                        @if($student->phone)
                            <a href="tel:{{ $student->phone }}" class="btn btn-outline-success btn-sm">
                                <i class="bi bi-telephone me-1"></i>Gọi điện
                            </a>
                        @endif
                        
                        <button class="btn btn-outline-warning btn-sm" 
                                onclick="showReminderModal()">
                            <i class="bi bi-bell me-1"></i>Gửi nhắc nhở
                        </button>
                    </div>
                </div>
            </div>

            <!-- Project Information -->
            <div class="col-md-6">
                <h6 class="fw-bold text-success mb-3">
                    <i class="bi bi-folder-open me-2"></i>Thông tin dự án
                </h6>
                
                <div class="mb-2">
                    <strong>Đề tài:</strong> {{ $supervisedProject->title }}
                </div>
                <div class="mb-2">
                    <strong>Mã dự án:</strong> 
                    <code class="bg-light p-1 rounded">{{ $supervisedProject->code }}</code>
                </div>
                <div class="mb-2">
                    <strong>Trạng thái:</strong> 
                    <span class="badge bg-{{ $supervisedProject->status_color }}">
                        {{ $supervisedProject->status_display }}
                    </span>
                </div>
                <div class="mb-2">
                    <strong>Đợt đồ án:</strong> {{ $supervisedProject->batch->name }}
                </div>
                <div class="mb-3">
                    <strong>Học kỳ:</strong> {{ $supervisedProject->batch->semester->name }}
                </div>

                @if($supervisedProject->final_grade)
                    <div class="mb-3">
                        <strong>Điểm cuối:</strong>
                        <span class="badge bg-{{ $supervisedProject->grade_color }} fs-6">
                            {{ number_format($supervisedProject->final_grade, 2) }}/10
                        </span>
                    </div>
                @endif

                <div class="mt-4">
                    <a href="{{ route('lecturer.projects.show', $supervisedProject->id) }}" 
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-eye me-1"></i>Xem chi tiết dự án
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Student Performance Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-primary mb-2">
                    <i class="bi bi-percent"></i>
                </div>
                <h3 class="fw-bold">{{ $studentStats['project_progress'] }}%</h3>
                <p class="text-muted mb-0">Tiến độ dự án</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-success mb-2">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h3 class="fw-bold">{{ $studentStats['on_time_submissions'] }}</h3>
                <p class="text-muted mb-0">Nộp đúng hạn</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-warning mb-2">
                    <i class="bi bi-clock"></i>
                </div>
                <h3 class="fw-bold">{{ $studentStats['late_submissions'] }}</h3>
                <p class="text-muted mb-0">Nộp trễ</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-info mb-2">
                    <i class="bi bi-star"></i>
                </div>
                <h3 class="fw-bold">
                    {{ $studentStats['average_grade'] ? number_format($studentStats['average_grade'], 1) : 'N/A' }}
                </h3>
                <p class="text-muted mb-0">Điểm TB</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-activity me-2"></i>Hoạt động gần đây
        </h5>
    </div>
    <div class="card-body">
        @if($supervisedProject->submissions->count() > 0)
            <div class="row">
                @foreach($supervisedProject->submissions->take(5) as $submission)
                    <div class="col-md-6 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle bg-success d-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px;">
                                    <i class="bi bi-file-earmark text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">{{ $submission->milestone->name }}</h6>
                                <p class="text-muted small mb-1">
                                    Nộp: {{ $submission->submitted_at->format('d/m/Y H:i') }}
                                </p>
                                @if($submission->grade)
                                    <span class="badge bg-info">{{ $submission->grade }}/10</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if($studentStats['last_activity'])
                <div class="text-center mt-3 pt-3 border-top">
                    <small class="text-muted">
                        <i class="bi bi-clock me-1"></i>
                        Hoạt động cuối: {{ \Carbon\Carbon::parse($studentStats['last_activity'])->format('d/m/Y H:i') }}
                        ({{ \Carbon\Carbon::parse($studentStats['last_activity'])->diffForHumans() }})
                    </small>
                </div>
            @endif
        @else
            <div class="text-center py-4">
                <i class="bi bi-file-x text-muted" style="font-size: 3rem;"></i>
                <h6 class="mt-3 text-muted">Chưa có hoạt động nào</h6>
                <p class="text-muted">Sinh viên chưa nộp bài nào</p>
            </div>
        @endif
    </div>
</div>

<!-- Action Buttons -->
<div class="text-center">
    <a href="{{ route('lecturer.students') }}" class="btn btn-secondary btn-lg me-2">
        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
    </a>
    <a href="{{ route('lecturer.projects.show', $supervisedProject->id) }}" class="btn btn-success btn-lg">
        <i class="bi bi-folder-open me-2"></i>Xem chi tiết dự án
    </a>
</div>

<!-- Reminder Modal -->
<div class="modal fade" id="reminderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('lecturer.projects.send-reminder', $supervisedProject->id) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-bell me-2"></i>Gửi thông báo nhắc nhở
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tiêu đề</label>
                        <input type="text" name="title" class="form-control" 
                               placeholder="Nhập tiêu đề thông báo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nội dung</label>
                        <textarea name="message" class="form-control" rows="4" 
                                  placeholder="Nhập nội dung thông báo..." required></textarea>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>Thông báo sẽ được gửi đến: <strong>{{ $student->display_name ?? $student->username }}</strong></small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-send me-1"></i>Gửi thông báo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success toast or alert
        const toast = document.createElement('div');
        toast.className = 'toast show position-fixed top-0 end-0 m-3';
        toast.innerHTML = `
            <div class="toast-body bg-success text-white">
                <i class="bi bi-check me-2"></i>Đã sao chép: ${text}
            </div>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    });
}

function showReminderModal() {
    const modal = new bootstrap.Modal(document.getElementById('reminderModal'));
    modal.show();
}

// Auto-hide alerts
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            if (alert.classList.contains('alert-success')) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        });
    }, 5000);
});
</script>

@endsection
