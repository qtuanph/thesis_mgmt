@extends('layouts.admin_layout')

@section('page-title', 'Chỉnh sửa người dùng - Admin')
@section('nav-users-list', 'active')

@section('dashboard-content')

<style>
    /* Clean admin style (align with users.show) */
    .page-header {background:#fef2f2;padding:1.5rem;border-radius:8px;margin-bottom:1.5rem;border:2px solid #fecaca;border-left:4px solid #dc2626}
    .page-header h1{color:#1e293b;font-weight:600;margin:0;font-size:1.25rem}
    .breadcrumb-text{color:#64748b;font-size:.875rem;margin-top:.25rem}

    .card-clean{border:2px solid #fecaca;border-radius:8px;background:#fff;box-shadow:0 1px 3px rgba(220,38,38,.08)}
    .card-header-clean{background:#fef2f2;border-bottom:2px solid #fecaca;padding:1rem 1.25rem}
    .section-title{color:#991b1b;font-weight:600;font-size:.95rem;margin:0}
    .badge-simple{background:#fef2f2;color:#991b1b;padding:.375rem .75rem;border-radius:6px;font-weight:500;font-size:.75rem;border:2px solid #fecaca}

    .btn-primary-clean{background:#dc2626;border:none;color:#fff;padding:.5rem 1rem;border-radius:6px;font-size:.875rem;font-weight:500}
    .btn-primary-clean:hover{background:#b91c1c;color:#fff}
    .btn-secondary-clean{background:#fff;border:2px solid #fecaca;color:#dc2626;padding:.5rem 1rem;border-radius:6px;font-size:.875rem;font-weight:500}
    .btn-secondary-clean:hover{background:#fef2f2;border-color:#fca5a5;color:#dc2626}
    .btn-danger-clean{background:#fff;border:2px solid #fecaca;color:#dc2626;padding:.5rem 1rem;border-radius:6px;font-size:.875rem;font-weight:500}
    .btn-danger-clean:hover{background:#fef2f2;border-color:#fca5a5}

    .form-control,.form-select{border:2px solid #fecaca;border-radius:6px;font-size:.875rem}
    .form-control:focus,.form-select:focus{border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.1)}
    .form-label{font-size:.875rem;color:#475569;font-weight:500;margin-bottom:.5rem}

    .role-card{border:2px solid #fecaca;border-radius:8px;padding:1rem;cursor:pointer;transition:all .2s ease;text-align:center;background:#fff}
    .role-card:hover{border-color:#dc2626;background:#fff5f5}
    .role-card.selected{border-color:#dc2626;background:#ffe9e9}
    .role-card input[type="radio"]{display:none}
    .role-icon{font-size:2rem;margin-bottom:.5rem;display:block}
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Chỉnh sửa người dùng</h1>
            <div class="breadcrumb-text">Quản trị / Người dùng / Sửa: {{ $user->username }}</div>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
        </a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Có lỗi xảy ra:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-person-gear me-2"></i>Cập nhật thông tin: {{ $user->username }}</div>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.users.update', $user->id) }}" id="editUserForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="{{ old('username', $user->username) }}" placeholder="Tên đăng nhập" required
                                       pattern="[a-zA-Z0-9_]+" minlength="3" maxlength="50">
                                <label for="username">Tên đăng nhập *</label>
                                <div class="form-text">Chỉ chứa chữ cái, số và dấu gạch dưới</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="{{ old('email', $user->email) }}" placeholder="Email" required>
                                <label for="email">Email *</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Mật khẩu mới" minlength="6">
                                <label for="password">Mật khẩu mới (để trống nếu không đổi)</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password_confirmation" 
                                       name="password_confirmation" placeholder="Xác nhận mật khẩu">
                                <label for="password_confirmation">Xác nhận mật khẩu</label>
                            </div>
                        </div>
                    </div>

                    <!-- Optional Information -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="display_name" name="display_name" 
                                       value="{{ old('display_name', $user->display_name) }}" placeholder="Tên hiển thị">
                                <label for="display_name">Tên hiển thị</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="{{ old('phone', $user->phone) }}" placeholder="Số điện thoại">
                                <label for="phone">Số điện thoại</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="department" name="department" 
                                   value="{{ old('department', $user->department) }}" placeholder="Khoa/Phòng ban">
                            <label for="department">Khoa/Phòng ban</label>
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-warning mb-3">Vai trò hiện tại *</label>
                        <div class="row g-3">
                            @foreach($roles as $role)
                                @php
                                    $roleIcons = [
                                        'student' => '👨‍🎓',
                                        'lecturer' => '👨‍🏫', 
                                        'admin' => '👑'
                                    ];
                                    $roleColors = [
                                        'student' => '#007bff',
                                        'lecturer' => '#28a745',
                                        'admin' => '#dc3545'
                                    ];
                                    $roleDescriptions = [
                                        'student' => 'Sinh viên thực hiện đồ án',
                                        'lecturer' => 'Giảng viên hướng dẫn',
                                        'admin' => 'Quản trị viên hệ thống'
                                    ];
                                    
                                    $isCurrentRole = $user->roles->contains('name', $role->name);
                                @endphp
                                <div class="col-md-4">
                                    <label class="role-card {{ $isCurrentRole ? 'selected' : '' }}" for="role_{{ $role->name }}">
                                        <input type="radio" name="role" value="{{ $role->name }}" 
                                               id="role_{{ $role->name }}" 
                                               {{ old('role', $user->roles->first()?->name) == $role->name ? 'checked' : '' }}
                                               onchange="selectRole('{{ $role->name }}')">
                                        <span class="role-icon" style="color: {{ $roleColors[$role->name] }}">
                                            {{ $roleIcons[$role->name] }}
                                        </span>
                                        <h6 class="fw-bold" style="color: {{ $roleColors[$role->name] }}">
                                            {{ ucfirst($role->name) }}
                                        </h6>
                                        <p class="small text-muted mb-0">
                                            {{ $roleDescriptions[$role->name] }}
                                        </p>
                                        @if($isCurrentRole)
                                            <div class="badge bg-warning text-dark mt-2">Vai trò hiện tại</div>
                                        @endif
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3" style="border-top:2px solid #fecaca;">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-secondary-clean">
                                <i class="bi bi-eye me-2"></i>Xem chi tiết
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean">
                                <i class="bi bi-arrow-left me-2"></i>Hủy thay đổi
                            </a>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-danger-clean">
                                <i class="bi bi-arrow-clockwise me-2"></i>Khôi phục
                            </button>
                            <button type="submit" class="btn btn-primary-clean">
                                <i class="bi bi-check-lg me-2"></i>Cập nhật người dùng
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Current User Info -->
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-person-circle me-2"></i>Thông tin hiện tại</div>
            </div>
            <div class="card-body p-3">
                <div class="mb-2">
                    <strong>ID:</strong> #{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}
                </div>
                <div class="mb-2">
                    <strong>Tên đăng nhập:</strong> {{ $user->username }}
                </div>
                <div class="mb-2">
                    <strong>Email:</strong> {{ $user->email }}
                </div>
                <div class="mb-2">
                    <strong>Vai trò:</strong> 
                    @if($user->roles->count() > 0)
                        <span class="badge-simple">{{ ucfirst($user->roles->first()->name) }}</span>
                    @else
                        <span class="badge-simple">Chưa có</span>
                    @endif
                </div>
                <div class="mb-2">
                    <strong>Ngày tạo:</strong> {{ $user->created_at->format('d/m/Y H:i') }}
                </div>
                <div>
                    <strong>Cập nhật cuối:</strong> {{ $user->updated_at->diffForHumans() }}
                </div>
            </div>
        </div>

        <!-- Edit Guidelines -->
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-lightbulb me-2"></i>Hướng dẫn chỉnh sửa</div>
            </div>
            <div class="card-body p-3">
                <h6 class="text-warning">✏️ Thay đổi được:</h6>
                <ul class="small">
                    <li>Tên đăng nhập (phải duy nhất)</li>
                    <li>Email (phải duy nhất)</li>
                    <li>Mật khẩu (để trống nếu không đổi)</li>
                    <li>Thông tin cá nhân</li>
                    <li>Vai trò trong hệ thống</li>
                </ul>
                
                <h6 class="text-danger mt-3">⚠️ Lưu ý quan trọng:</h6>
                <ul class="small">
                    <li>Thay đổi vai trò sẽ ảnh hưởng quyền truy cập</li>
                    <li>Người dùng sẽ nhận thông báo khi thay đổi</li>
                    <li>Không thể hoàn tác sau khi lưu</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function selectRole(roleName) {
        // Remove selected class from all cards
        document.querySelectorAll('.role-card').forEach(card => {
            card.classList.remove('selected');
        });
        
        // Add selected class to clicked card
        document.querySelector(`label[for="role_${roleName}"]`).classList.add('selected');
    }

    // Initialize selected role if exists
    document.addEventListener('DOMContentLoaded', function() {
        const selectedRole = document.querySelector('input[name="role"]:checked');
        if (selectedRole) {
            selectRole(selectedRole.value);
        }
    });

    // Form validation
    document.getElementById('editUserForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        const role = document.querySelector('input[name="role"]:checked');
        
        if (password && password !== passwordConfirm) {
            e.preventDefault();
            alert('Mật khẩu xác nhận không khớp!');
            return false;
        }
        
        if (!role) {
            e.preventDefault();
            alert('Vui lòng chọn vai trò cho người dùng!');
            return false;
        }
        
        if (confirm('Bạn có chắc muốn cập nhật thông tin người dùng này?')) {
            return true;
        } else {
            e.preventDefault();
            return false;
        }
    });
</script>

@endsection
