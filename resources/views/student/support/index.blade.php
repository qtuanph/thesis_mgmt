@extends('layouts.student_layout')

@section('page-title', 'Yêu cầu hỗ trợ - Sinh viên')
@section('nav-support', 'active')

@section('dashboard-content')

    <div class="page-header">
        <h1>
            <i class="bi bi-question-circle-fill me-2 text-brand"></i>Yêu cầu hỗ trợ
        </h1>
        <div class="breadcrumb-text">Gửi yêu cầu hỗ trợ và theo dõi trạng thái xử lý</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card text-center h-100">
                <div class="card-body p-3">
                    <i class="bi bi-inbox-fill text-primary icon-2rem"></i>
                    <h5 class="mt-2 fw-semibold">{{ $stats['total'] }}</h5>
                    <small class="text-muted">Tổng yêu cầu</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center h-100">
                <div class="card-body p-3">
                    <i class="bi bi-clock-fill text-warning icon-2rem"></i>
                    <h5 class="mt-2 fw-semibold">{{ $stats['pending'] }}</h5>
                    <small class="text-muted">Đang chờ</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card text-center h-100">
                <div class="card-body p-3">
                    <i class="bi bi-check-circle-fill text-success icon-2rem"></i>
                    <h5 class="mt-2 fw-semibold">{{ $stats['resolved'] }}</h5>
                    <small class="text-muted">Đã giải quyết</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="section-title">Danh sách yêu cầu của bạn</div>
        <a href="{{ route('student.support.create') }}" class="btn btn-primary-clean">
            <i class="bi bi-plus-circle me-1"></i>Gửi yêu cầu mới
        </a>
    </div>

    <!-- Support Requests List -->
    <div class="card-clean">
        <div class="card-body p-0">
            @if($supportRequests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-clean mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tiêu đề</th>
                                <th>Độ ưu tiên</th>
                                <th>Trạng thái</th>
                                <th>Được phân cho</th>
                                <th>Ngày gửi</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($supportRequests as $support)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $support->title }}</div>
                                        <small class="text-muted">{{ Str::limit($support->description, 50) }}</small>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $support->priority === 'urgent' ? 'danger' : ($support->priority === 'high' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($support->priority) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $support->status === 'resolved' ? 'success' : ($support->status === 'pending' ? 'warning' : 'info') }}">
                                            {{ ucfirst($support->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $support->assignedTo ? ($support->assignedTo->display_name ?? $support->assignedTo->username) : 'Chưa phân công' }}
                                    </td>
                                    <td>{{ $support->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('student.support.show', $support->id) }}"
                                            class="btn btn-sm btn-secondary-clean">
                                            <i class="bi bi-eye"></i> Xem
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">{{ $supportRequests->links() }}</div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted icon-3rem"></i>
                    <h5 class="mt-3 text-muted">Chưa có yêu cầu hỗ trợ nào</h5>
                    <p class="text-muted">Gửi yêu cầu hỗ trợ đầu tiên của bạn</p>
                </div>
            @endif
        </div>
    </div>

@endsection