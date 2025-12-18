@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết người dùng')
@section('nav-users-list', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>Chi tiết người dùng</h1>
                <div class="breadcrumb-text">
                    Quản lý người dùng / Chi tiết
                </div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean">
                Quay lại
            </a>
        </div>
    </div>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if(session('success'))
        <div class="alert alert-success alert-clean mb-3" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-clean mb-3" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <!-- User Profile Card -->
            <div class="card-clean mb-3">
                <div class="card-header-clean">
                    <div class="section-title">Thông tin cá nhân</div>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex gap-3 mb-4 pb-4 border-bottom-soft">
                        <div
                            class="avatar-64 bg-brand rounded-2 d-flex align-items-center justify-content-center text-white fw-semibold">
                            {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <h3 class="mb-1 fw-semibold">
                                {{ $user->display_name ?? $user->username }}
                            </h3>
                            <p class="text-muted mb-2 fs-0875">&#64;{{ $user->username }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($user->roles as $role)
                                    <span class="badge-simple">{{ ucfirst($role->name) }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="py-2 border-bottom-soft">
                                <div class="form-label mb-1">Email</div>
                                <div>{{ $user->email ?? 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="py-2 border-bottom-soft">
                                <div class="form-label mb-1">Số điện thoại</div>
                                <div>{{ $user->phone ?? 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="py-2 border-bottom-soft">
                                <div class="form-label mb-1">Mã giảng viên</div>
                                <div>{{ $user->username }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="py-2 border-bottom-soft">
                                <div class="form-label mb-1">Lĩnh vực nghiên cứu</div>
                                <div>{{ $user->major ?? 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="py-2 border-bottom-soft">
                                <div class="form-label mb-1">Bộ môn</div>
                                <div>{{ $user->class ?? 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="py-2 border-bottom-soft">
                                <div class="form-label mb-1">Mã tài khoản</div>
                                <div>#{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="py-2 border-bottom-soft">
                                <div class="form-label mb-1">Ngày tạo</div>
                                <div>{{ $user->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="py-2 border-bottom-soft">
                                <div class="form-label mb-1">Cập nhật cuối</div>
                                <div>{{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'Chưa có' }}</div>
                            </div>
                        </div>

                        <!-- Lecturer Specific Info -->
                        <div class="col-12">
                            <div class="py-2 border-bottom-soft">
                                <div class="form-label mb-2">Đợt tham gia</div>
                                <div>
                                    @if($user->batches && $user->batches->isNotEmpty())
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($user->batches as $batch)
                                                <div class="badge bg-light text-dark border d-flex align-items-center">
                                                    <span class="fw-bold me-1">{{ $batch->code }}</span>
                                                    <span class="text-muted small">| {{ $batch->name }} ({{ $batch->semester->academic_year ?? '' }})</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted fst-italic">Chưa tham gia đợt nào</span>
                                    @endif
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

            <!-- Actions Card -->
            <div class="card-clean mb-3">
                <div class="card-header-clean">
                    <div class="section-title">Thao tác</div>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary-clean">
                            Chỉnh sửa
                        </a>
                        @if($user->id !== auth()->id())
                            <button type="button" class="btn btn-secondary-clean" data-bs-toggle="modal"
                                data-bs-target="#resetPasswordModal">
                                Reset mật khẩu
                            </button>
                            <button type="button" class="btn btn-danger-clean" data-bs-toggle="modal"
                                data-bs-target="#deleteUserModal">
                                Xóa tài khoản
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Permissions Card -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title">Phân quyền</div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-label mb-2">Vai trò hiện tại</div>
                            @if($user->roles->count() > 0)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($user->roles as $role)
                                        <span class="badge-simple">{{ ucfirst($role->name) }}</span>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-muted fs-0875">Chưa được phân quyền</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label for="newRole" class="form-label">Thay đổi vai trò</label>
                            <div class="d-flex gap-2">
                                <select class="form-select" id="newRole" name="role">
                                    <option value="">-- Chọn vai trò --</option>
                                    @foreach($availableRoles as $role)
                                        <option value="{{ $role->name }}" {{ $user->roles->contains('name', $role->name) ? 'selected' : '' }}>
                                            {{ ucfirst($role->name) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="btn btn-primary-clean text-nowrap" onclick="updateUserRole()">
                                    Cập nhật
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">



            <!-- Lecturer Supervision Stats -->
            <div class="card-clean mb-4 border-info border-opacity-25">
                <div class="card-header-clean bg-info-subtle text-info fw-bold">
                    <i class="bi bi-people me-2"></i>Thống kê hướng dẫn
                </div>
                <div class="card-body p-3">
                    @php
                        $superviseCount1 = $user->superviseProjects1()->count();
                        $superviseCount2 = $user->superviseProjects2()->count();
                        $totalSupervise = $superviseCount1 + $superviseCount2;
                    @endphp
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">GVHD chính:</span>
                            <span class="badge bg-primary">{{ $superviseCount1 }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">GVHD phụ:</span>
                            <span class="badge bg-secondary">{{ $superviseCount2 }}</span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <span class="fw-semibold">Tổng:</span>
                            <span class="badge bg-success">{{ $totalSupervise }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Card -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title">Trạng thái tài khoản</div>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex flex-column gap-3">
                        <div class="status-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="status-label">Trạng thái</div>
                                <span class="badge-simple {{ $user->active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $user->active ? 'Hoạt động' : 'Đã khóa' }}
                                </span>
                            </div>
                        </div>

                        <div class="status-item">
                            <div class="status-label mb-2">Đăng nhập cuối</div>
                            <div class="fs-0875 text-muted-600">
                                {{ $user->updated_at ? $user->updated_at->diffForHumans() : 'Chưa rõ' }}
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div class="modal fade modal-accent" id="resetPasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Reset mật khẩu</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.users.reset-password', $user->id) }}">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Mật khẩu mới</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required
                                minlength="6" placeholder="Nhập mật khẩu mới">
                        </div>
                        <div class="mb-0">
                            <label for="new_password_confirmation" class="form-label">Xác nhận mật khẩu</label>
                            <input type="password" class="form-control" id="new_password_confirmation"
                                name="new_password_confirmation" required placeholder="Nhập lại mật khẩu">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary-clean">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete User Modal -->
    <div class="modal fade modal-accent" id="deleteUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title">Xóa người dùng</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-0 text-muted-600">Bạn có chắc chắn muốn xóa người dùng
                        <strong>{{ $user->username }}</strong>? Hành động này không thể hoàn tác.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger-clean">Xóa</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateUserRole() {
            const newRole = document.getElementById('newRole').value;
            if (!newRole) return alert('Vui lòng chọn vai trò mới');

            fetch(`{{ route('admin.users.update-role', $user->id) }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ role: newRole })
            })
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        alert('Cập nhật vai trò thành công');
                        location.reload();
                    } else {
                        alert(d.message || 'Không cập nhật được');
                    }
                })
                .catch(e => alert('Lỗi: ' + e.message));
        }
    </script>

    <!-- Edit Batches Modal -->
    <div class="modal fade" id="editBatchesModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('admin.users.update-batches', $user->id) }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Cập nhật Đợt đăng ký</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3">Chọn các đợt mà sinh viên này được phép tham gia.</p>
                        
                        <div class="list-group list-group-flush border rounded-2" style="max-height: 400px; overflow-y: auto;">
                            @foreach($allBatches as $batch)
                                <label class="list-group-item list-group-item-action d-flex align-items-center gap-3 cursor-pointer">
                                    <input class="form-check-input flex-shrink-0" type="checkbox" name="batch_ids[]" 
                                           value="{{ $batch->id }}" 
                                           {{ $user->studentBatches->contains('batch_id', $batch->id) ? 'checked' : '' }}>
                                    
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold">{{ $batch->code }}</span>
                                            <span class="badge bg-light text-secondary border">{{ $batch->semester->academic_year ?? '' }}</span>
                                        </div>
                                        <small class="text-muted d-block text-truncate" style="max-width: 300px;">
                                            {{ $batch->name }}
                                        </small>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary-clean">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection