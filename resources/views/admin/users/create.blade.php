@extends('layouts.admin_layout')

@section('page-title', 'Tạo người dùng mới - Admin')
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

    .btn-primary-clean{background:#dc2626;border:none;color:#fff;padding:.5rem 1rem;border-radius:6px;font-size:.875rem;font-weight:500}
    .btn-primary-clean:hover{background:#b91c1c;color:#fff}
    .btn-secondary-clean{background:#fff;border:2px solid #fecaca;color:#dc2626;padding:.5rem 1rem;border-radius:6px;font-size:.875rem;font-weight:500}
    .btn-secondary-clean:hover{background:#fef2f2;border-color:#fca5a5;color:#dc2626}

    .form-control,.form-select{border:2px solid #fecaca;border-radius:6px;font-size:.875rem}
    .form-control:focus,.form-select:focus{border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.1)}
    .form-label{font-size:.875rem;color:#475569;font-weight:500;margin-bottom:.5rem}

    .password-strength{margin-top:.5rem}
    .strength-bar{height:4px;border-radius:2px;background:#e9ecef;overflow:hidden}
    .strength-fill{height:100%;transition:all .3s ease;border-radius:2px}
    .strength-weak{background:#dc2626;width:25%}
    .strength-medium{background:#f59e0b;width:50%}
    .strength-good{background:#0ea5e9;width:75%}
    .strength-strong{background:#16a34a;width:100%}
</style>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Tạo người dùng mới</h1>
            <div class="breadcrumb-text">Quản trị / Người dùng / Tạo mới</div>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean">Quay lại danh sách</a>
    </div>
    <div class="breadcrumb-text mt-2">Điền đầy đủ thông tin để tạo tài khoản</div>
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
                <div class="section-title"><i class="bi bi-person-plus me-2"></i>Thông tin người dùng mới</div>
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

                    <!-- Role Selection (dropdown) -->
                    <div class="mb-4">
                        <label class="form-label">Vai trò *</label>
                        <select class="form-select" name="role" id="role" required>
                            <option value="">-- Chọn vai trò --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3" style="border-top:2px solid #fecaca;">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary-clean">
                            <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
                        </a>
                        <div class="d-flex gap-2">
                            <button type="reset" class="btn btn-danger-clean">
                                <i class="bi bi-arrow-clockwise me-2"></i>Làm lại
                            </button>
                            <button type="submit" class="btn btn-primary-clean">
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
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-lightbulb me-2"></i>Hướng dẫn</div>
            </div>
            <div class="card-body p-3">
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
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-shield-check me-2"></i>Phân quyền vai trò</div>
            </div>
            <div class="card-body p-3">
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

    // Form validation
    document.getElementById('createUserForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        const role = document.getElementById('role').value;
        
        if (password !== passwordConfirm) {
            e.preventDefault();
            alert('Mật khẩu xác nhận không khớp!');
            return false;
        }
        
        if (!role || role === '') {
            e.preventDefault();
            alert('Vui lòng chọn vai trò cho người dùng!');
            return false;
        }
        
        return true;
    });
</script>

@endsection
