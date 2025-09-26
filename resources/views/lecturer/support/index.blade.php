@extends('layouts.lecturer_dashboard')

@section('page-title', 'Hỗ trợ sinh viên - Giảng viên')
@section('nav-support', 'active')

@section('dashboard-content')

<style>
    .support-card {
        border-radius: 15px;
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .support-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .priority-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-badge {
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
</style>

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #28a745;">
        <i class="bi bi-question-circle-fill me-3"></i>HỖ TRỢ SINH VIÊN
    </h1>
    <p class="lead text-muted">Danh sách yêu cầu hỗ trợ được phân công cho bạn</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center support-card">
            <div class="card-body">
                <i class="bi bi-inbox-fill text-success fs-1"></i>
                <h4 class="mt-2">{{ $stats['total'] }}</h4>
                <small class="text-muted">Tổng yêu cầu</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center support-card">
            <div class="card-body">
                <i class="bi bi-clock-fill text-warning fs-1"></i>
                <h4 class="mt-2">{{ $stats['pending'] }}</h4>
                <small class="text-muted">Mới nhận</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center support-card">
            <div class="card-body">
                <i class="bi bi-gear-fill text-info fs-1"></i>
                <h4 class="mt-2">{{ $stats['in_progress'] }}</h4>
                <small class="text-muted">Đang xử lý</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center support-card">
            <div class="card-body">
                <i class="bi bi-check-circle-fill text-success fs-1"></i>
                <h4 class="mt-2">{{ $stats['resolved'] }}</h4>
                <small class="text-muted">Đã giải quyết</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Mới nhận</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Đã giải quyết</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tìm kiếm</label>
                <input type="text" name="search" class="form-control" 
                       value="{{ request('search') }}" 
                       placeholder="Tìm theo tiêu đề, sinh viên...">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-search"></i> Lọc
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Support Requests List -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
        <h5 class="text-white mb-0">
            <i class="bi bi-list-ul me-2"></i>Danh sách yêu cầu hỗ trợ
        </h5>
    </div>
    <div class="card-body">
        @if($supportRequests->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Sinh viên</th>
                            <th>Tiêu đề</th>
                            <th>Độ ưu tiên</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supportRequests as $support)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $support->student->display_name ?? $support->student->username }}</div>
                                    <small class="text-muted">{{ $support->student->username }}</small>
                                    @if($support->project)
                                        <br><small class="text-info">{{ $support->project->code }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $support->title }}</div>
                                    <small class="text-muted">{{ Str::limit($support->description, 50) }}</small>
                                </td>
                                <td>
                                    <span class="priority-badge bg-{{ $support->priority === 'urgent' ? 'danger' : ($support->priority === 'high' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($support->priority) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge bg-{{ $support->status === 'resolved' ? 'success' : ($support->status === 'assigned' ? 'warning' : 'info') }}">
                                        @switch($support->status)
                                            @case('assigned')
                                                Mới nhận
                                                @break
                                            @case('in_progress')
                                                Đang xử lý
                                                @break
                                            @case('resolved')
                                                Đã giải quyết
                                                @break
                                            @default
                                                {{ ucfirst($support->status) }}
                                        @endswitch
                                    </span>
                                </td>
                                <td>
                                    {{ $support->created_at->format('d/m/Y H:i') }}
                                    <br><small class="text-muted">{{ $support->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('lecturer.support.show', $support->id) }}" 
                                       class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-eye"></i> Xem & Trả lời
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{ $supportRequests->links() }}
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">Chưa có yêu cầu hỗ trợ nào được phân công</h5>
                <p class="text-muted">Khi admin phân công yêu cầu hỗ trợ cho bạn, chúng sẽ hiển thị ở đây</p>
            </div>
        @endif
    </div>
</div>

@endsection