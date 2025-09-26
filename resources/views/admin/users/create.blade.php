@extends('layouts.admin_dashboard')

@section('page-title', 'Tạo người dùng mới - Admin')
@section('nav-users-list', 'active')

@section('dashboard-content')

<style>
    .create-user-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(220, 53, 69, 0.1);
    }

    .create-user-header {
        background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
        border-radius: 20px 20px 0 0;
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .create-user-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20px;
        width: 100px;
        height: 200%;
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(15deg);
    }

    .form-floating > label {
        color: #6c757d;
        font-weight: 600;
    }

    .form-floating > .form-control:focus ~ label {
        color: #dc3545;
    }

    .form-floating > .form-control:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }

    .btn-create-user {
        background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .btn-create-user:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        background: linear-gradient(135deg, #b02a37 0%, #8b1e2b 100%);
    }

    .role-card {
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }

    .role-card:hover {
        border-color: #dc3545;
        background: rgba(220, 53, 69, 0.05);
    }

    .role-card.selected {
        border-color: #dc3545;
        background: rgba(220, 53, 69, 0.1);
    }

    .role-card input[type="radio"] {
        display: none;
    }

    .role-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .password-strength {
        margin-top: 0.5rem;
    }

    .strength-bar {
        height: 4px;
        border-radius: 2px;
        background: #e9ecef;
        overflow: hidden;
    }

    .strength-fill {
        height: 100%;
        transition: all 0.3s ease;
        border-radius: 2px;
    }

    .strength-weak { background: #dc3545; width: 25%; }
    .strength-medium { background: #ffc107; width: 50%; }
    .strength-good { background: #17a2b8; width: 75%; }
    .strength-strong { background: #28a745; width: 100%; }
</style>

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-person-plus-fill me-3"></i>TẠO NGƯỜI DÙNG MỚI
    </h1>
    <p class="lead text-muted">Thêm tài khoản mới vào hệ thống quản lý đồ án</p>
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
        <div class="card create-user-card">
            <div class="create-user-header">
                <h3 class="mb-0">
                    <i class="bi bi-person-gear me-2"></i>
                    Thông tin người dùng mới
                </h3>
                <p class="mb-0 mt-2 opacity-75">Điền đầy đủ thông tin để tạo tài khoản</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.users.store') }}" id="createUserForm">
                    @csrf
                    
                    <!-- Basic Information -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="{{ old('username') }}" placeholder="Tên đăng nhập" required
                                       pattern="[a-zA-Z0-9_]+" minlength="3" maxlength="50">
                                <label for="username">Tên đăng nhập *</label>
                                <div class="form-text">Chỉ chứa chữ cái, số và dấu gạch dưới</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="{{ old('email') }}" placeholder="Email" required>
                                <label for="email">Email *</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Mật khẩu" required minlength="6"
                                       onkeyup="checkPasswordStrength(this.value)">
                                <label for="password">Mật khẩu *</label>
                                <div class="password-strength">
                                    <div class="strength-bar">
                                        <div class="strength-fill" id="strengthFill"></div>
                                    </div>
                                    <small class="text-muted" id="strengthText">Nhập mật khẩu để kiểm tra độ mạnh</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password_confirmation" 
                                       name="password_confirmation" placeholder="Xác nhận mật khẩu" required>
                                <label for="password_confirmation">Xác nhận mật khẩu *</label>
                            </div>
                        </div>
                    </div>

                    <!-- Optional Information -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="display_name" name="display_name" 
                                       value="{{ old('display_name') }}" placeholder="Tên hiển thị">
                                <label for="display_name">Tên hiển thị</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="{{ old('phone') }}" placeholder="Số điện thoại">
                                <label for="phone">Số điện thoại</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="department" name="department" 
                                   value="{{ old('department') }}" placeholder="Khoa/Phòng ban">
                            <label for="department">Khoa/Phòng ban</label>
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-danger mb-3">Chọn vai trò *</label>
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
                                @endphp
                                <div class="col-md-4">
                                    <label class="role-card" for="role_{{ $role->name }}">
                                        <input type="radio" name="role" value="{{ $role->name }}" 
                                               id="role_{{ $role->name }}" {{ old('role') == $role->name ? 'checked' : '' }}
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
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                        </a>
                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-outline-danger">
                                <i class="bi bi-arrow-clockwise me-2"></i>Làm lại
                            </button>
                            <button type="submit" class="btn btn-create-user">
                                <i class="bi bi-person-plus me-2"></i>Tạo người dùng
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Help Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="card-title mb-0">
                    <i class="bi bi-lightbulb me-2"></i>Hướng dẫn
                </h6>
            </div>
            <div class="card-body">
                <h6 class="text-info">📝 Yêu cầu bắt buộc:</h6>
                <ul class="small">
                    <li>Tên đăng nhập (3-50 ký tự)</li>
                    <li>Email hợp lệ</li>
                    <li>Mật khẩu (tối thiểu 6 ký tự)</li>
                    <li>Vai trò trong hệ thống</li>
                </ul>
                
                <h6 class="text-warning mt-3">⚠️ Lưu ý:</h6>
                <ul class="small">
                    <li>Tên đăng nhập chỉ chứa chữ cái, số và dấu _</li>
                    <li>Email phải là duy nhất trong hệ thống</li>
                    <li>Mật khẩu nên đủ mạnh để bảo mật</li>
                    <li>Thông tin sẽ được gửi đến người dùng</li>
                </ul>
            </div>
        </div>

        <!-- Role Info Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-success text-white">
                <h6 class="card-title mb-0">
                    <i class="bi bi-shield-check me-2"></i>Phân quyền vai trò
                </h6>
            </div>
            <div class="card-body">
                <div class="small">
                    <div class="mb-3">
                        <div class="fw-bold text-primary">👨‍🎓 Student</div>
                        <div class="text-muted">Đăng ký đồ án, nộp bài, xem tiến độ</div>
                    </div>
                    <div class="mb-3">
                        <div class="fw-bold text-success">👨‍🏫 Lecturer</div>
                        <div class="text-muted">Hướng dẫn sinh viên, chấm bài, feedback</div>
                    </div>
                    <div>
                        <div class="fw-bold text-danger">👑 Admin</div>
                        <div class="text-muted">Quản lý toàn bộ hệ thống, phân quyền</div>
                    </div>
                </div>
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

    function checkPasswordStrength(password) {
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');
        
        let strength = 0;
        let strengthClass = '';
        let strengthMsg = '';
        
        if (password.length >= 6) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;
        
        switch(strength) {
            case 0:
            case 1:
                strengthClass = 'strength-weak';
                strengthMsg = 'Mật khẩu yếu';
                break;
            case 2:
                strengthClass = 'strength-medium';
                strengthMsg = 'Mật khẩu trung bình';
                break;
            case 3:
                strengthClass = 'strength-good';
                strengthMsg = 'Mật khẩu tốt';
                break;
            case 4:
                strengthClass = 'strength-strong';
                strengthMsg = 'Mật khẩu mạnh';
                break;
        }
        
        strengthFill.className = `strength-fill ${strengthClass}`;
        strengthText.textContent = strengthMsg;
    }

    // Initialize selected role if exists
    document.addEventListener('DOMContentLoaded', function() {
        const selectedRole = document.querySelector('input[name="role"]:checked');
        if (selectedRole) {
            selectRole(selectedRole.value);
        }
    });

    // Form validation
    document.getElementById('createUserForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        const role = document.querySelector('input[name="role"]:checked');
        
        if (password !== passwordConfirm) {
            e.preventDefault();
            alert('Mật khẩu xác nhận không khớp!');
            return false;
        }
        
        if (!role) {
            e.preventDefault();
            alert('Vui lòng chọn vai trò cho người dùng!');
            return false;
        }
        
        return true;
    });
</script>

@endsection
