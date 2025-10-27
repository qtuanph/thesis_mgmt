@extends('layouts.admin_dashboard')

@section('page-title', 'Chi tiết Dự án - Admin')
@section('nav-projects', 'active')

@section('dashboard-content')

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-folder-open me-3"></i>{{ $project->title }}
    </h1>
    <p class="lead text-muted">Mã dự án: <code>{{ $project->code }}</code></p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Project Details -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-info-circle me-2"></i>Thông tin dự án
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <strong>Sinh viên:</strong> {{ $project->student->display_name ?? $project->student->username }}
                        <br><small class="text-muted">MSSV: {{ $project->student->username }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Trạng thái:</strong> 
                        <span class="badge bg-{{ $project->status_color }}">{{ $project->status_display }}</span>
                        @if($project->status === 'archived')
                            <br><small class="text-muted mt-1">
                                <i class="bi bi-archive me-1"></i>Đã lưu trữ và chuyển sang thư viện công khai
                            </small>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <strong>Đợt đồ án:</strong> {{ $project->batch->name }}
                        <br><small class="text-muted">{{ $project->batch->semester->name }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Công khai:</strong> 
                        <span class="badge bg-{{ $project->is_public ? 'info' : 'secondary' }}">
                            {{ $project->is_public ? 'Public' : 'Private' }}
                        </span>
                    </div>
                </div>
                
                <div class="mt-3">
                    <strong>Mô tả:</strong>
                    <p class="text-muted mt-2">{{ $project->description }}</p>
                </div>
                
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <strong>GVHD chính:</strong> {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}
                    </div>
                    @if($project->supervisor2)
                        <div class="col-md-6">
                            <strong>GVHD phụ:</strong> {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Submissions -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-file-earmark-arrow-up me-2"></i>Bài nộp ({{ $project->submissions->count() }})
                </h5>
            </div>
            <div class="card-body p-0">
                @if($project->submissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Milestone</th>
                                    <th>Thời gian nộp</th>
                                    <th>File</th>
                                    <th class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($project->submissions as $submission)
                                    <tr>
                                        <td>
                                            <strong>{{ $submission->milestone->name }}</strong>
                                            <br><small class="text-muted">{{ $submission->milestone->description }}</small>
                                        </td>
                                        <td>
                                            {{ $submission->submitted_at->format('d/m/Y H:i') }}
                                            <br><small class="text-muted">{{ $submission->submitted_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if($submission->file_path)
                                                <i class="bi bi-file-earmark me-1"></i>
                                                {{ $submission->original_file_name ?? basename($submission->file_path) }}
                                            @else
                                                <span class="text-muted">Chưa có file</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($submission->file_path)
                                                <a href="{{ route('admin.submissions.download', $submission->id) }}" 
                                                   class="btn btn-sm btn-outline-primary" title="Tải xuống">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-file-x text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted mt-2">Chưa có bài nộp nào</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Stats & Actions -->
    <div class="col-lg-4">
        <!-- Grade Card -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-award me-2"></i>Điểm số
                </h6>
            </div>
            <div class="card-body text-center">
                @if($project->final_grade !== null)
                    <div class="display-4 fw-bold text-{{ $project->grade_color }} mb-2">
                        {{ $project->grade_letter }}
                    </div>
                    <div class="h4 mb-2">{{ number_format($project->final_grade, 2) }}/10</div>
                    <div class="small text-muted">{{ $project->grade_description }}</div>
                @else
                    <div class="display-4 text-muted mb-2">
                        <i class="bi bi-dash-circle"></i>
                    </div>
                    <div class="h6 text-muted">Chưa chấm điểm</div>
                @endif
                
                @if($project->canBeGraded())
                    <form method="POST" action="{{ route('admin.projects.update-grade', $project->id) }}" class="mt-3">
                        @csrf
                        @method('PUT')
                        <div class="input-group mb-2">
                            <input type="number" name="final_grade" class="form-control" 
                                   min="0" max="10" step="0.01" placeholder="0.00"
                                   value="{{ $project->final_grade }}">
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-bar-chart me-2"></i>Thống kê
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Bài nộp:</span>
                    <strong>{{ $projectStats['total_submissions'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tiến độ:</span>
                    <strong>{{ $projectStats['completion_rate'] }}%</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Điểm TB:</span>
                    <strong>{{ $projectStats['average_grade'] ? number_format($projectStats['average_grade'], 1) : 'N/A' }}</strong>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-gear me-2"></i>Thao tác
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                    </a>
                    
                    @if(!$project->canBeGraded())
                        <form method="POST" action="{{ route('admin.projects.send-warning', $project->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-exclamation-triangle me-1"></i>Gửi cảnh báo
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MOVE TO PUBLIC SECTION - ENHANCED ERROR DISPLAY -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-cloud-upload me-2"></i>Chuyển sang Thư viện Công khai
        </h5>
    </div>
    <div class="card-body p-4">
        @php
            $existsInPublic = \App\Models\PublicProject::where('project_id', $project->id)->exists();
            $hasGrade = $project->final_grade !== null;
            $isHighGrade = $hasGrade && $project->final_grade >= 7.0;
            $isPublic = $project->is_public;
            $hasFiles = $project->submissions()->whereNotNull('file_path')->exists();
            
            $canMoveToPublic = !$existsInPublic && $hasGrade && $isHighGrade && $isPublic && $hasFiles;
        @endphp

        <!-- VALIDATION CHECKLIST -->
        <div class="mb-4">
            <h6 class="fw-bold mb-3">Điều kiện để chuyển sang public:</h6>
            <ul class="list-unstyled">
                <li class="mb-2">
                    <i class="bi bi-{{ $existsInPublic ? 'x-circle text-danger' : 'check-circle text-success' }} me-2"></i>
                    <span class="{{ $existsInPublic ? 'text-danger' : '' }}">
                        {{ $existsInPublic ? 'Đã tồn tại trong thư viện công khai' : 'Chưa có trong thư viện công khai' }}
                    </span>
                </li>
                <li class="mb-2">
                    <i class="bi bi-{{ $hasGrade ? 'check-circle text-success' : 'x-circle text-danger' }} me-2"></i>
                    <span class="{{ !$hasGrade ? 'text-danger' : '' }}">
                        {{ $hasGrade ? "Đã chấm điểm: {$project->final_grade}/10" : 'Chưa được chấm điểm' }}
                    </span>
                </li>
                <li class="mb-2">
                    <i class="bi bi-{{ $isHighGrade ? 'check-circle text-success' : 'x-circle text-danger' }} me-2"></i>
                    <span class="{{ !$isHighGrade ? 'text-danger' : '' }}">
                        {{ $isHighGrade ? 'Điểm số >= 7.0 (đạt yêu cầu)' : 'Điểm số < 7.0 (chưa đủ điều kiện)' }}
                    </span>
                </li>
                <li class="mb-2">
                    <i class="bi bi-{{ $isPublic ? 'check-circle text-success' : 'x-circle text-danger' }} me-2"></i>
                    <span class="{{ !$isPublic ? 'text-danger' : '' }}">
                        {{ $isPublic ? 'Sinh viên đã đồng ý công khai' : 'Sinh viên chưa đồng ý công khai' }}
                    </span>
                </li>
                <li class="mb-2">
                    <i class="bi bi-{{ $hasFiles ? 'check-circle text-success' : 'x-circle text-danger' }} me-2"></i>
                    <span class="{{ !$hasFiles ? 'text-danger' : '' }}">
                        {{ $hasFiles ? 'Đã có file tài liệu (' . $project->submissions()->whereNotNull('file_path')->count() . ' file)' : 'Chưa có file tài liệu' }}
                    </span>
                </li>
            </ul>
        </div>

        @if($existsInPublic)
            @php
                $publicProject = \App\Models\PublicProject::where('project_id', $project->id)->first();
            @endphp
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Dự án này đã có trong thư viện công khai. 
                <a href="{{ route('guest.project.detail', $publicProject->id) }}" 
                   class="alert-link" target="_blank">
                    Xem tại đây
                </a>
            </div>
        @elseif($canMoveToPublic)
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                <strong>Đủ điều kiện!</strong> Dự án này đã đáp ứng tất cả yêu cầu để chuyển sang thư viện công khai.
            </div>
            
            <form method="POST" action="{{ route('admin.projects.move-to-public', $project->id) }}" 
                  onsubmit="return confirmMoveToPublic()">
                @csrf
                <button type="submit" class="btn btn-info btn-lg" id="moveToPublicBtn">
                    <i class="bi bi-cloud-upload me-2"></i>Chuyển sang Thư viện Công khai
                </button>
            </form>
        @else
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Chưa đủ điều kiện!</strong> Vui lòng kiểm tra các điều kiện bên trên.
                
                @if(!$hasGrade)
                    <div class="mt-2">
                        <a href="#gradeSection" class="alert-link">→ Chấm điểm cho dự án</a>
                    </div>
                @endif
                
                @if(!$isPublic)
                    <div class="mt-2">
                        <small>→ Sinh viên cần bật cờ "Đồng ý công khai" trong dự án của mình</small>
                    </div>
                @endif
                
                @if(!$hasFiles)
                    <div class="mt-2">
                        <small>→ Sinh viên cần nộp ít nhất 1 file tài liệu</small>
                    </div>
                @endif
            </div>
            
            <button type="button" class="btn btn-secondary btn-lg" disabled>
                <i class="bi bi-cloud-upload me-2"></i>Chuyển sang Thư viện Công khai
            </button>
        @endif
    </div>
</div>

@endsection

@section('dashboard-scripts')
<script>
    // ====== Prepare server variables safely for JS ======
    const PROJECT_TITLE = @json($project->title);
    const PROJECT_USERNAME = @json($project->student->username);
    // supervisors_display có thể chứa HTML — lưu dưới dạng string an toàn
    const PROJECT_SUPERVISORS = @json($project->supervisors_display);
    const PROJECT_FINAL_GRADE = @json($project->final_grade);

    // ==================== MOVE TO PUBLIC FUNCTION ====================
    function confirmMoveToPublic(event) {
        // build message using safe, pre-encoded variables
        const msg = `⚠️ XÁC NHẬN CHUYỂN ĐỒ ÁN SANG CÔNG KHAI

Thông tin sẽ được lưu:
• Tên đề tài: ${PROJECT_TITLE}
• Sinh viên: ${PROJECT_USERNAME}
• Điểm: ${PROJECT_FINAL_GRADE}/10
• GVHD: ${PROJECT_SUPERVISORS}

Hành động này sẽ:
- Chuyển status dự án thành 'archived'
- Tạo bản sao trong thư viện công khai
- Gửi thông báo cho sinh viên và GVHD

Bạn có chắc muốn tiếp tục?`;

        const confirmed = confirm(msg);

        if (confirmed) {
            const btn = document.getElementById('moveToPublicBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
            }
        }

        return confirmed;
    }

    // ==================== GRADE UPDATE FUNCTION ====================
    // NOTE: ensure the grade input has id="final_grade" and the form button calls onsubmit="return updateGrade(event)"
    function updateGrade(event) {
        event = event || window.event;
        const gradeInput = document.getElementById('final_grade');
        if (!gradeInput) {
            alert('❌ Input điểm không tìm thấy (id="final_grade").');
            return false;
        }

        const grade = parseFloat(gradeInput.value);

        if (isNaN(grade) || grade < 0 || grade > 10) {
            alert('❌ Điểm số phải từ 0 đến 10!');
            return false;
        }

        if (!confirm(`Xác nhận cập nhật điểm ${grade}/10 cho dự án này?`)) {
            return false;
        }

        const btn = event.submitter || event.target.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang lưu...';
        }

        return true;
    }

    // ==================== SUPERVISOR UPDATE FUNCTION ====================
    // Ensure your supervisor select inputs have ids: supervisor_id1, supervisor_id2
    function updateSupervisor(event) {
        event = event || window.event;
        const supervisor1 = document.getElementById('supervisor_id1')?.value;
        const supervisor2 = document.getElementById('supervisor_id2')?.value;

        if (!supervisor1) {
            alert('❌ GVHD chính là bắt buộc!');
            return false;
        }

        if (supervisor1 === supervisor2 && supervisor2) {
            alert('❌ GVHD chính và GVHD phụ phải khác nhau!');
            return false;
        }

        if (!confirm('Xác nhận cập nhật giảng viên hướng dẫn?')) {
            return false;
        }

        const btn = event.submitter || event.target.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang lưu...';
        }

        return true;
    }

    // ==================== PAGE LOAD INITIALIZATION ====================
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide success alerts after 5 seconds
        const successAlerts = document.querySelectorAll('.alert-success');
        successAlerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });

        // Initialize tooltips if any
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection
