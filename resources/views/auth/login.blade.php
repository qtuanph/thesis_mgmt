@extends('layouts.layout')

@section('title', 'Đăng nhập - Hệ thống Quản lý Đồ án')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #cce0ff 0%, #e6f0ff 100%);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .login-container {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        max-width: 450px;
        width: 100%;
        margin: 0 1rem;
    }

    .login-header {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        padding: 2rem;
        text-align: center;
        color: white;
    }

    .login-header h2 {
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .login-body {
        padding: 2rem;
    }

    .form-label {
        font-weight: 600;
        color: #003087;
        margin-bottom: 0.5rem;
    }

    .form-control {
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #003087;
        box-shadow: 0 0 0 0.2rem rgba(0, 48, 135, 0.15);
    }

    .btn-login {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        border: none;
        border-radius: 10px;
        padding: 0.75rem;
        font-weight: 600;
        color: white;
        width: 100%;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 48, 135, 0.3);
        color: white;
    }

    .footer-text {
        text-align: center;
        padding: 2rem 0;
        color: #6c757d;
    }
</style>

<!-- Navbar - SỬ DỤNG COMPONENT CHUNG -->
@include('components.guest-navbar')

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <img src="{{ asset('img/logo.png') }}" alt="CSE Logo" style="height: 60px; margin-bottom: 1rem;">
            <h2>Đăng nhập</h2>
            <p class="mb-0">Hệ thống Quản lý Đồ án Tốt nghiệp</p>
        </div>

        <div class="login-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->has('login'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first('login') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->has('role'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first('role') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('auth.login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label">
                        <i class="bi bi-person me-1"></i>Tên đăng nhập
                    </label>
                    <input type="text" 
                           class="form-control @error('username') is-invalid @enderror" 
                           id="username" 
                           name="username" 
                           value="{{ old('username') }}"
                           placeholder="Nhập tên đăng nhập hoặc mã số" 
                           required 
                           autofocus>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock me-1"></i>Mật khẩu
                    </label>
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="Nhập mật khẩu" 
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
                </button>

                <div class="text-center mt-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Liên hệ admin nếu quên mật khẩu
                    </small>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="footer-text">
    <small>© 2025 Hệ thống Quản lý Đồ án Tốt nghiệp - Khoa Công nghệ Thông tin</small>
</div>

@endsection