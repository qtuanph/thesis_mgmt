{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\lecturer\dashboard.blade.php --}}
@extends('layouts.lecturer_dashboard')

@section('page-title', 'Dashboard - Giảng viên')
@section('nav-dashboard', 'active')

@section('dashboard-content')

<style>
    .lecturer-stats-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: none;
    }

    .lecturer-stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .lecturer-stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .lecturer-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        border: none;
    }

    .lecturer-card-header {
        background: linear-gradient(135deg, #28a745 0%, #218838 100%);
        border-radius: 15px 15px 0 0;
        padding: 20px;
    }
</style>

<!-- Page Title -->
<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #28a745;">
        <i class="bi bi-mortarboard me-3"></i>DASHBOARD GIẢNG VIÊN
    </h1>
    <p class="lead text-muted">Quản lý và giám sát đồ án sinh viên được phân công</p>
</div>

<!-- Statistics Overview -->
<div class="row g-4 mb-5">
    <div class="col-lg-3 col-md-6">
        <div class="lecturer-stats-card text-center">
            <div class="lecturer-stats-icon bg-primary bg-opacity-10 mx-auto">
                <i class="bi bi-diagram-3 text-primary fs-4"></i>
            </div>
            <h3 class="fw-bold text-primary mb-1">{{ $stats['supervised_projects'] }}</h3>
            <p class="text-muted mb-0">Dự án giám sát</p>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="lecturer-stats-card text-center">
            <div class="lecturer-stats-icon bg-success bg-opacity-10 mx-auto">
                <i class="bi bi-check-circle text-success fs-4"></i>
            </div>
            <h3 class="fw-bold text-success mb-1">{{ $stats['completed_projects'] }}</h3>
            <p class="text-muted mb-0">Dự án hoàn thành</p>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="lecturer-stats-card text-center">
            <div class="lecturer-stats-icon bg-warning bg-opacity-10 mx-auto">
                <i class="bi bi-clock text-warning fs-4"></i>
            </div>
            <h3 class="fw-bold text-warning mb-1">{{ $stats['pending_submissions'] }}</h3>
            <p class="text-muted mb-0">Bài nộp chờ xử lý</p>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="lecturer-stats-card text-center">
            <div class="lecturer-stats-icon bg-info bg-opacity-10 mx-auto">
                <i class="bi bi-bell text-info fs-4"></i>
            </div>
            <h3 class="fw-bold text-info mb-1">{{ $stats['unread_notifications'] }}</h3>
            <p class="text-muted mb-0">Thông báo mới</p>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row g-4">
    <div class="col-lg-8">
        <!-- Supervised Projects Card - FIX NULL ERROR -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
                <h5 class="text-white mb-0">
                    <i class="bi bi-people me-2"></i>Sinh viên được giám sát
                </h5>
            </div>
            <div class="card-body">
                @if(isset($allSupervisedProjects) && $allSupervisedProjects->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Sinh viên</th>
                                    <th>Đề tài</th>
                                    <th>Loại GVHD</th>
                                    <th>Học kỳ</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($allSupervisedProjects as $project)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $project->student->display_name ?? $project->student->username }}</div>
                                            <small class="text-muted">{{ $project->student->username }}</small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-primary">{{ Str::limit($project->title, 40) }}</div>
                                            <small class="text-muted">{{ $project->code }}</small>
                                        </td>
                                        <td>
                                            @if($project->supervisor_id1 == $user->id)
                                                <span class="badge bg-primary">GVHD Chính</span>
                                            @endif
                                            @if($project->supervisor_id2 == $user->id)
                                                <span class="badge bg-success">GVHD Phụ</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ $project->batch->semester->name ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $project->status === 'in_progress' ? 'primary' : 'secondary' }}">
                                                {{ ucfirst($project->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-outline-primary btn-sm" title="Xem chi tiết">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-success btn-sm" title="Theo dõi tiến độ">
                                                    <i class="bi bi-graph-up"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                        <h6 class="mt-3 text-muted">Chưa có sinh viên được phân công</h6>
                        <p class="text-muted small">Bạn chưa được phân công giám sát sinh viên nào</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="lecturer-card mb-4">
            <div class="lecturer-card-header">
                <h6 class="text-white mb-0">
                    <i class="bi bi-lightning me-2"></i>Thao tác nhanh
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('lecturer.students') }}" class="btn btn-success">
                        <i class="bi bi-people me-2"></i>Quản lý sinh viên
                    </a>
                    <a href="{{ route('lecturer.notifications.index') }}" class="btn btn-info">
                        <i class="bi bi-bell me-2"></i>Thông báo ({{ $stats['unread_notifications'] }})
                    </a>
                    <a href="{{ route('lecturer.profile') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-person me-2"></i>Chỉnh sửa profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Notifications -->
        <div class="lecturer-card">
            <div class="lecturer-card-header">
                <h6 class="text-white mb-0">
                    <i class="bi bi-bell me-2"></i>Thông báo gần đây
                </h6>
            </div>
            <div class="card-body">
                @if($user->notifications->count() > 0)
                    @foreach($user->notifications->take(3) as $notification)
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" 
                                 style="width: 30px; height: 30px;">
                                <i class="bi bi-info text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <p class="mb-1 small">{{ $notification->message }}</p>
                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach
                    <div class="text-center">
                        <a href="{{ route('lecturer.notifications.index') }}" class="btn btn-sm btn-outline-primary">
                            Xem tất cả
                        </a>
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="bi bi-bell-slash text-muted"></i>
                        <p class="text-muted small mb-0 mt-2">Không có thông báo mới</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Card - FIX STATS -->
<div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
            <h6 class="card-title text-white mb-0">
                <i class="bi bi-bar-chart me-2"></i>Thống kê tổng quan
            </h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-6">
                    <div class="text-center">
                        <div class="h4 fw-bold text-primary mb-1">{{ $stats['supervised_projects'] }}</div>
                        <small class="text-muted">Tổng dự án</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-center">
                        <div class="h4 fw-bold text-success mb-1">{{ $stats['in_progress_projects'] }}</div>
                        <small class="text-muted">Đang thực hiện</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-center">
                        <div class="h4 fw-bold text-warning mb-1">{{ $stats['pending_submissions'] }}</div>
                        <small class="text-muted">Chờ nộp bài</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-center">
                        <div class="h4 fw-bold text-info mb-1">{{ $stats['unread_notifications'] }}</div>
                        <small class="text-muted">Thông báo mới</small>
                    </div>
                </div>
            </div>
            
            @if($stats['supervised_projects'] > 0)
                <div class="mt-3">
                    <a href="{{ route('lecturer.students') }}" class="btn btn-outline-success btn-sm w-100">
                        <i class="bi bi-people me-1"></i>Xem tất cả sinh viên
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Supervised Students Section -->
@if($allSupervisedProjects->count() > 0)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-white mb-0">
                <i class="bi bi-people me-2"></i>Sinh viên được giám sát ({{ $allSupervisedProjects->count() }})
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="25%">Sinh viên</th>
                            <th width="30%">Đề tài</th>
                            <th width="15%">Trạng thái</th>
                            <th width="10%">Vai trò</th>
                            <th width="20%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allSupervisedProjects->take(5) as $project)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="bi bi-person text-success"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $project->student->display_name ?? $project->student->username }}</div>
                                            <small class="text-muted">MSSV: {{ $project->student->username }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-primary">{{ Str::limit($project->title, 40) }}</div>
                                    <small class="text-muted">{{ $project->code }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $project->status_color }}">
                                        {{ $project->status_display }}
                                    </span>
                                </td>
                                <td>
                                    @if($project->supervisor_id1 === $user->id)
                                        <span class="badge bg-primary">GVHD 1</span>
                                    @else
                                        <span class="badge bg-secondary">GVHD 2</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('lecturer.projects.show', $project->id) }}" 
                                           class="btn btn-outline-primary" title="Xem chi tiết đồ án">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('lecturer.students.contact', $project->student->id) }}" 
                                           class="btn btn-outline-success" title="Thông tin liên hệ">
                                            <i class="bi bi-telephone"></i>
                                        </a>
                                        <button class="btn btn-outline-warning" 
                                                onclick="sendQuickMessage({{ $project->student->id }}, '{{ $project->student->display_name ?? $project->student->username }}')"
                                                title="Gửi thông báo nhanh">
                                            <i class="bi bi-chat-text"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($allSupervisedProjects->count() > 5)
                <div class="card-footer text-center">
                    <a href="{{ route('lecturer.students') }}" class="btn btn-outline-success">
                        <i class="bi bi-eye me-1"></i>Xem tất cả {{ $allSupervisedProjects->count() }} sinh viên
                    </a>
                </div>
            @endif
        </div>
    </div>
@else
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Bạn chưa có sinh viên nào được phân công giám sát.
    </div>
@endif

<!-- Quick Message Modal -->
<div class="modal fade" id="quickMessageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="quickMessageForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-chat-text me-2"></i>Gửi thông báo nhanh
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gửi đến sinh viên</label>
                        <input type="text" class="form-control" id="studentName" readonly>
                    </div>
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send me-1"></i>Gửi thông báo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function sendQuickMessage(studentId, studentName) {
    const modal = new bootstrap.Modal(document.getElementById('quickMessageModal'));
    const form = document.getElementById('quickMessageForm');
    const studentNameInput = document.getElementById('studentName');
    
    // Set form action and student name
    form.action = `/lecturer/students/${studentId}/send-message`;
    studentNameInput.value = studentName;
    
    modal.show();
}

// Handle form submission
document.getElementById('quickMessageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('quickMessageModal')).hide();
            
            // Show success message
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible fade show';
            alert.innerHTML = `
                <i class="bi bi-check-circle me-2"></i>${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.querySelector('.lecturer-dashboard-container').insertBefore(alert, document.querySelector('.lecturer-dashboard-container').firstChild);
            
            // Reset form
            this.reset();
        } else {
            alert('Lỗi gửi thông báo: ' + (data.message || 'Có lỗi xảy ra'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi gửi thông báo');
    });
});
</script>

@endsection

@section('show-fab', 'true')
@section('fab-title', 'Thông báo mới ({{ $stats["unread_notifications"] }})')
@section('fab-icon', 'bi bi-bell')

@section('dashboard-scripts')
// Lecturer dashboard specific scripts
document.addEventListener('DOMContentLoaded', function() {
    // FAB click handler
    document.querySelector('.lecturer-fab')?.addEventListener('click', function() {
        const notificationCount = {{ $stats['unread_notifications'] }};
        if (notificationCount > 0) {
            window.location.href = '{{ route("lecturer.notifications.index") }}';
        } else {
            alert('Bạn không có thông báo mới!');
        }
    });
    
    // Stats cards animation
    const statsCards = document.querySelectorAll('.lecturer-stats-card');
    statsCards.forEach((card, index) => {
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
@endsection