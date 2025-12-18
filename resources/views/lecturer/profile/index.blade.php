{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\lecturer\profile.blade.php --}}
@extends('layouts.lecturer_layout')

@section('page-title', 'Profile - Giảng viên')
@section('nav-profile', 'active')

@section('dashboard-content')

    <!-- Page Title -->
    <div class="page-header">
        <h1>
            <i class="bi bi-person-circle me-2 text-brand"></i>Thông tin cá nhân
        </h1>
        <div class="breadcrumb-text">Xem thông tin tài khoản và đồ án giám sát</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Main Profile Info -->
        <div class="col-lg-8">
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="section-title"><i class="bi bi-person-gear me-2"></i>Thông tin giảng viên</div>
                        <button class="btn btn-sm btn-primary-clean" data-bs-toggle="modal"
                            data-bs-target="#editProfileModal">
                            <i class="bi bi-pencil me-1"></i>Sửa thông tin
                        </button>
                    </div>
                </div>
                <div class="card-body">

                    <div class="row g-4">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">TÊN ĐĂNG NHẬP</label>
                            <div class="p-3 bg-light rounded-3 border">
                                <i class="bi bi-person me-2 text-success"></i>
                                <strong>{{ $user->username }}</strong>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">EMAIL</label>
                            <div class="p-3 bg-light rounded-3 border">
                                <i class="bi bi-envelope me-2 text-success"></i>
                                {{ $user->email ?? 'Chưa cập nhật' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">TÊN HIỂN THỊ</label>
                            <div class="p-3 bg-light rounded-3 border">
                                <i class="bi bi-card-text me-2 text-success"></i>
                                {{ $user->display_name ?? 'Chưa cập nhật' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">SỐ ĐIỆN THOẠI</label>
                            <div class="p-3 bg-light rounded-3 border">
                                <i class="bi bi-telephone me-2 text-success"></i>
                                {{ $user->phone ?? 'Chưa cập nhật' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">BỘ MÔN</label>
                            <div class="p-3 bg-light rounded-3 border">
                                <i class="bi bi-building me-2 text-success"></i>
                                {{ $user->class ?? 'Chưa cập nhật' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">LĨNH VỰC NGHIÊN CỨU</label>
                            <div class="p-3 bg-light rounded-3 border">
                                <i class="bi bi-book me-2 text-success"></i>
                                {{ $user->major ?? 'Chưa cập nhật' }}
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('auth.change-password') }}" class="btn btn-primary-clean">
                                <i class="bi bi-key me-1"></i>Đổi mật khẩu
                            </a>
                            <a href="{{ route('lecturer.dashboard') }}" class="btn btn-secondary-clean">
                                <i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Modal -->
        <div class="modal fade" id="editProfileModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Cập nhật thông tin giảng viên</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('lecturer.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label">Tên hiển thị</label>
                                <input type="text" class="form-control" name="display_name"
                                    value="{{ $user->display_name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" class="form-control" name="phone" value="{{ $user->phone }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Bộ môn</label>
                                <input type="text" class="form-control" name="class" value="{{ $user->class }}"
                                    placeholder="Ví dụ: Công nghệ phần mềm">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Lĩnh vực nghiên cứu</label>
                                <input type="text" class="form-control" name="major" value="{{ $user->major }}"
                                    placeholder="Ví dụ: AI, Big Data">
                                <div class="form-text">Các lĩnh vực bạn quan tâm hướng dẫn.</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-primary-clean">Lưu thay đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Supervised Projects Summary -->
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-diagram-3 me-2"></i>Đồ án giám sát</div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tổng số đồ án:</span>
                        <strong>{{ $profileData['total_students'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Đang thực hiện:</span>
                        <strong>{{ $profileData['supervised_projects']->where('status', 'in_progress')->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Hoàn thành:</span>
                        <strong>{{ $profileData['supervised_projects']->where('status', 'completed')->count() }}</strong>
                    </div>

                    @if($profileData['total_students'] > 0)
                        <div class="mt-3">
                            <a href="{{ route('lecturer.students') }}" class="btn btn-secondary-clean btn-sm w-100">
                                <i class="bi bi-eye me-1"></i>Xem danh sách sinh viên
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-bar-chart me-2"></i>Thống kê nhanh</div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sinh viên giám sát:</span>
                        <strong>{{ $profileData['total_students'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Thông báo chưa đọc:</span>
                        <strong>{{ $user->notifications->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Ngày tham gia:</span>
                        <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('lecturer.notifications.index') }}" class="btn btn-secondary-clean btn-sm w-100">
                            <i class="bi bi-bell me-1"></i>Xem thông báo
                        </a>
                    </div>
                </div>
            </div>

            <!-- Account Info -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin tài khoản</div>
                </div>
                <div class="card-body">
                    <div class="small text-muted">
                        <div class="d-flex justify-content-between mb-2">
                            <span>ID tài khoản:</span>
                            <strong>#{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ngày tạo:</span>
                            <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Cập nhật cuối:</span>
                            <strong>{{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'Chưa có' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Trạng thái:</span>
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection