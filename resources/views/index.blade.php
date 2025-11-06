@extends('layouts.layout')

@section('title', 'Hệ thống Quản lý Đồ án Tốt nghiệp - CSE')

@section('content')

<style>
.text-shadow { text-shadow: 1px 1px 3px rgba(0,0,0,0.3); }

/* Card hover effect */
.hover-card:hover { transform: translateY(-5px); box-shadow: 0 12px 25px rgba(0,0,0,0.15)!important; }
</style>

<!-- Navbar - SỬ DỤNG COMPONENT -->
@include('components.guest-navbar')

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
                <p>Địa chỉ: Số 175 Tây Sơn, Phường Kim Liên, Hà Nội<br>Email: vpkcntt@tlu.edu.vn<br>Điện thoại: 077 626 5918</p>
            </div>
        </div>
        <hr style="border-color: rgba(255,255,255,0.2);">
        <div class="text-center mt-3">
            <small>© 2025 Hệ thống Quản lý Đồ án Tốt nghiệp - TLU</small>
        </div>
    </div>
</footer>

@endsection
