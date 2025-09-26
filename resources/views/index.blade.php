@extends('layouts.layout')

@section('title', 'Trang chủ - CSE')

@section('content')

<!-- Navbar -->
<nav class="navbar navbar-expand-lg" style="background-color: #003087;">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            &ensp;&ensp;<img src="{{ asset('img/logo.png') }}" alt="CSE Logo" class="me-2" style="height: 30px;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active text-white" href="{{ route('home') }}">Trang Chủ</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Tin tức</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Liên Hệ</a></li>
            </ul>
            <div class="d-flex">
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false" style="font-size: 1.5rem; padding: 0.5rem;">
                        <i class="bi bi-person-circle"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @auth
                            {{-- User đã đăng nhập --}}
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a></li>
                            @php
                                $role = session('role') ?? Auth::user()->roles()->first()?->name;
                            @endphp
                            @if($role === 'student')
                                <li><a class="dropdown-item" href="{{ route('student.profile') }}">
                                    <i class="bi bi-person me-2"></i>Thông tin cá nhân
                                </a></li>
                            @elseif($role === 'lecturer')
                                <li><a class="dropdown-item" href="{{ route('lecturer.profile') }}">
                                    <i class="bi bi-person me-2"></i>Thông tin cá nhân
                                </a></li>
                            @elseif($role === 'admin')
                                <li><a class="dropdown-item" href="{{ route('admin.profile') }}">
                                    <i class="bi bi-person me-2"></i>Thông tin cá nhân
                                </a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('auth.change-password') }}">
                                <i class="bi bi-key me-2"></i>Đổi mật khẩu
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('auth.logout') }}" method="POST" class="d-inline w-100">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                                    </button>
                                </form>
                            </li>
                        @else
                            {{-- User chưa đăng nhập --}}
                            <li><a class="dropdown-item" href="{{ route('auth.login') }}">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
                            </a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="text-center py-5" style="background-color: #0047b3; color: white;">
    <div class="container">
        <img src="{{ asset('img/logo.png') }}" alt="CSE Logo" class="mb-4" style="height: 100px;">
        
        @auth
            {{-- Hiển thị cho user đã đăng nhập --}}
            <h1 class="display-4 fw-bold mb-3 text-shadow">
                Chào mừng trở lại, {{ Auth::user()->display_name ?? Auth::user()->username }}!
            </h1>
            <p class="lead mb-4">Bạn đã đăng nhập thành công. Hãy truy cập dashboard để tiếp tục công việc.</p>
            <a href="{{ route('dashboard') }}" 
               class="btn btn-light text-primary fw-bold px-4 py-2 shadow-sm"
               style="border-radius: 50px; transition: transform 0.2s;"
               onmouseover="this.style.transform='scale(1.05)'" 
               onmouseout="this.style.transform='scale(1)'">Vào Dashboard</a>
        @else
            {{-- Hiển thị cho guest --}}
            <h1 class="display-4 fw-bold mb-3 text-shadow">Chào mừng đến với Hệ thống Quản lý Đồ án Tốt nghiệp</h1>
            <p class="lead mb-4">Nền tảng hỗ trợ sinh viên và giảng viên quản trị, theo dõi tiến độ đồ án hiệu quả.</p>
            <a href="{{ route('auth.login') }}" 
               class="btn btn-light text-primary fw-bold px-4 py-2 shadow-sm"
               style="border-radius: 50px; transition: transform 0.2s;"
               onmouseover="this.style.transform='scale(1.05)'" 
               onmouseout="this.style.transform='scale(1)'">Bắt đầu ngay</a>
        @endauth
    </div>
</section>

<style>
.text-shadow { text-shadow: 1px 1px 3px rgba(0,0,0,0.3); }

/* Card hover effect */
.hover-card:hover { transform: translateY(-5px); box-shadow: 0 12px 25px rgba(0,0,0,0.15)!important; }
</style>

<!-- Giới thiệu Section -->
<section class="py-5" style="background-color: #cce0ff;">
    <div class="container text-center mb-5">
        <h2 class="fw-bold mb-3" style="color:#003087;">Giới thiệu</h2>
        <p style="max-width: 700px; margin: 0 auto; color:#003087;">
            Hệ thống giúp kết nối sinh viên với giảng viên hướng dẫn, hỗ trợ đăng ký đề tài, quản lý tiến độ, và cập nhật thông báo quan trọng. Giao diện thân thiện, dễ sử dụng.
        </p>
    </div>

    <!-- Tính năng nổi bật -->
    <div class="container">
        <h2 class="fw-bold mb-4 text-center" style="color:#003087;">Tính năng nổi bật</h2>
        <div class="row justify-content-center g-4">
            @foreach([
                ['icon'=>'📋','title'=>'Quản lý đề tài','desc'=>'Dễ dàng đăng ký, cập nhật và theo dõi tiến độ các đề tài đồ án tốt nghiệp.'],
                ['icon'=>'👨‍🏫','title'=>'Kết nối giảng viên','desc'=>'Tìm kiếm, liên hệ và nhận hướng dẫn từ các giảng viên chuyên môn.'],
                ['icon'=>'🔔','title'=>'Thông báo nhanh chóng','desc'=>'Cập nhật thông báo, lịch trình và các mốc quan trọng kịp thời.']
            ] as $feature)
            <div class="col-12 col-md-3 col-lg-3 d-flex justify-content-center">
                <div class="card p-3 shadow-sm border-0 rounded-4 hover-card text-center" style="width: 100%; max-width: 300px; max-height: 220px; background:white;">
                    <div class="fs-1 mb-3">{{ $feature['icon'] }}</div>
                    <h5 class="fw-bold mb-2">{{ $feature['title'] }}</h5>
                    <p>{{ $feature['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-5 text-white" style="background: linear-gradient(to right, #003087, #005ce6);">
    <div class="container">
        <div class="row mb-3">
            <div class="col-md-6">
                <h5 class="fw-bold">Quản lý đồ án tốt nghiệp</h5>
                <p>Website hỗ trợ sinh viên, giảng viên quản lý tiến độ đề tài một cách hiệu quả.</p>
            </div>
            <div class="col-md-6">
                <h5 class="fw-bold">Liên hệ</h5>
                <p>Địa chỉ: Số 1 Võ Văn Ngân, TP. Thủ Đức, TP. HCM<br>Email: dhspkt@ute.udn.vn<br>Điện thoại: (028) 3822257</p>
            </div>
        </div>
        <hr style="border-color: rgba(255,255,255,0.2);">
        <div class="text-center mt-3">
            <small>© 2025 Hệ thống Quản lý Đồ án Tốt nghiệp - UTE</small>
        </div>
    </div>
</footer>

@endsection
