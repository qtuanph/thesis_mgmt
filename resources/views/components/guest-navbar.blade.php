{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\components\guest-navbar.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #003087;">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            &ensp;&ensp;<img src="{{ asset('img/logo.png') }}" alt="CSE Logo" class="me-2" style="height: 30px;">
            <span class="d-none d-md-inline"></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('home') ? 'active' : '' }}" 
                       href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>Trang Chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('guest.library') || request()->routeIs('guest.project.*') ? 'active' : '' }}" 
                       href="{{ route('guest.library') }}">
                        <i class="bi bi-book me-1"></i>Thư viện Đồ án
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('guest.contact') ? 'active' : '' }}" 
                       href="{{ route('guest.contact') }}">
                        <i class="bi bi-envelope me-1"></i>Liên Hệ
                    </a>
                </li>
            </ul>
            <div class="d-flex gap-2">
                @auth
                    {{-- Nếu đã đăng nhập - hiển thị thông tin user và link dashboard --}}
                    <span class="navbar-text text-white me-2 d-none d-md-inline">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ Auth::user()->display_name ?? Auth::user()->username }}
                    </span>
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                    <a href="{{ route('auth.logout') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                    </a>
                @else
                    {{-- Nếu chưa đăng nhập - hiển thị nút đăng nhập --}}
                    <a href="{{ route('auth.login') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
    /* Navbar styles để đồng bộ với Bootstrap và giữ responsive */
    .navbar {
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .navbar-toggler {
        border-color: rgba(255, 255, 255, 0.3);
    }

    .navbar-toggler:focus {
        box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
    }

    .navbar-brand {
        font-weight: 600;
        transition: opacity 0.3s ease;
    }

    .navbar-brand:hover {
        opacity: 0.8;
    }

    .navbar-nav .nav-link {
        transition: all 0.3s ease;
        border-radius: 6px;
        margin: 0 0.25rem;
    }

    .navbar-nav .nav-link:hover {
        background: rgba(255,255,255,0.1);
    }

    .navbar-nav .nav-link.active {
        background: rgba(255,255,255,0.2);
        font-weight: 600;
    }

    .btn-light {
        border: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-light:hover {
        background: #f8f9fa;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .btn-outline-light {
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-outline-light:hover {
        background: rgba(255,255,255,0.1);
        transform: translateY(-1px);
    }

    /* Mobile responsive */
    @media (max-width: 991px) {
        .navbar-nav {
            margin-top: 1rem;
        }
        
        .navbar-nav .nav-link {
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
        }
        
        .d-flex.gap-2 {
            margin-top: 1rem;
            flex-direction: column;
            width: 100%;
        }
        
        .d-flex.gap-2 .btn {
            width: 100%;
        }
    }
</style>