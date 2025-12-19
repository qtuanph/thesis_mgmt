@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết Đồ án - Admin')
@section('nav-projects', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h1 class="mb-1"><i class="bi bi-folder-open me-2 text-danger"></i>{{ $project->title }}</h1>
                <div class="breadcrumb-text">Mã đồ án: <code>{{ $project->code }}</code></div>
            </div>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary-clean">Quay lại danh sách</a>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3 mb-0" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="row g-4">
        <!-- Project Details -->
        <div class="col-lg-8">
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin đồ án</div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <strong>Sinh viên:</strong>
                            {{ $project->student?->display_name ?? $project->student?->username ?? 'N/A' }}
                            <br><small class="text-muted">MSSV: {{ $project->student?->username ?? 'N/A' }}</small>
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
                        <p class="text-muted mt-2 text-prewrap">{{ $project->description }}</p>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <strong>GVHD chính:</strong>
                            {{ $project->supervisor1?->display_name ?? $project->supervisor1?->username ?? 'Chưa phân công' }}
                        </div>
                        <div class="col-md-6">
                            <strong>GVHD phụ:</strong>
                            {{ $project->supervisor2?->display_name ?? $project->supervisor2?->username ?? 'Không có' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submissions -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-file-earmark-arrow-up me-2"></i>Bài nộp
                        ({{ $project->submissions->count() }})</div>
                </div>
                <div class="card-body p-0">
                    @if($project->submissions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-clean mb-0">
                                <thead>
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
                                                <br><small
                                                    class="text-muted text-prewrap">{{ $submission->milestone->description }}</small>
                                            </td>
                                            <td>
                                                {{ $submission->submitted_at->format('d/m/Y H:i') }}
                                                <br><small
                                                    class="text-muted">{{ $submission->submitted_at->diffForHumans() }}</small>
                                            </td>
                                            <td>
                                                @if($submission->file_path)
                                                    @php
                                                        $ext = strtolower(pathinfo($submission->file_path, PATHINFO_EXTENSION));
                                                        $iconClass = 'bi-file-earmark-fill text-secondary';
                                                        if (in_array($ext, ['doc', 'docx'])) {
                                                            $iconClass = 'bi-file-earmark-word-fill text-primary';
                                                        } elseif ($ext === 'pdf') {
                                                            $iconClass = 'bi-file-earmark-pdf-fill text-danger';
                                                        }
                                                    @endphp
                                                    <i class="bi {{ $iconClass }} me-1 fs-5"></i>
                                                    <a href="{{ route('admin.submissions.download', $submission->id) }}"
                                                        class="text-decoration-none text-dark">
                                                        {{ $submission->original_file_name ?? basename($submission->file_path) }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">Chưa có file</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($submission->file_path)
                                                    <a href="{{ route('admin.submissions.download', $submission->id) }}"
                                                        class="btn btn-secondary-clean btn-sm" title="Tải xuống">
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
                            <i class="bi bi-file-x text-muted icon-3rem"></i>
                            <p class="text-muted mt-2">Chưa có bài nộp nào</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Stats & Actions -->
        <div class="col-lg-4">
            <!-- Grade Card -->
            <div class="card-clean mb-4" id="gradeSection">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-award me-2"></i>Điểm số</div>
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
                                <input type="number" id="final_grade" name="final_grade" class="form-control" min="0" max="10"
                                    step="0.01" placeholder="0.00" value="{{ $project->final_grade }}">
                                <button type="submit" class="btn btn-primary-clean">Cập nhật</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-bar-chart me-2"></i>Thống kê</div>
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
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-gear me-2"></i>Thao tác</div>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary-clean">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                        </a>

                        @if(!$project->canBeGraded())
                            <form method="POST" action="{{ route('admin.projects.send-warning', $project->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-secondary-clean w-100">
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
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-cloud-upload me-2"></i>Chuyển sang Thư viện Công khai</div>
        </div>
        <div class="card-body">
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
                        <i
                            class="bi bi-{{ $existsInPublic ? 'x-circle text-danger' : 'check-circle text-success' }} me-2"></i>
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
                    Đồ án này đã có trong thư viện công khai.
                    <a href="{{ route('guest.project.detail', $publicProject->id) }}" class="alert-link" target="_blank">
                        Xem tại đây
                    </a>
                </div>
            @elseif($canMoveToPublic)
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i>
                    <strong>Đủ điều kiện!</strong> Đồ án này đã đáp ứng tất cả yêu cầu để chuyển sang thư viện công khai.
                </div>

                <form method="POST" action="{{ route('admin.projects.move-to-public', $project->id) }}"
                    onsubmit="return confirmMoveToPublic(event)">
                    @csrf
                    <button type="submit" class="btn btn-primary-clean btn-lg" id="moveToPublicBtn">
                        <i class="bi bi-cloud-upload me-2"></i>Chuyển sang Thư viện Công khai
                    </button>
                </form>
            @else
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Chưa đủ điều kiện!</strong> Vui lòng kiểm tra các điều kiện bên trên.

                    @if(!$hasGrade)
                        <div class="mt-2">
                            <a href="#gradeSection" class="alert-link">→ Chấm điểm cho đồ án</a>
                        </div>
                    @endif

                    @if(!$isPublic)
                        <div class="mt-2">
                            <small>→ Sinh viên cần bật cờ "Đồng ý công khai" trong đồ án của mình</small>
                        </div>
                    @endif

                    @if(!$hasFiles)
                        <div class="mt-2">
                            <small>→ Sinh viên cần nộp ít nhất 1 file tài liệu</small>
                        </div>
                    @endif
                </div>

                <button type="button" class="btn btn-secondary-clean btn-lg" disabled>
                    <i class="bi bi-cloud-upload me-2"></i>Chuyển sang Thư viện Công khai
                </button>
            @endif
        </div>
    </div>

@endsection

@section('dashboard-scripts')
    <script>
        // ====== Use namespace to avoid conflicts with layout functions ======
        window.ProjectPageFunctions = {
            // ====== Prepare server variables safely for JS ======
            PROJECT_TITLE: @json($project->title),
            PROJECT_USERNAME: @json($project->student->username),
            // supervisors_display có thể chứa HTML — lưu dưới dạng string an toàn
            PROJECT_SUPERVISORS: @json($project->supervisors_display),
            PROJECT_FINAL_GRADE: @json($project->final_grade),

            // ==================== MOVE TO PUBLIC FUNCTION ====================
            confirmMoveToPublic: function (event) {
                // build message using safe, pre-encoded variables
                const msg = `⚠️ XÁC NHẬN CHUYỂN ĐỒ ÁN SANG CÔNG KHAI

            Thông tin sẽ được lưu:
            • Tên đề tài: ${this.PROJECT_TITLE}
            • Sinh viên: ${this.PROJECT_USERNAME}
            • Điểm: ${this.PROJECT_FINAL_GRADE}/10
            • GVHD: ${this.PROJECT_SUPERVISORS}

            Hành động này sẽ:
            - Chuyển status đồ án thành 'archived'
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
            },

            // ==================== GRADE UPDATE FUNCTION ====================
            // NOTE: ensure the grade input has id="final_grade" and the form button calls onsubmit="return updateGrade(event)"
            updateGrade: function (event) {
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

                if (!confirm(`Xác nhận cập nhật điểm ${grade}/10 cho đồ án này?`)) {
                    return false;
                }

                const btn = event.submitter || event.target.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang lưu...';
                }

                return true;
            },

            // ==================== SUPERVISOR UPDATE FUNCTION ====================
            // Ensure your supervisor select inputs have ids: supervisor_id1, supervisor_id2
            updateSupervisor: function (event) {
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
            },

            // ==================== PAGE LOAD INITIALIZATION ====================
            // Use a different event or setTimeout to avoid conflict with layout's DOMContentLoaded
            initialize: function () {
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
            }
        };

        // Initialize when DOM is loaded
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                ProjectPageFunctions.initialize();
            });
        } else {
            ProjectPageFunctions.initialize();
        }

        // Create global functions for backward compatibility
        function confirmMoveToPublic(event) {
            return ProjectPageFunctions.confirmMoveToPublic(event);
        }

        function updateGrade(event) {
            return ProjectPageFunctions.updateGrade(event);
        }

        function updateSupervisor(event) {
            return ProjectPageFunctions.updateSupervisor(event);
        }
    </script>
@endsection