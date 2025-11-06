@extends('layouts.layout')

@section('title', 'Hệ thống Quản lý Đồ án Tốt nghiệp - CSE')

@section('content')

@include('components.guest-navbar')

<style>
        /* Landing styles - clean, ownable, minimal custom CSS */
        .hero {
            /* Ocean blue tone hero */
            background: linear-gradient(160deg, #0d6efd 0%, #0b5ed7 50%, #0a58ca 100%);
            color: #fff;
        }
        .hero-illus {
                width: 100%;
                max-width: 520px;
        }
        .cta-rounded { border-radius: 999px; }
        .feature-card { transition: transform .18s ease, box-shadow .18s ease; }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(0,0,0,.08); }
        .stat-pill { border-radius: 14px; background: rgba(255,255,255,0.14); color: #fff; }
        .steps .step { border-left: 3px solid var(--bs-primary); padding-left: 1rem; }
        .landing-footer { background: #003087; color: #e9f2ff; }
        .landing-footer a { color: #ffffff; text-decoration: none; }
        .bi-check-circle-fill { color: var(--bs-success); }
        .bi-safe-fill { color: var(--bs-info); }
        .bi-speedometer2 { color: var(--bs-primary); }
</style>

<!-- Hero -->
<section class="hero py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                @auth
                            <span class="badge bg-light text-primary mb-3">Xin chào</span>
                            <h1 class="display-5 fw-bold mb-3 text-white">Chào mừng trở lại, {{ Auth::user()->display_name ?? Auth::user()->username }}</h1>
                            <p class="lead mb-4 opacity-75">Tiếp tục theo dõi tiến độ, nộp bài và nhận phản hồi ngay trong bảng điều khiển.</p>
                            <a href="{{ route('dashboard') }}" class="btn btn-light cta-rounded px-4 py-2 me-2 text-primary fw-semibold">Vào Dashboard</a>
                            <a href="{{ route('guest.library') }}" class="btn btn-outline-light cta-rounded px-4 py-2">Xem thư viện đồ án</a>
                @else
                            <span class="badge bg-light text-primary mb-3">Hệ thống quản lý đồ án</span>
                            <h1 class="display-5 fw-bold mb-3 text-white">Theo dõi đồ án tốt nghiệp đơn giản và hiện đại</h1>
                            <p class="lead mb-4 opacity-75">Quản lý đợt, nộp bài, phản hồi – tất cả trong một nền tảng thân thiện cho sinh viên và giảng viên.</p>
                            <a href="{{ route('auth.login') }}" class="btn btn-light cta-rounded px-4 py-2 me-2 text-primary fw-semibold">Bắt đầu ngay</a>
                            <a href="{{ route('guest.library') }}" class="btn btn-outline-light cta-rounded px-4 py-2">Khám phá thư viện</a>
                @endauth

                <!-- Quick stats -->
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <div class="stat-pill px-3 py-2 d-flex align-items-center gap-2"><i class="bi bi-speedometer2"></i><span>Quy trình rõ ràng</span></div>
                            <div class="stat-pill px-3 py-2 d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i><span>Nộp bài gọn nhẹ</span></div>
                            <div class="stat-pill px-3 py-2 d-flex align-items-center gap-2"><i class="bi bi-safe-fill"></i><span>Dữ liệu an toàn</span></div>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <!-- Simple illustration built with icons/shapes (no external images) -->
                <svg class="hero-illus" viewBox="0 0 600 420" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="40" y="40" width="520" height="320" rx="18" fill="#ffffff" stroke="#e6eef7"/>
                    <rect x="70" y="80" width="200" height="12" rx="6" fill="#dbe8ff"/>
                    <rect x="70" y="106" width="140" height="10" rx="5" fill="#eef4ff"/>
                    <rect x="70" y="150" width="460" height="14" rx="7" fill="#eaf2ff"/>
                    <rect x="70" y="184" width="380" height="14" rx="7" fill="#eaf2ff"/>
                    <rect x="70" y="218" width="420" height="14" rx="7" fill="#eaf2ff"/>
                    <circle cx="520" cy="90" r="8" fill="#d1e3ff"/>
                    <circle cx="540" cy="90" r="8" fill="#d1e3ff"/>
                    <circle cx="560" cy="90" r="8" fill="#d1e3ff"/>
                    <rect x="70" y="270" width="200" height="40" rx="10" fill="#0d6efd" opacity=".12"/>
                    <rect x="290" y="270" width="180" height="40" rx="10" fill="#6c757d" opacity=".12"/>
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge bg-secondary-subtle text-secondary">Tính năng nổi bật</span>
            <h2 class="fw-bold mt-2">Tất cả công cụ bạn cần</h2>
            <p class="text-muted">Tập trung vào kết quả – chúng tôi lo phần còn lại.</p>
        </div>
        <div class="row g-3 ">
            <div class="col-md-4">
                <div class="card-clean feature-card h-100 p-3">
                    <div class="card-body">
                        <div class="icon-3rem text-primary mb-2"><i class="bi bi-diagram-3"></i></div>
                        <h5 class="fw-semibold">Quản lý đợt & mốc</h5>
                        <p class="text-muted">Mốc thời gian rõ ràng, tự động nhắc hạn, hiển thị tiến độ theo thời gian.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-clean feature-card h-100 p-3">
                    <div class="card-body">
                        <div class="icon-3rem text-success mb-2"><i class="bi bi-upload"></i></div>
                        <h5 class="fw-semibold">Nộp bài nhanh</h5>
                        <p class="text-muted">Kéo thả tệp, lưu lịch sử, theo dõi phản hồi – đơn giản và gọn gàng.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-clean feature-card h-100 p-3">
                    <div class="card-body">
                        <div class="icon-3rem text-info mb-2"><i class="bi bi-bell"></i></div>
                        <h5 class="fw-semibold">Thông báo tức thời</h5>
                        <p class="text-muted">Không bỏ lỡ thông tin quan trọng từ khoa và giảng viên.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Steps -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">Bắt đầu trong 3 bước</h3>
                <div class="steps">
                    <div class="step mb-3">
                        <h6 class="fw-semibold mb-1">1. Đăng nhập tài khoản</h6>
                        <p class="text-muted mb-0">Sử dụng tài khoản được cấp để truy cập hệ thống.</p>
                    </div>
                    <div class="step mb-3">
                        <h6 class="fw-semibold mb-1">2. Chọn đợt và đề tài</h6>
                        <p class="text-muted mb-0">Đăng ký đợt đồ án, nộp đề cương và nhận GV hướng dẫn.</p>
                    </div>
                    <div class="step">
                        <h6 class="fw-semibold mb-1">3. Theo dõi và nộp bài</h6>
                        <p class="text-muted mb-0">Nộp báo cáo đúng hạn và nhận phản hồi tức thì.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-clean">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-3rem text-primary"><i class="bi bi-collection"></i></div>
                        <div>
                            <div class="fw-semibold">Thư viện đồ án công khai</div>
                            <div class="text-muted">Khám phá các đồ án xuất sắc đã được chấm điểm và công khai.</div>
                        </div>
                        <div class="ms-auto">
                            <a href="{{ route('guest.library') }}" class="btn btn-secondary-clean">Xem ngay</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="landing-footer pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <h5 class="fw-bold text-white">Quản lý Đồ án Tốt nghiệp</h5>
                <p class="mb-2">Nền tảng thống nhất cho sinh viên và giảng viên.</p>
                <small>© 2025 Khoa CNTT</small>
            </div>
            <div class="col-md-6 text-md-end">
                <div>Liên hệ: <a href="mailto:vpkcntt@tlu.edu.vn">vpkcntt@tlu.edu.vn</a></div>
                <div>Địa chỉ: 175 Tây Sơn, Đống Đa, Hà Nội</div>
            </div>
        </div>
    </div>
</footer>

@endsection
