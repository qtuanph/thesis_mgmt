@extends('layouts.layout')

@section('title', 'Đăng nhập - CSE')

@section('content')

<!-- Navbar - Giữ nguyên như trang chủ -->
<nav class="navbar navbar-expand-lg" style="background-color: #003087;">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            &ensp;&ensp;<img src="{{ asset('img/logo.png') }}" alt="CSE Logo" class="me-2" style="height: 30px;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link text-white" href="#">Trang Chủ</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Tìm Tìm</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Liên Hệ</a></li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Force navbar to exact same height as homepage */
    .navbar {
        min-height: auto !important;
        height: auto !important;
        padding-top: 0.75rem !important; /* Tăng từ 0.5rem lên 0.75rem */
        padding-bottom: 0.75rem !important; /* Tăng từ 0.5rem lên 0.75rem */
    }

    /* Hamburger menu icon màu trắng */
    .navbar-toggler {
        border: 1px solid rgba(255, 255, 255, 0.3) !important;
        padding: 0.25rem 0.5rem !important;
    }

    .navbar-toggler:focus {
        box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25) !important;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }

    .navbar-brand {
        padding-top: 0.3125rem !important;
        padding-bottom: 0.3125rem !important;
        margin-right: 1rem !important;
        font-size: 1.25rem !important;
        line-height: inherit !important;
    }

    .navbar-nav .nav-link {
        padding-right: 0.5rem !important;
        padding-left: 0.5rem !important;
        padding-top: 0.5rem !important;
        padding-bottom: 0.5rem !important;
    }

    .main-content {
        background: linear-gradient(135deg, #cce0ff 0%, #e6f0ff 100%);
        min-height: 100vh; /* Tạm thời bỏ tính toán chiều cao navbar */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding-top: 0; /* Không cần padding top */
    }

    .login-container {
        min-height: 100vh; /* Tạm thời full height để test */
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 48, 135, 0.15);
        overflow: hidden;
        max-width: 680px; /* Giảm từ 750px xuống 680px */
        width: 100%;
        margin: 0 auto;
    }

    .login-left {
        background: linear-gradient(135deg, #003087 0%, #0047b3 50%, #005ce6 100%);
        padding: 45px 30px; /* Giảm từ 60px 40px xuống 45px 30px */
        color: white;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .login-right {
        padding: 45px 30px; /* Giảm từ 60px 40px xuống 45px 30px */
    }

    .logo {
        width: 70px; /* Giảm từ 80px xuống 70px */
        height: 70px;
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px auto; /* Giảm margin bottom từ 30px xuống 20px */
        padding: 12px; /* Giảm từ 15px xuống 12px */
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        border: 3px solid rgba(255,255,255,0.3);
    }

    .logo img {
        width: 100%;
        height: auto;
        object-fit: contain;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 15px;
        padding: 12px 18px;
        font-size: 16px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); /* Smooth transition */
        background: #f8f9fa;
        transform: scale(1); /* Base scale for animation */
    }

    .form-control:focus {
        border-color: #003087;
        box-shadow: 0 0 0 0.2rem rgba(0, 48, 135, 0.15);
        background: white;
        outline: none; /* Remove default outline */
    }

    .form-label {
        color: #003087;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .btn-login {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        border: none;
        border-radius: 15px;
        padding: 15px 30px;
        font-size: 16px;
        font-weight: 600;
        color: white;
        width: 100%;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 48, 135, 0.3);
        background: linear-gradient(135deg, #0047b3 0%, #005ce6 100%);
    }

    .welcome-text {
        font-size: 2.2rem; /* Giảm từ 2.5rem xuống 2.2rem */
        font-weight: bold;
        margin-bottom: 15px; /* Giảm từ 20px xuống 15px */
        text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }

    .welcome-subtitle {
        font-size: 1rem; /* Giảm từ 1.1rem xuống 1rem */
        opacity: 0.9;
        line-height: 1.5; /* Giảm từ 1.6 xuống 1.5 */
    }

    .form-title {
        color: #003087;
        font-size: 1.8rem; /* Giảm từ 2rem xuống 1.8rem */
        font-weight: bold;
        margin-bottom: 8px; /* Giảm từ 10px xuống 8px */
        text-align: center;
    }

    .form-subtitle {
        color: #6c757d;
        text-align: center;
        margin-bottom: 25px; /* Giảm từ 30px xuống 25px */
    }

    .mb-4 {
        margin-bottom: 1.2rem !important;
    }

    .back-home {
        color: white;
        text-decoration: none;
        font-size: 14px;
        opacity: 0.8;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
    }

    .back-home:hover {
        color: white;
        opacity: 1;
        text-decoration: underline;
    }

    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        pointer-events: none;
    }

    .floating-shapes::before,
    .floating-shapes::after {
        content: '';
        position: absolute;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    .floating-shapes::before {
        top: 10%;
        left: -50px;
        animation-delay: 0s;
    }

    .floating-shapes::after {
        bottom: 10%;
        right: -50px;
        animation-delay: 3s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    /* Mobile specific styles */
    @media (max-width: 991.98px) {
        /* Giảm padding navbar mobile */
        .navbar {
            padding-top: 0.5rem !important;
            padding-bottom: 0.5rem !important;
        }
        
        .login-card {
            margin: 15px 10px; /* Giảm margin */
            flex-direction: column;
        }
        
        /* Hide the welcome section on mobile, show only form */
        .login-left {
            display: none;
        }
        
        .login-right {
            padding: 30px 25px; /* Giảm padding mobile */
            order: 1;
        }
        
        .form-title {
            font-size: 1.6rem; /* Giảm font size */
        }

        /* Larger navbar logo for mobile */
        .navbar-brand img {
            height: 40px !important; /* Giảm từ 50px xuống 40px */
        }

        .form-control {
            padding: 12px 16px; /* Giảm padding */
            font-size: 16px;
        }

        .btn-login {
            padding: 15px 25px; /* Giảm padding */
            font-size: 16px; /* Giảm font size */
        }
    }

    @media (max-width: 576px) {
        /* Navbar mobile nhỏ padding còn nhỏ hơn */
        .navbar {
            padding-top: 0.4rem !important;
            padding-bottom: 0.4rem !important;
        }
        
        .login-container {
            padding: 10px 5px; /* Giảm padding container */
        }
        
        .login-right {
            padding: 25px 15px; /* Giảm padding */
        }
        
        .form-title {
            font-size: 1.4rem; /* Giảm font size */
        }

        /* Navbar logo mobile nhỏ */
        .navbar-brand img {
            height: 35px !important; /* Giảm từ 60px xuống 35px */
        }

        .login-card {
            border-radius: 12px; /* Giảm border radius */
            margin: 5px;
        }

        .form-control {
            border-radius: 10px; /* Giảm border radius */
            padding: 14px 16px;
            font-size: 16px;
        }

        .btn-login {
            border-radius: 10px; /* Giảm border radius */
            padding: 16px 20px; /* Giảm padding */
            font-size: 16px;
        }

        .mb-4 {
            margin-bottom: 1.2rem !important; /* Giảm spacing */
        }

        .form-subtitle {
            margin-bottom: 25px; /* Giảm margin */
        }
    }
</style>

<!-- Auto scroll script to hide navbar by default -->
<script>
    window.addEventListener('load', function() {
        // Wait a bit for page to fully render
        setTimeout(() => {
            window.scrollTo({
                top: 80, // Cuộn xuống 80px để ẩn navbar
                behavior: 'smooth' // Smooth scroll animation
            });
        }, 200); // Delay 200ms để page load xong
    });

    // Auto scroll when focus on input fields
    document.addEventListener('DOMContentLoaded', function() {
        const inputFields = document.querySelectorAll('.form-control');
        
        inputFields.forEach(input => {
            input.addEventListener('focus', function() {
                // Cuộn xuống thêm để focus hoàn toàn vào form
                const scrollTarget = window.innerWidth <= 576 ? 120 : 100; // Mobile scroll nhiều hơn
                
                setTimeout(() => {
                    window.scrollTo({
                        top: scrollTarget,
                        behavior: 'smooth'
                    });
                }, 100); // Delay nhỏ để tự nhiên hơn
            });

            // Thêm hiệu ứng focus đẹp
            input.addEventListener('focus', function() {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 8px 25px rgba(0, 48, 135, 0.15)';
            });

            input.addEventListener('blur', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = '';
            });
        });

        // Auto scroll khi click vào button login
        const loginBtn = document.querySelector('.btn-login');
        if (loginBtn) {
            loginBtn.addEventListener('click', function() {
                // Scroll nhẹ để focus vào button
                setTimeout(() => {
                    window.scrollTo({
                        top: window.innerWidth <= 576 ? 150 : 120,
                        behavior: 'smooth'
                    });
                }, 50);
            });
        }
    });
</script>

<div class="main-content">
    <div class="login-container">
        <div class="login-card row g-0">
            <!-- Left Side - Welcome -->
            <div class="col-lg-6 login-left">
                <div class="floating-shapes"></div>
                <div class="position-relative">
                    <div class="logo">
                        <img src="{{ asset('img/logo.png') }}" alt="CSE Logo">
                    </div>
                    <div class="welcome-text">Chào mừng!</div>
                    <div class="welcome-subtitle">
                        Đăng nhập vào Hệ thống Quản lý Đồ án Tốt nghiệp để bắt đầu hành trình học tập của bạn.
                    </div>
                    <a href="/" class="back-home">
                        ← Quay lại trang chủ
                    </a>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="col-lg-6 login-right">
                <div class="form-title">Đăng nhập</div>
                <div class="form-subtitle">Nhập thông tin để truy cập hệ thống</div>

                <form method="POST" action="{{ route('auth.login.submit') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="username" class="form-label">Tên đăng nhập</label>
                        <input type="text" 
                               class="form-control" 
                               id="username" 
                               name="username" 
                               placeholder="Nhập tên đăng nhập"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               placeholder="Nhập mật khẩu"
                               required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember">
                            <label class="form-check-label" for="remember" style="color: #6c757d; font-size: 14px;">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>
                        <a href="#" style="color: #003087; text-decoration: none; font-size: 14px;">
                            Quên mật khẩu?
                        </a>
                    </div>

                    <button type="submit" class="btn btn-login">
                        Đăng nhập
                    </button>

                    <div class="text-center mt-4">
                        <small class="text-muted">
                            Chưa có tài khoản? <a href="#" style="color: #003087; text-decoration: none;">Liên hệ quản trị viên</a>
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection