@extends('layouts.student_dashboard')

@section('page-title', 'Đồ án của tôi')
@section('nav-project', 'active')

@section('dashboard-content')

<style>
    .project-status-badge {
        font-size: 14px;
        padding: 8px 16px;
        border-radius: 25px;
    }
    
    .grade-badge {
        font-size: 18px;
        font-weight: bold;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .editable-section {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    
    .editable-section:hover {
        background: #e9ecef;
    }
    
    .edit-mode {
        background: #fff3cd !important;
        border: 2px dashed #ffc107;
    }
    
    .timeline-item {
        padding: 15px;
        border-left: 3px solid #dee2e6;
        margin-bottom: 15px;
        position: relative;
    }
    
    .timeline-item.completed {
        border-left-color: #28a745;
        background: rgba(40, 167, 69, 0.05);
    }
    
    .timeline-item.current {
        border-left-color: #007bff;
        background: rgba(0, 123, 255, 0.05);
    }
    
    .timeline-item.overdue {
        border-left-color: #dc3545;
        background: rgba(220, 53, 69, 0.05);
    }
</style>

<!-- Page Title -->
<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-folder-open me-3"></i>ĐỒ ÁN CỦA TÔI
    </h1>
    <p class="lead text-muted">Quản lý và cập nhật thông tin đồ án tốt nghiệp</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Project Overview -->
<div class="row mb-4">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title text-white mb-0">
                        <i class="bi bi-info-circle me-2"></i>Thông tin tổng quan
                    </h5>
                    <div class="d-flex gap-2">
                        @if($project->status !== 'finished' && $project->status !== 'graded')
                            <button class="btn btn-outline-light btn-sm" onclick="toggleEdit()">
                                <i class="bi bi-pencil me-1"></i>Chỉnh sửa
                            </button>
                        @endif
                        <span class="project-status-badge badge bg-{{ $project->status === 'finished' ? 'secondary' : ($project->status === 'graded' ? 'success' : 'primary') }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <form id="projectForm" action="{{ route('student.project.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Project Basic Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mã dự án</label>
                            <div class="p-3 bg-light rounded-3">
                                <i class="bi bi-hash me-2 text-primary"></i>
                                <strong>{{ $project->code }}</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Đợt đồ án</label>
                            <div class="p-3 bg-light rounded-3">
                                <i class="bi bi-calendar me-2 text-primary"></i>
                                {{ $project->batch->name }}
                            </div>
                        </div>
                    </div>

                    <!-- Editable Project Title -->
                    <div class="editable-section" id="titleSection">
                        <label class="form-label fw-semibold">Tên đề tài <span class="text-danger">*</span></label>
                        <div class="view-mode">
                            <h5 class="text-primary mb-0">{{ $project->title }}</h5>
                        </div>
                        <div class="edit-mode" style="display: none;">
                            <input type="text" class="form-control form-control-lg" name="title" 
                                   value="{{ $project->title }}" required maxlength="500">
                            <small class="text-muted">Tối đa 500 ký tự</small>
                        </div>
                    </div>

                    <!-- Editable Project Description -->
                    <div class="editable-section" id="descriptionSection">
                        <label class="form-label fw-semibold">Mô tả đề tài <span class="text-danger">*</span></label>
                        <div class="view-mode">
                            <p class="text-muted mb-0">{{ $project->description }}</p>
                        </div>
                        <div class="edit-mode" style="display: none;">
                            <textarea class="form-control" name="description" rows="4" required>{{ $project->description }}</textarea>
                            <small class="text-muted">Mô tả chi tiết về đề tài và mục tiêu</small>
                        </div>
                    </div>

                    <!-- Privacy Settings -->
                    <div class="editable-section" id="privacySection">
                        <label class="form-label fw-semibold">Cài đặt quyền riêng tư</label>
                        <div class="view-mode">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-{{ $project->is_public ? 'unlock' : 'lock' }} me-2 text-{{ $project->is_public ? 'success' : 'warning' }}"></i>
                                <span>{{ $project->is_public ? 'Cho phép công khai sau khi hoàn thành' : 'Riêng tư' }}</span>
                            </div>
                        </div>
                        <div class="edit-mode" style="display: none;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_public" value="1" 
                                       {{ $project->is_public ? 'checked' : '' }} id="isPublic">
                                <label class="form-check-label" for="isPublic">
                                    Cho phép công khai đồ án (nếu đạt điểm B trở lên)
                                </label>
                            </div>
                            <small class="text-muted">Đồ án điểm B+ sẽ tự động được thêm vào thư viện công khai</small>
                        </div>
                    </div>

                    <!-- Edit Mode Actions -->
                    <div class="edit-actions" style="display: none;">
                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Lưu thay đổi
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="cancelEdit()">
                                <i class="bi bi-x-lg me-1"></i>Hủy
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Supervisor Information -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Giảng viên hướng dẫn chính</label>
                        <div class="p-3 bg-light rounded-3">
                            <i class="bi bi-person-check me-2 text-success"></i>
                            {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}
                            <br><small class="text-muted">{{ $project->supervisor1->email }}</small>
                        </div>
                    </div>
                    @if($project->supervisor2)
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Giảng viên hướng dẫn phụ</label>
                            <div class="p-3 bg-light rounded-3">
                                <i class="bi bi-person-plus me-2 text-info"></i>
                                {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                                <br><small class="text-muted">{{ $project->supervisor2->email }}</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3">
        <!-- Project Status & Grade -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-award me-2"></i>Trạng thái & Điểm số
                </h6>
            </div>
            <div class="card-body text-center">
                @if($project->final_grade)
                    <div class="grade-badge mx-auto mb-3 {{ $project->grade_class }}">
                        {{ $project->letter_grade }}
                    </div>
                    <h5 class="fw-bold">{{ $project->final_grade }}/10</h5>
                    <p class="text-muted small mb-0">
                        Chấm điểm: {{ $project->graded_at ? $project->graded_at->format('d/m/Y') : 'Chưa có' }}
                    </p>
                    
                    @if($project->is_in_public_library)
                        <div class="alert alert-success mt-3">
                            <i class="bi bi-star-fill me-1"></i>
                            <small>Đã được thêm vào thư viện công khai</small>
                        </div>
                    @endif
                @else
                    <div class="grade-badge mx-auto mb-3 bg-light text-muted">
                        <i class="bi bi-hourglass"></i>
                    </div>
                    <h6 class="text-muted">Chưa có điểm</h6>
                    <p class="text-muted small mb-0">Đang chờ hội đồng chấm điểm</p>
                @endif
            </div>
        </div>

        <!-- Project Timeline Progress -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-clock-history me-2"></i>Tiến độ thực hiện
                </h6>
            </div>
            <div class="card-body">
                @if($project->batch && $project->batch->milestones)
                    @foreach($project->batch->milestones as $milestone)
                        @php
                            $today = now();
                            $isCompleted = $today->gt($milestone->end_date);
                            $isCurrent = $today->between($milestone->start_date, $milestone->end_date);
                            $isOverdue = $today->gt($milestone->end_date) && !$isCompleted;
                            
                            $class = $isCompleted ? 'completed' : ($isCurrent ? 'current' : ($isOverdue ? 'overdue' : ''));
                        @endphp
                        
                        <div class="timeline-item {{ $class }}">
                            <h6 class="mb-1">{{ $milestone->name }}</h6>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($milestone->start_date)->format('d/m') }} - 
                                {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m') }}
                            </small>
                            <div class="mt-1">
                                @if($isCompleted)
                                    <span class="badge bg-success small">Hoàn thành</span>
                                @elseif($isCurrent)
                                    <span class="badge bg-primary small">Đang thực hiện</span>
                                @elseif($isOverdue)
                                    <span class="badge bg-danger small">Quá hạn</span>
                                @else
                                    <span class="badge bg-secondary small">Chưa tới</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

<!-- GRADE DISPLAY SECTION - THIẾT KẾ LẠI ĐẸP HƠN -->
@if($user->projects->final_grade)
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-award-fill me-2"></i>🎉 Kết quả đánh giá đồ án
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <!-- Grade Letter - SIÊU TO -->
                    <div class="col-md-3 text-center">
                        <div style="font-size: 6rem; font-weight: 900; color: var(--bs-{{ $user->projects->grade_color }}); line-height: 0.8; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">
                            {{ $user->projects->grade_letter }}
                        </div>
                        <div class="h3 mb-0 mt-2 fw-bold">{{ number_format($user->projects->final_grade, 2) }}/10</div>
                    </div>
                    
                    <!-- Thông tin chi tiết -->
                    <div class="col-md-6">
                        <h4 class="fw-bold mb-3 text-{{ $user->projects->grade_color }}">
                            Xếp loại: {{ $user->projects->grade_description }}
                        </h4>
                        
                        @if($user->projects->isPassingGrade())
                            <div class="alert alert-success mb-3">
                                <h6 class="alert-heading">
                                    <i class="bi bi-trophy-fill me-2"></i>Chúc mừng bạn!
                                </h6>
                                <p class="mb-0">
                                    Bạn đã hoàn thành đồ án tốt nghiệp với kết quả <strong>{{ $user->projects->grade_letter }}</strong>. 
                                    Đây là thành quả xứng đáng cho sự nỗ lực của bạn!
                                </p>
                            </div>
                        @else
                            <div class="alert alert-warning mb-3">
                                <h6 class="alert-heading">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Cần cải thiện
                                </h6>
                                <p class="mb-0">
                                    Điểm số chưa đạt yêu cầu tối thiểu (5.0/10). Hãy liên hệ GVHD để được hướng dẫn cải thiện.
                                </p>
                            </div>
                        @endif

                        <!-- GRADE SCALE INFO -->
                        <div class="mt-3 p-3 bg-light rounded">
                            <h6 class="small text-muted mb-2">
                                <i class="bi bi-info-circle me-1"></i>THANG ĐIỂM ĐÁNH GIÁ
                            </h6>
                            <div class="row g-1 small">
                                <div class="col-6">
                                    <span class="badge bg-success me-1">A</span> Xuất sắc (8.5-10)<br>
                                    <span class="badge bg-primary me-1">B</span> Giỏi (7.0-8.4)
                                </div>
                                <div class="col-6">
                                    <span class="badge bg-warning me-1">C</span> Khá (5.0-6.9)<br>
                                    <span class="badge bg-danger me-1">D</span> TB (0.1-4.9) • <span class="badge bg-dark me-1">F</span> Không đạt (0.0)
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions & Info -->
                    <div class="col-md-3 text-center">
                        <div class="mb-3">
                            @if($user->projects->isPassingGrade())
                                <div class="badge bg-success fs-6 px-3 py-2 mb-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>ĐẠT YÊU CẦU
                                </div>
                            @else
                                <div class="badge bg-danger fs-6 px-3 py-2 mb-2">
                                    <i class="bi bi-x-circle-fill me-1"></i>CHƯA ĐẠT
                                </div>
                            @endif
                        </div>

                        <div class="text-muted small">
                            <div class="fw-semibold">Ngày chấm điểm</div>
                            <div class="fw-bold">{{ $user->projects->graded_at->format('d/m/Y') }}</div>
                            <div class="mt-1">{{ $user->projects->graded_at->format('H:i') }}</div>
                        </div>
                        
                        @if($user->projects->graded_by)
                            @php
                                $grader = \App\Models\User::find($user->projects->graded_by);
                            @endphp
                            <div class="text-muted small mt-2">
                                <i class="bi bi-person-check me-1"></i>
                                {{ $grader->display_name ?? 'Hệ thống' }}
                            </div>
                        @endif

                        <!-- CERTIFICATE ACTION -->
                        {{-- 
                        @if($user->projects->isPassingGrade())
                            <div class="mt-3">
                                <button class="btn btn-outline-success btn-sm" disabled>
                                    <i class="bi bi-award me-1"></i>Chứng nhận
                                </button>
                                <div class="small text-muted mt-1">(Sẽ được cấp)</div>
                            </div>
                        @endif
                        --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@elseif($user->projects->status === 'completed')
    <!-- WAITING FOR GRADE -->
    <div class="col-12">
        <div class="alert alert-warning">
            <h6 class="alert-heading">
                <i class="bi bi-hourglass-split me-2"></i>Chờ chấm điểm
            </h6>
            <p class="mb-0">Bạn đã hoàn thành tất cả yêu cầu. Vui lòng chờ giảng viên chấm điểm và công bố kết quả.</p>
        </div>
    </div>
@endif

<!-- Submissions & Files -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-file-earmark-arrow-up me-2"></i>Bài nộp và Tài liệu
        </h5>
    </div>
    <div class="card-body">
        @if($project->submissions && $project->submissions->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Loại bài nộp</th>
                            <th>Ngày nộp</th>
                            <th>Feedback</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($project->submissions as $submission)
                            <tr>
                                <td>
                                    <strong>{{ $submission->milestone->name }}</strong>
                                    <br><small class="text-muted">{{ $submission->milestone->description }}</small>
                                </td>
                                <td>{{ $submission->submitted_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($submission->feedback)
                                        <span class="badge bg-info">Có feedback</span>
                                    @else
                                        <span class="badge bg-secondary">Chưa có</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('student.submissions.show', $submission) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>Xem
                                    </a>
                                    <a href="{{ route('student.submissions.download', $submission) }}" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download me-1"></i>Tải về
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-file-earmark text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">Chưa có bài nộp</h5>
                <p class="text-muted">Bạn chưa nộp bài nào cho đồ án này</p>
                <a href="{{ route('student.submissions.index') }}" class="btn btn-primary">
                    <i class="bi bi-upload me-1"></i>Nộp bài ngay
                </a>
            </div>
        @endif
    </div>
</div>

<script>
let isEditing = false;

function toggleEdit() {
    isEditing = !isEditing;
    
    if (isEditing) {
        enterEditMode();
    } else {
        exitEditMode();
    }
}

function enterEditMode() {
    // Hide view mode, show edit mode
    document.querySelectorAll('.view-mode').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.edit-mode').forEach(el => el.style.display = 'block');
    document.querySelector('.edit-actions').style.display = 'block';
    
    // Add edit styling
    document.querySelectorAll('.editable-section').forEach(el => el.classList.add('edit-mode'));
    
    // Update button
    const editBtn = document.querySelector('button[onclick="toggleEdit()"]');
    editBtn.innerHTML = '<i class="bi bi-x-lg me-1"></i>Hủy chỉnh sửa';
    editBtn.className = 'btn btn-outline-light btn-sm';
}

function exitEditMode() {
    // Show view mode, hide edit mode
    document.querySelectorAll('.view-mode').forEach(el => el.style.display = 'block');
    document.querySelectorAll('.edit-mode').forEach(el => el.style.display = 'none');
    document.querySelector('.edit-actions').style.display = 'none';
    
    // Remove edit styling
    document.querySelectorAll('.editable-section').forEach(el => el.classList.remove('edit-mode'));
    
    // Update button
    const editBtn = document.querySelector('button[onclick="toggleEdit()"]');
    editBtn.innerHTML = '<i class="bi bi-pencil me-1"></i>Chỉnh sửa';
    editBtn.className = 'btn btn-outline-light btn-sm';
}

function cancelEdit() {
    // Reset form to original values
    location.reload();
}

// Form submission handling
document.getElementById('projectForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Đang lưu...';
});

// Auto-save draft functionality (optional)
let autoSaveTimer;
document.querySelectorAll('input, textarea').forEach(input => {
    input.addEventListener('input', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(() => {
            // Could implement auto-save logic here
            console.log('Auto-saving draft...');
        }, 3000);
    });
});
</script>

@endsection
