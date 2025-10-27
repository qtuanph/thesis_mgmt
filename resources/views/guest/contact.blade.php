@extends('layouts.layout')

@section('title', 'Liên hệ - CSE')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #cce0ff 0%, #e6f0ff 100%);
        min-height: 100vh;
    }

    .contact-header {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        color: white;
        padding: 3rem 0;
    }

    .info-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        height: 100%;
    }

    .contact-form {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }
</style>

<!-- Navbar - SỬ DỤNG COMPONENT CHUNG -->
@include('components.guest-navbar')

<!-- Header -->
<div class="contact-header">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            <i class="bi bi-envelope me-3"></i>LIÊN HỆ VỚI CHÚNG TÔI
        </h1>
        <p class="lead">Khoa Công nghệ Thông tin - Trường Đại học ABC</p>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        <!-- Contact Info -->
        <div class="col-lg-4">
            <div class="info-card mb-4">
                <div class="icon-box mb-3">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <h5 class="fw-bold">Địa chỉ</h5>
                <p class="text-muted mb-0">123 Đường ABC, Phường XYZ<br>Quận 1, TP. Hồ Chí Minh</p>
            </div>

            <div class="info-card mb-4">
                <div class="icon-box mb-3">
                    <i class="bi bi-telephone-fill"></i>
                </div>
                <h5 class="fw-bold">Điện thoại</h5>
                <p class="text-muted mb-0">
                    Văn phòng: 028-1234-5678<br>
                    Hotline: 0909-123-456
                </p>
            </div>

            <div class="info-card mb-4">
                <div class="icon-box mb-3">
                    <i class="bi bi-envelope-fill"></i>
                </div>
                <h5 class="fw-bold">Email</h5>
                <p class="text-muted mb-0">
                    cse@university.edu.vn<br>
                    support@university.edu.vn
                </p>
            </div>

            <div class="info-card">
                <div class="icon-box mb-3">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <h5 class="fw-bold">Giờ làm việc</h5>
                <p class="text-muted mb-0">
                    Thứ 2 - Thứ 6: 8:00 - 17:00<br>
                    Thứ 7: 8:00 - 12:00<br>
                    Chủ nhật: Nghỉ
                </p>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-8">
            <div class="contact-form">
                <h3 class="fw-bold mb-4">Gửi tin nhắn cho chúng tôi</h3>
                
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('guest.contact.submit') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Số điện thoại</label>
                            <input type="tel" name="phone" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Chủ đề</label>
                            <select name="subject" class="form-select">
                                <option value="general">Câu hỏi chung</option>
                                <option value="admission">Tuyển sinh</option>
                                <option value="thesis">Đồ án tốt nghiệp</option>
                                <option value="other">Khác</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Nội dung <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="6" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send me-2"></i>Gửi tin nhắn
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Map -->
            <div class="mt-4" style="border-radius: 15px; overflow: hidden;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.3193500103307!2d106.6834513!3d10.7896357!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDQ3JzIyLjciTiAxMDbCsDQxJzAwLjQiRQ!5e0!3m2!1svi!2s!4v1234567890" 
                        width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>

@endsection
