@extends('layouts.admin_dashboard')

@section('page-title', 'Chi tiết yêu cầu đổi GVHD - Admin')
@section('nav-change-requests', 'active')

    @section('dashboard-content')

        <div class="text-center mb-5">
            <h1 class="display-6 fw-bold" style="color: #dc3545;">
                <i class="bi bi-arrow-left-right me-3"></i>CHI TIẾT YÊU CẦU ĐỔI GVHD
            </h1>
            <p class="lead text-muted">Thông tin chi tiết và xử lý yêu cầu thay đổi giảng viên hướng dẫn</p>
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
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                    <div class="card-header"
                        style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title text-white mb-0">
                                <i class="bi bi-info-circle me-2"></i>Thông tin yêu cầu
                            </h5>
                            <span class="badge bg-white text-dark">
                                ID: #{{ str_pad($changeRequest->id, 6, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <!-- Status Badge -->
                        <div class="text-center mb-4">
                            @if($changeRequest->status === 'pending')
                                <span class="badge bg-warning fs-6 px-3 py-2">
                                    <i class="bi bi-clock me-2"></i>CHỜ XỬ LÝ
                                </span>
                            @elseif($changeRequest->status === 'approved')
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="bi bi-check-circle me-2"></i>ĐÃ PHÊ DUYỆT
                                </span>
                            @else
                                <span class="badge bg-danger fs-6 px-3 py-2">
                                    <i class="bi bi-x-circle me-2"></i>ĐÃ TỪ CHỐI
                                </span>
                            @endif
                        </div>

                        <div class="row g-4">
                            <!-- Student & Project Info -->
                            <div class="col-md-6">
                                <h6 class="fw-bold text-danger mb-3">
                                    <i class="bi bi-person me-2"></i>Thông tin sinh viên & dự án
                                </h6>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted small">SINH VIÊN</label>
                                    <div class="p-3 bg-light rounded-3 border">
                                        <strong>{{ $changeRequest->student->display_name ?? $changeRequest->student->username }}</strong>
                                        <br><small class="text-muted">MSSV: {{ $changeRequest->student->username }}</small>
                                        @if($changeRequest->student->email)
                                            <br><small class="text-muted">Email: {{ $changeRequest->student->email }}</small>
                                        @endif
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted small">DỰ ÁN</label>
                                    <div class="p-3 bg-light rounded-3 border">
                                        <strong>{{ $changeRequest->project->title }}</strong>
                                        <br><small class="text-muted">Mã: {{ $changeRequest->project->code }}</small>
                                        <br><small class="text-muted">Đợt: {{ $changeRequest->project->batch->name }}</small>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted small">LÝ DO YÊU CẦU</label>
                                    <div class="p-3 bg-light rounded-3 border">
                                        <p class="mb-0" style="white-space: pre-wrap;">{{ $changeRequest->reason }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Supervisor Changes -->
                            <div class="col-md-6">
                                <h6 class="fw-bold text-danger mb-3">
                                    <i class="bi bi-arrow-left-right me-2"></i>Thay đổi giảng viên hướng dẫn
                                </h6>

                                <!-- Current Supervisors -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted small">GVHD HIỆN TẠI</label>
                                    <div class="p-3 bg-danger bg-opacity-10 rounded-3 border border-danger">
                                        <div class="mb-2">
                                            <strong>GVHD chính:</strong>
                                            @if($changeRequest->supervisor_type === 'supervisor1')
                                                {{ $changeRequest->oldSupervisor->display_name ?? $changeRequest->oldSupervisor->username ?? 'Chưa có' }}
                                            @else
                                                {{ $changeRequest->project->supervisor1->display_name ?? $changeRequest->project->supervisor1->username ?? 'Chưa có' }}
                                            @endif
                                        </div>
                                        <div>
                                            <strong>GVHD phụ:</strong>
                                            @if($changeRequest->supervisor_type === 'supervisor2')
                                                {{ $changeRequest->oldSupervisor->display_name ?? $changeRequest->oldSupervisor->username ?? 'Chưa có' }}
                                            @else
                                                {{ $changeRequest->project->supervisor2->display_name ?? $changeRequest->project->supervisor2->username ?? 'Chưa có' }}
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Requested Supervisors -->
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-muted small">GVHD YÊU CẦU</label>
                                    <div class="p-3 bg-success bg-opacity-10 rounded-3 border border-success">
                                        <div class="mb-2">
                                            <strong>GVHD chính:</strong>
                                            @if($changeRequest->supervisor_type === 'supervisor1')
                                                {{ $changeRequest->newSupervisor->display_name ?? $changeRequest->newSupervisor->username }}
                                            @else
                                                {{ $changeRequest->project->supervisor1->display_name ?? $changeRequest->project->supervisor1->username ?? 'Giữ nguyên' }}
                                            @endif
                                        </div>
                                        <div>
                                            <strong>GVHD phụ:</strong>
                                            @if($changeRequest->supervisor_type === 'supervisor2')
                                                {{ $changeRequest->newSupervisor->display_name ?? $changeRequest->newSupervisor->username }}
                                            @else
                                                {{ $changeRequest->project->supervisor2->display_name ?? $changeRequest->project->supervisor2->username ?? 'Giữ nguyên' }}
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Request Details -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-muted small">THỜI GIAN GỬI</label>
                                    <div class="p-3 bg-light rounded-3 border">
                                        <i class="bi bi-calendar me-2"></i>
                                        {{ $changeRequest->created_at->format('d/m/Y H:i:s') }}
                                        <br><small class="text-muted">{{ $changeRequest->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>

                                @if($changeRequest->processed_at)
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold text-muted small">THỜI GIAN XỬ LÝ</label>
                                        <div class="p-3 bg-light rounded-3 border">
                                            <i class="bi bi-calendar-check me-2"></i>
                                            {{ $changeRequest->processed_at->format('d/m/Y H:i:s') }}
                                            <br><small
                                                class="text-muted">{{ $changeRequest->processed_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($changeRequest->admin_response)
                            <div class="mt-4 pt-3 border-top">
                                <h6 class="fw-bold text-danger mb-3">
                                    <i class="bi bi-chat-text me-2"></i>Phản hồi từ quản trị viên
                                </h6>
                                <div class="p-3 bg-light rounded-3 border">
                                    <p class="mb-0" style="white-space: pre-wrap;">{{ $changeRequest->admin_response }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex gap-2">
                                @if($changeRequest->status === 'pending')
                                    <button class="btn btn-success" onclick="showApproveModal()">
                                        <i class="bi bi-check-circle me-1"></i>Phê duyệt
                                    </button>
                                    <button class="btn btn-warning" onclick="showRejectModal()">
                                        <i class="bi bi-x-circle me-1"></i>Từ chối
                                    </button>
                                @endif

                                <a href="{{ route('admin.change-requests.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                                </a>

                                <form method="POST" action="{{ route('admin.change-requests.destroy', $changeRequest->id) }}"
                                    style="display: inline;" onsubmit="return confirm('Chắc chắn xóa yêu cầu này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash me-1"></i>Xóa yêu cầu
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approve Modal -->
        <div class="modal fade" id="approveModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Phê duyệt yêu cầu đổi GVHD</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.change-requests.approve', $changeRequest->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-success">
                                <i class="bi bi-info-circle me-2"></i>
                                Bạn có chắc muốn phê duyệt yêu cầu này? Hệ thống sẽ tự động cập nhật GVHD cho dự án.
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ghi chú phê duyệt (tùy chọn)</label>
                                <textarea class="form-control" name="admin_response" rows="3"
                                    placeholder="Nhập ghi chú về quyết định phê duyệt..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle me-1"></i>Phê duyệt
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <div class="modal fade" id="rejectModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">Từ chối yêu cầu đổi GVHD</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.change-requests.reject', $changeRequest->id) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Vui lòng nhập lý do từ chối để sinh viên có thể hiểu và cải thiện.
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Lý do từ chối <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="admin_response" rows="4"
                                    placeholder="Nhập lý do từ chối yêu cầu..." required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-x-circle me-1"></i>Từ chối
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function showApproveModal() {
                const modal = new bootstrap.Modal(document.getElementById('approveModal'));
                modal.show();
            }

            function showRejectModal() {
                const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
                modal.show();
            }
        </script>

    @endsection