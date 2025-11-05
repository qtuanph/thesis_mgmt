{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\support\index.blade.php --}}
@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Yêu cầu Hỗ trợ - Admin')
@section('nav-support', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Yêu cầu hỗ trợ</h1>
            <div class="breadcrumb-text">Quản trị / Hỗ trợ</div>
        </div>
    </div>
    <div class="mt-3 text-muted fs-0875">Xử lý các yêu cầu hỗ trợ gửi cho admin hoặc chưa được phân công</div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Info về scope -->
<div class="alert alert-info mb-4">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Phạm vi:</strong> Trang này hiển thị các yêu cầu hỗ trợ được:
    <ul class="mb-0 mt-2">
        <li><strong>Gửi trực tiếp cho Admin</strong> - Sinh viên chọn admin làm người nhận</li>
        <li><strong>Chưa được phân công</strong> - Admin có thể phân công cho giảng viên xử lý</li>
    </ul>
</div>

<!-- Statistics, neutral style -->
<div class="row g-2 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="fs-075 text-muted-600">Tổng yêu cầu</div>
            <div class="fw-semibold text-danger">{{ $stats['total'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="fs-075 text-muted-600">Chờ xử lý</div>
            <div class="fw-semibold text-warning">{{ $stats['pending'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="fs-075 text-muted-600">Khẩn cấp</div>
            <div class="fw-semibold text-danger">{{ $stats['urgent'] ?? 0 }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="fs-075 text-muted-600">Đã giải quyết</div>
            <div class="fw-semibold text-success">{{ $stats['resolved'] ?? 0 }}</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <div class="section-title">Lọc và tìm kiếm</div>
    </div>
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.support.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Đang xử lý</option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Đã giải quyết</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Danh mục</label>
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả danh mục</option>
                        <option value="technical" {{ request('category') == 'technical' ? 'selected' : '' }}>Kỹ thuật</option>
                        <option value="academic" {{ request('category') == 'academic' ? 'selected' : '' }}>Học thuật</option>
                        <option value="project" {{ request('category') == 'project' ? 'selected' : '' }}>Dự án</option>
                        <option value="administrative" {{ request('category') == 'administrative' ? 'selected' : '' }}>Hành chính</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tìm kiếm</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Tìm kiếm yêu cầu..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-secondary-clean" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <a href="{{ route('admin.support.index') }}" class="btn btn-secondary-clean w-100">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Support Requests List với Admin Red Theme -->
@if($supportRequests->count() > 0)
    <div class="card-clean">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <div class="section-title"><i class="bi bi-list me-2"></i>Danh sách yêu cầu</div>
            <div class="text-muted fs-0875">{{ $supportRequests->total() }} kết quả</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 table-clean">
                    <thead>
                        <tr>
                            <th width="25%">Yêu cầu</th>
                            <th width="15%">Sinh viên</th>
                            <th width="10%">Mức độ</th>
                            <th width="10%">Loại</th>
                            <th width="10%">Trạng thái</th>
                            <th width="15%">Thời gian</th>
                            <th width="15%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supportRequests as $request)
                            <tr class="{{ $request->is_urgent ? 'table-warning' : '' }}">
                                <td>
                                    <div class="fw-semibold">{{ Str::limit($request->title, 30) }}</div>
                                    <small class="text-muted">{{ Str::limit($request->description, 50) }}</small>
                                    @if($request->is_urgent)
                                        <br><small class="badge bg-danger">Khẩn cấp</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $request->student->display_name ?? $request->student->username }}</div>
                                    <small class="text-muted">{{ $request->student->username }}</small>
                                </td>
                                <td>
                                    @php
                                        $priorityBadges = [
                                            'high' => 'bg-danger',
                                            'medium' => 'bg-warning',
                                            'low' => 'bg-secondary'
                                        ];
                                        $badgeClass = $priorityBadges[$request->priority] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($request->priority) }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ ucfirst($request->category) }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusBadges = [
                                            'pending' => 'bg-warning',
                                            'in_progress' => 'bg-info',
                                            'resolved' => 'bg-success',
                                            'closed' => 'bg-dark'
                                        ];
                                        $statusClass = $statusBadges[$request->status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ ucfirst(str_replace('_', ' ', $request->status)) }}</span>
                                </td>
                                <td>
                                    <small>{{ $request->created_at->format('d/m/Y H:i') }}</small>
                                    <br><small class="text-muted">{{ $request->created_at->diffForHumans() }}</small>
                                    @if(isset($request->messages) && $request->messages->count() > 0)
                                        <br><small class="badge bg-info">{{ $request->messages->count() }} tin nhắn</small>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.support.show', $request->id) }}" class="btn btn-secondary-clean btn-sm">
                                        <i class="bi bi-eye"></i> Xem & Phân công
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $supportRequests->links() }}
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-question-circle text-muted icon-4rem"></i>
        <h5 class="mt-3 text-muted">Không có yêu cầu hỗ trợ nào</h5>
        <p class="text-muted">
            @if(request()->hasAny(['status', 'category', 'search']))
                Không tìm thấy yêu cầu phù hợp với bộ lọc.
            @else
                Chưa có yêu cầu hỗ trợ nào gửi cho admin.<br>
                <small class="text-muted">Các yêu cầu sẽ xuất hiện khi sinh viên gửi trực tiếp cho admin.</small>
            @endif
        </p>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary-clean mt-3">
            <i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard
        </a>
    </div>
@endif

<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
function quickAssign(requestId) {
    const assignTo = prompt('Nhập ID giảng viên để phân công:');
    if (!assignTo) return;

    fetch(`/admin/support/${requestId}/assign`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': getCSRFToken(),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            assigned_to: assignTo,
            assignment_reason: 'Quick assignment by admin'
        })
    })
    .then(response => {
        if (response.ok) {
            location.reload();
        } else {
            alert('Có lỗi xảy ra khi phân công');
        }
    })
    .catch(error => console.error('Error:', error));
}

function quickResolve(requestId) {
    const summary = prompt('Nhập tóm tắt cách giải quyết:');
    if (!summary) return;

    fetch(`/admin/support/${requestId}/resolve`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': getCSRFToken(),
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            resolution_summary: summary
        })
    })
    .then(response => {
        if (response.ok) {
            location.reload();
        } else {
            alert('Có lỗi xảy ra khi giải quyết');
        }
    })
    .catch(error => console.error('Error:', error));
}

function getCSRFToken() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}
</script>

@endsection