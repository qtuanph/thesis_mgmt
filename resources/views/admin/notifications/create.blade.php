@extends('layouts.admin_layout')

@section('page-title', 'Tạo thông báo mới - Admin')
@section('nav-notifications', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Tạo thông báo mới</h1>
            <div class="breadcrumb-text">Quản trị / Thông báo / Tạo mới</div>
        </div>
        <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-1"></i>Quay lại
        </a>
    </div>
    <div class="mt-3 text-muted fs-0875">Gửi thông báo đến người dùng trong hệ thống</div>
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
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-envelope me-2"></i>Thông tin thông báo</div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.notifications.store') }}">
                    @csrf

                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold">
                            <i class="bi bi-card-text me-2"></i>Tiêu đề thông báo
                        </label>
                        <input type="text" class="form-control" id="title" name="title" 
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
                        <select class="form-select" id="type" name="type" required>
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
                                <div class="border-soft rounded-2 p-3 h-100 text-center">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="recipient_type" 
                                                   value="single" id="singleRecipient" checked
                                                   onchange="toggleRecipientOptions()">
                                            <label class="form-check-label" for="singleRecipient">
                                                <i class="bi bi-person-fill d-block mb-2 icon-2rem"></i>
                                                <strong>Một người dùng</strong>
                                            </label>
                                        </div>
                                    </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border-soft rounded-2 p-3 h-100 text-center">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="recipient_type" 
                                                   value="role" id="roleRecipient"
                                                   {{ old('recipient_type') === 'role' ? 'checked' : '' }}
                                                   onchange="toggleRecipientOptions()">
                                            <label class="form-check-label" for="roleRecipient">
                                                <i class="bi bi-people-fill d-block mb-2 icon-2rem"></i>
                                                <strong>Theo vai trò</strong>
                                            </label>
                                        </div>
                                    </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border-soft rounded-2 p-3 h-100 text-center">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="recipient_type" 
                                                   value="all" id="allRecipients"
                                                   {{ old('recipient_type') === 'all' ? 'checked' : '' }}
                                                   onchange="toggleRecipientOptions()">
                                            <label class="form-check-label" for="allRecipients">
                                                <i class="bi bi-globe d-block mb-2 icon-2rem"></i>
                                                <strong>Toàn bộ hệ thống</strong>
                                            </label>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>

                    <!-- Single User Selection -->
                    <div class="mb-4 d-none" id="singleUserSelection">
                        <label for="user_id" class="form-label fw-semibold">
                            <i class="bi bi-person-check me-2"></i>Chọn người dùng
                        </label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="">-- Chọn người dùng --</option>
                            @foreach($users as $userOption)
                                <option value="{{ $userOption->id }}" {{ old('user_id') == $userOption->id ? 'selected' : '' }}>
                                    {{ $userOption->display_name ?? $userOption->username }} 
                                    ({{ $userOption->username }}) - 
                                    {{ ucfirst($userOption->roles->first()->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-4 d-none" id="roleSelection">
                        <label for="role_name" class="form-label fw-semibold">
                            <i class="bi bi-shield-check me-2"></i>Chọn vai trò
                        </label>
                        <select class="form-select" id="role_name" name="role_name">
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
                        <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary-clean">
                            <i class="bi bi-arrow-left me-2"></i>Quay lại
                        </a>
                        <button type="submit" class="btn btn-primary-clean">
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
    const single = document.getElementById('singleUserSelection');
    const role = document.getElementById('roleSelection');

    single.classList.add('d-none');
    role.classList.add('d-none');

    if (recipientType === 'single') {
        single.classList.remove('d-none');
        document.getElementById('user_id').required = true;
        document.getElementById('role_name').required = false;
    } else if (recipientType === 'role') {
        role.classList.remove('d-none');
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
