@extends('layouts.admin_dashboard')

@section('page-title', 'Tạo thông báo mới - Admin')
@section('nav-notifications', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-plus-circle-fill me-3"></i>TẠO THÔNG BÁO MỚI
    </h1>
    <p class="lead text-muted">Gửi thông báo đến người dùng trong hệ thống</p>
</div>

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
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-envelope me-2"></i>Thông tin thông báo
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.notifications.store') }}">
                    @csrf

                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold">
                            <i class="bi bi-card-text me-2"></i>Tiêu đề thông báo
                        </label>
                        <input type="text" class="form-control form-control-lg" id="title" name="title" 
                               value="{{ old('title') }}" required maxlength="255"
                               placeholder="Nhập tiêu đề thông báo...">
                    </div>

                    <!-- Message -->
                    <div class="mb-4">
                        <label for="message" class="form-label fw-semibold">
                            <i class="bi bi-chat-text me-2"></i>Nội dung thông báo
                        </label>
                        <textarea class="form-control" id="message" name="message" rows="5" required
                                  placeholder="Nhập nội dung thông báo...">{{ old('message') }}</textarea>
                    </div>

                    <!-- Type -->
                    <div class="mb-4">
                        <label for="type" class="form-label fw-semibold">
                            <i class="bi bi-tag me-2"></i>Loại thông báo
                        </label>
                        <select class="form-select form-select-lg" id="type" name="type" required>
                            <option value="info" {{ old('type', 'info') === 'info' ? 'selected' : '' }}>
                                📘 Thông tin
                            </option>
                            <option value="success" {{ old('type') === 'success' ? 'selected' : '' }}>
                                ✅ Thành công
                            </option>
                            <option value="warning" {{ old('type') === 'warning' ? 'selected' : '' }}>
                                ⚠️ Cảnh báo
                            </option>
                            <option value="error" {{ old('type') === 'error' ? 'selected' : '' }}>
                                ❌ Lỗi
                            </option>
                            <option value="danger" {{ old('type') === 'danger' ? 'selected' : '' }}>
                                🚨 Nguy hiểm
                            </option>
                            <option value="system" {{ old('type') === 'system' ? 'selected' : '' }}>
                                ⚙️ Hệ thống
                            </option>
                        </select>
                    </div>

                    <!-- Recipient Type -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-people me-2"></i>Đối tượng nhận
                        </label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="recipient_type" 
                                                   value="single" id="singleRecipient" checked
                                                   onchange="toggleRecipientOptions()">
                                            <label class="form-check-label" for="singleRecipient">
                                                <i class="bi bi-person-fill d-block mb-2" style="font-size: 2rem;"></i>
                                                <strong>Một người dùng</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="recipient_type" 
                                                   value="role" id="roleRecipient"
                                                   {{ old('recipient_type') === 'role' ? 'checked' : '' }}
                                                   onchange="toggleRecipientOptions()">
                                            <label class="form-check-label" for="roleRecipient">
                                                <i class="bi bi-people-fill d-block mb-2" style="font-size: 2rem;"></i>
                                                <strong>Theo vai trò</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="recipient_type" 
                                                   value="all" id="allRecipients"
                                                   {{ old('recipient_type') === 'all' ? 'checked' : '' }}
                                                   onchange="toggleRecipientOptions()">
                                            <label class="form-check-label" for="allRecipients">
                                                <i class="bi bi-globe d-block mb-2" style="font-size: 2rem;"></i>
                                                <strong>Toàn bộ hệ thống</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Single User Selection -->
                    <div class="mb-4" id="singleUserSelection" style="display: none;">
                        <label for="user_id" class="form-label fw-semibold">
                            <i class="bi bi-person-check me-2"></i>Chọn người dùng
                        </label>
                        <select class="form-select form-select-lg" id="user_id" name="user_id">
                            <option value="">-- Chọn người dùng --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->display_name ?? $user->username }} 
                                    ({{ $user->username }}) - 
                                    {{ ucfirst($user->roles->first()->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-4" id="roleSelection" style="display: none;">
                        <label for="role_name" class="form-label fw-semibold">
                            <i class="bi bi-shield-check me-2"></i>Chọn vai trò
                        </label>
                        <select class="form-select form-select-lg" id="role_name" name="role_name">
                            <option value="">-- Chọn vai trò --</option>
                            <option value="student" {{ old('role_name') === 'student' ? 'selected' : '' }}>
                                Sinh viên
                            </option>
                            <option value="lecturer" {{ old('role_name') === 'lecturer' ? 'selected' : '' }}>
                                Giảng viên
                            </option>
                            <option value="admin" {{ old('role_name') === 'admin' ? 'selected' : '' }}>
                                Quản trị viên
                            </option>
                        </select>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex gap-2 justify-content-between">
                        <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Quay lại
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-send me-2"></i>Gửi thông báo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleRecipientOptions() {
    const recipientType = document.querySelector('input[name="recipient_type"]:checked')?.value;
    
    // Hide all options first
    document.getElementById('singleUserSelection').style.display = 'none';
    document.getElementById('roleSelection').style.display = 'none';
    
    // Show relevant option
    if (recipientType === 'single') {
        document.getElementById('singleUserSelection').style.display = 'block';
        document.getElementById('user_id').required = true;
        document.getElementById('role_name').required = false;
    } else if (recipientType === 'role') {
        document.getElementById('roleSelection').style.display = 'block';
        document.getElementById('user_id').required = false;
        document.getElementById('role_name').required = true;
    } else {
        document.getElementById('user_id').required = false;
        document.getElementById('role_name').required = false;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleRecipientOptions();
});
</script>

@endsection
