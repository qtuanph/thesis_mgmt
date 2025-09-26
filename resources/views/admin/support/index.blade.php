{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\support\index.blade.php --}}
@extends('layouts.admin_dashboard')

@section('page-title', 'Quản lý Yêu cầu Hỗ trợ - Admin')
@section('nav-support', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-question-circle me-3"></i>YÊU CẦU HỖ TRỢ GỬI CHO ADMIN
    </h1>
    <p class="lead text-muted">Xử lý các yêu cầu hỗ trợ được gửi trực tiếp cho admin hoặc chưa được phân công</p>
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

<!-- Statistics Cards với Admin Red Theme -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-list-ul text-danger fs-1 mb-2"></i>
                <h4 class="fw-bold text-danger">{{ $stats['total'] ?? 0 }}</h4>
                <small class="text-muted">Tổng yêu cầu</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-clock text-warning fs-1 mb-2"></i>
                <h4 class="fw-bold text-warning">{{ $stats['pending'] ?? 0 }}</h4>
                <small class="text-muted">Chờ xử lý</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-exclamation-triangle text-danger fs-1 mb-2"></i>
                <h4 class="fw-bold text-danger">{{ $stats['urgent'] ?? 0 }}</h4>
                <small class="text-muted">Khẩn cấp</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-check-circle text-success fs-1 mb-2"></i>
                <h4 class="fw-bold text-success">{{ $stats['resolved'] ?? 0 }}</h4>
                <small class="text-muted">Đã giải quyết</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" action="{{ route('admin.support.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Đang xử lý</option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Đã giải quyết</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả danh mục</option>
                        <option value="technical" {{ request('category') == 'technical' ? 'selected' : '' }}>Kỹ thuật</option>
                        <option value="academic" {{ request('category') == 'academic' ? 'selected' : '' }}>Học thuật</option>
                        <option value="project" {{ request('category') == 'project' ? 'selected' : '' }}>Dự án</option>
                        <option value="administrative" {{ request('category') == 'administrative' ? 'selected' : '' }}>Hành chính</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Tìm kiếm yêu cầu..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.support.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Support Requests List với Admin Red Theme -->
@if($supportRequests->count() > 0)
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-white mb-0">
                <i class="bi bi-list me-2"></i>Danh sách yêu cầu ({{ $supportRequests->total() }})
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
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
                                    <!-- CHỈ CÓ NÚT XEM - BỎ CÁC NÚT KHÁC -->
                                    <a href="{{ route('admin.support.show', $request->id) }}" 
                                       class="btn btn-sm btn-outline-danger">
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
        <i class="bi bi-question-circle text-muted" style="font-size: 4rem;"></i>
        <h5 class="mt-3 text-muted">Không có yêu cầu hỗ trợ nào</h5>
        <p class="text-muted">
            @if(request()->hasAny(['status', 'category', 'search']))
                Không tìm thấy yêu cầu phù hợp với bộ lọc.
            @else
                Chưa có yêu cầu hỗ trợ nào gửi cho admin.<br>
                <small class="text-muted">Các yêu cầu sẽ xuất hiện khi sinh viên gửi trực tiếp cho admin.</small>
            @endif
        </p>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-danger mt-3">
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