@extends('layouts.student_layout')

@section('page-title', 'Yêu cầu đổi GVHD - Sinh viên')
@section('nav-supervisors', 'active')

@section('dashboard-content')

    <div class="page-header d-flex align-items-center justify-content-between">
        <div>
            <h1 class="mb-1"><i class="bi bi-arrow-left-right me-2"></i>Yêu cầu đổi GVHD</h1>
            <div class="breadcrumb-text">Quản lý các yêu cầu thay đổi giảng viên hướng dẫn</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Có lỗi xảy ra:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('student.supervisors.index') }}" class="btn btn-secondary-clean"><i
                class="bi bi-arrow-left me-2"></i>Quay lại thông tin GVHD</a>
        @if(!$user->changeRequests()->where('status', 'pending')->exists())
            <a href="{{ route('student.change-requests.create') }}" class="btn btn-primary-clean"><i
                    class="bi bi-plus-circle me-2"></i>Tạo yêu cầu mới</a>
        @else
            <button class="btn btn-secondary-clean" disabled><i class="bi bi-hourglass-split me-2"></i>Đang có yêu cầu chờ xử
                lý</button>
        @endif
    </div>

    <!-- Requests List -->
    @if($changeRequests->count() > 0)
        <div class="row">
            @foreach($changeRequests as $request)
                <div class="col-12">
                    <div class="card-clean mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <!-- Request Info -->
                                <div class="col-lg-7">
                                    <div class="d-flex align-items-start mb-3">
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-1">
                                                @if($request->supervisor_type === 'supervisor1')
                                                    Đổi GVHD chính
                                                @else
                                                    Đổi GVHD phụ
                                                @endif
                                            </h6>
                                            <div class="text-muted small">
                                                <i class="bi bi-calendar me-1"></i>Ngày gửi:
                                                {{ $request->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </div>
                                        <span
                                            class="badge badge-simple {{ $request->status === 'pending' ? 'bg-warning' : ($request->status === 'approved' ? 'bg-success' : 'bg-danger') }}">
                                            @if($request->status === 'pending')
                                                <i class="bi bi-clock me-1"></i>Chờ xử lý
                                            @elseif($request->status === 'approved')
                                                <i class="bi bi-check-circle me-1"></i>Đã duyệt
                                            @else
                                                <i class="bi bi-x-circle me-1"></i>Từ chối
                                            @endif
                                        </span>
                                    </div>

                                    <!-- Supervisor Change Info -->
                                    <div class="row g-3">
                                        @if($request->oldSupervisor)
                                            <div class="col-md-6">
                                                <div class="small text-muted mb-1">GVHD hiện tại:</div>
                                                <div class="fw-semibold">
                                                    {{ $request->oldSupervisor->display_name ?? $request->oldSupervisor->username }}
                                                </div>
                                            </div>
                                        @endif

                                        @if($request->newSupervisor)
                                            <div class="col-md-6">
                                                <div class="small text-muted mb-1">GVHD mong muốn:</div>
                                                <div class="fw-semibold text-success">
                                                    {{ $request->newSupervisor->display_name ?? $request->newSupervisor->username }}
                                                </div>
                                            </div>
                                        @else
                                            <div class="col-md-6">
                                                <div class="small text-muted mb-1">Yêu cầu:</div>
                                                <div class="fw-semibold text-danger">
                                                    Xóa GVHD phụ
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Reason Preview -->
                                    <div class="mt-3">
                                        <div class="small text-muted mb-1">Lý do:</div>
                                        <p class="mb-0 text-muted">{{ Str::limit($request->reason, 100) }}</p>
                                    </div>
                                </div>

                                <!-- Actions & Status -->
                                <div class="col-lg-5 text-end">
                                    @if($request->status === 'pending')
                                        <div class="alert alert-warning mb-3">
                                            <i class="bi bi-info-circle me-2"></i>
                                            <strong>Đang chờ admin xem xét</strong>
                                            <div class="small mt-1">Vui lòng đợi kết quả phê duyệt</div>
                                        </div>
                                    @elseif($request->status === 'approved')
                                        <div class="alert alert-success mb-3">
                                            <i class="bi bi-check-circle me-2"></i>
                                            <strong>Đã được phê duyệt</strong>
                                            <div class="small mt-1">GVHD đã được cập nhật trong đồ án của bạn</div>
                                        </div>
                                    @else
                                        <div class="alert alert-danger mb-3">
                                            <i class="bi bi-x-circle me-2"></i>
                                            <strong>Yêu cầu bị từ chối</strong>
                                            @if($request->admin_notes)
                                                <div class="small mt-1">{{ Str::limit($request->admin_notes, 80) }}</div>
                                            @endif
                                        </div>
                                    @endif

                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('student.change-requests.show', $request->id) }}"
                                            class="btn btn-secondary-clean btn-sm">
                                            <i class="bi bi-eye me-1"></i>Chi tiết
                                        </a>

                                        @if($request->status === 'pending')
                                            <form method="POST" action="{{ route('student.change-requests.destroy', $request->id) }}"
                                                style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger-clean btn-sm"
                                                    onclick="return confirm('Bạn có chắc muốn hủy yêu cầu này?')">
                                                    <i class="bi bi-trash me-1"></i>Hủy yêu cầu
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="card-clean">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted icon-3rem"></i>
                <h4 class="mt-3 text-muted">Chưa có yêu cầu nào</h4>
                <p class="text-muted mb-4">Bạn chưa từng gửi yêu cầu đổi giảng viên hướng dẫn</p>

                @if($user->projects && $user->projects->supervisor_id1)
                    <a href="{{ route('student.change-requests.create') }}" class="btn btn-primary-clean">
                        <i class="bi bi-plus-circle me-2"></i>Tạo yêu cầu đổi GVHD
                    </a>
                @else
                    <div class="alert alert-info mt-3">
                        <i class="bi bi-info-circle me-2"></i>
                        Bạn cần có giảng viên hướng dẫn trước khi có thể gửi yêu cầu thay đổi
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Help Section -->
    <div class="card-clean mt-3">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-question-circle me-2"></i>Hướng dẫn</div>
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li><strong>Thời điểm gửi yêu cầu:</strong> Chỉ được gửi trong giai đoạn milestone "Chọn GVHD"</li>
                <li><strong>Điều kiện:</strong> Phải đã có GVHD hiện tại trong đồ án</li>
                <li><strong>Lý do hợp lệ:</strong> Cần nêu rõ lý do chính đáng (ít nhất 20 ký tự)</li>
                <li><strong>Chờ phê duyệt:</strong> Admin sẽ xem xét và phản hồi trong vòng 1-2 ngày</li>
                <li><strong>Kết quả:</strong> Nếu được duyệt, GVHD trong đồ án sẽ tự động cập nhật</li>
            </ul>
        </div>
    </div>

@endsection