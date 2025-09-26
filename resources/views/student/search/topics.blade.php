@extends('layouts.student_dashboard')

@section('page-title', 'Tìm kiếm đề tài - Sinh viên')
@section('nav-topics', 'active')

@section('dashboard-content')

<div class="text-center mb-4">
    <!-- FIX: TITLE RENDERING -->
    <h1 class="display-6 fw-bold" style="color: #003087; font-family: inherit;">
        <i class="bi bi-search me-3"></i>Tìm kiếm đề tài
    </h1>
    <p class="lead text-muted">Khám phá các đề tài đồ án tốt nghiệp đã hoàn thành xuất sắc</p>
</div>

<!-- Search and Filter -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
        <h5 class="card-title mb-0">
            <i class="bi bi-funnel me-2"></i>Tìm kiếm và Bộ lọc
        </h5>
    </div>
    <div class="card-body p-4">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" 
                       placeholder="Tên đề tài, sinh viên, GVHD..." 
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Năm thực hiện</label>
                <select name="year" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Lớp - Ngành</label>
                <select name="department" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                            {{ $dept }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Điểm tối thiểu</label>
                <select name="min_grade" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="9.0" {{ request('min_grade') == '9.0' ? 'selected' : '' }}>≥ 9.0</option>
                    <option value="8.5" {{ request('min_grade') == '8.5' ? 'selected' : '' }}>≥ 8.5</option>
                    <option value="8.0" {{ request('min_grade') == '8.0' ? 'selected' : '' }}>≥ 8.0</option>
                    <option value="7.0" {{ request('min_grade') == '7.0' ? 'selected' : '' }}>≥ 7.0</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>Tìm kiếm
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Results -->
@if($publicProjects->count() > 0)
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
            <h5 class="card-title mb-0">
                <i class="bi bi-list me-2"></i>Kết quả tìm kiếm ({{ $publicProjects->total() }} đề tài)
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="row g-3 p-4">
                @foreach($publicProjects as $project)
                    <div class="col-lg-6">
                        <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px;">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h6 class="card-title fw-bold text-primary mb-0">
                                        {{ Str::limit($project->title, 50) }}
                                    </h6>
                                    <span class="badge bg-{{ $project->grade_color }}">
                                        {{ number_format($project->final_grade, 1) }}/10
                                    </span>
                                </div>
                                
                                <p class="text-muted small mb-3">
                                    {{ Str::limit($project->description, 100) }}
                                </p>
                                
                                <div class="row g-2 mb-3">
                                    <div class="col-sm-6">
                                        <small class="text-muted">Sinh viên:</small>
                                        <div class="fw-semibold">{{ $project->student_name }}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <small class="text-muted">GVHD:</small>
                                        <div class="fw-semibold small">{{ Str::limit($project->supervisor1_name, 25) }}</div>
                                        @if($project->supervisor2_name)
                                            <div class="fw-semibold small">{{ Str::limit($project->supervisor2_name, 25) }}</div>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="row g-2 mb-3">
                                    <div class="col-sm-6">
                                        <small class="text-muted">Năm thực hiện:</small>
                                        <div class="fw-semibold">{{ $project->year }}</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <small class="text-muted">Lớp - Ngành:</small>
                                        <div class="fw-semibold small">{{ $project->department }}</div>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted small">
                                        <i class="bi bi-eye me-1"></i>{{ $project->views_count }} lượt xem
                                        <i class="bi bi-download ms-2 me-1"></i>{{ $project->downloads_count }} lượt tải
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary" 
                                            onclick="showProjectDetail({{ $project->id }})" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#projectModal">
                                        <i class="bi bi-eye me-1"></i>Chi tiết
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="p-3 border-top">
                {{ $publicProjects->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body text-center py-5">
            <i class="bi bi-search text-muted" style="font-size: 4rem;"></i>
            <h5 class="mt-3 text-muted">Không tìm thấy đề tài nào</h5>
            <p class="text-muted">
                @if(request()->hasAny(['search', 'year', 'department', 'min_grade']))
                    Không có đề tài nào phù hợp với tiêu chí tìm kiếm. Hãy thử với bộ lọc khác.
                @else
                    Hiện tại chưa có đề tài công khai nào trong hệ thống. Các đề tài xuất sắc sẽ được công khai sau khi hoàn thành.
                @endif
            </p>
            @if(request()->hasAny(['search', 'year', 'department', 'min_grade']))
                <a href="{{ route('student.search.topics') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-clockwise me-1"></i>Xem tất cả đề tài
                </a>
            @endif
        </div>
    </div>
@endif

<!-- Project Detail Modal -->
<div class="modal fade" id="projectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chi tiết đề tài</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Đang tải...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
function showProjectDetail(projectId) {
    const modalContent = document.getElementById('modalContent');
    
    // Show loading
    modalContent.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Đang tải...</span>
            </div>
            <p class="mt-2 text-muted">Đang tải thông tin đề tài...</p>
        </div>
    `;
    
    // Fetch project details
    fetch(`/student/search-topics/${projectId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const project = data.project;
            modalContent.innerHTML = `
                <div class="mb-4">
                    <h6 class="fw-bold text-primary">${project.title}</h6>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-success">${project.grade}/10 (Grade ${project.grade >= 9 ? 'A+' : project.grade >= 8.5 ? 'A' : project.grade >= 8 ? 'B+' : 'B'})</span>
                        <span class="text-muted small">Năm ${project.year} - ${project.department}</span>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-semibold">Mô tả đề tài:</h6>
                    <p class="text-muted">${project.description}</p>
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-semibold">Thông tin sinh viên:</h6>
                        <p class="mb-0"><strong>${project.student_name}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-semibold">Giảng viên hướng dẫn:</h6>
                        <p class="mb-0">${project.supervisor1_name}</p>
                        ${project.supervisor2_name ? `<p class="mb-0">${project.supervisor2_name}</p>` : ''}
                    </div>
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <small class="text-muted">Lượt xem:</small>
                        <div class="fw-bold text-info">${project.views_count}</div>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Lượt tải:</small>
                        <div class="fw-bold text-success">${project.downloads_count}</div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Ghi chú:</strong> Đây là đề tài đã hoàn thành xuất sắc và được công khai để tham khảo. 
                    Bạn có thể tham khảo ý tưởng nhưng không được sao chép hoàn toàn.
                </div>
            `;
        } else {
            modalContent.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Lỗi tải thông tin: ${data.message || 'Không thể tải được thông tin đề tài'}
                </div>
            `;
        }
    })
    .catch(error => {
        modalContent.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Lỗi kết nối: Không thể tải thông tin đề tài. Vui lòng thử lại sau.
            </div>
        `;
    });
}
</script>

@endsection
