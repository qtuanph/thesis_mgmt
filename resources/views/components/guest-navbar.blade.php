{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\components\guest-navbar.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('img/logo.png') }}" alt="CSE Logo" style="height: 32px;">
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" 
                       href="{{ route('home') }}">
                        Trang Chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guest.library') || request()->routeIs('guest.project.*') ? 'active' : '' }}" 
                       href="{{ route('guest.library') }}">
                        Thư viện Đồ án
                    </a>
                </li>
            </ul>
            
            <div class="d-flex gap-2 align-items-center">
                @auth
                    <span class="navbar-text text-white me-2 d-none d-md-inline">
                        {{ Auth::user()->display_name ?? Auth::user()->username }}
                    </span>
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm px-3">
                        Dashboard
                    </a>
                    <a href="{{ route('auth.logout') }}" class="btn btn-outline-light btn-sm px-3">
                        Đăng xuất
                    </a>
                @else
                    <a href="{{ route('auth.login') }}" class="btn btn-outline-light btn-sm px-4">
                        Đăng nhập
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
    /* Navbar màu xanh đẹp với shadow nhẹ */
    .navbar.bg-primary {
        background-color: #003087 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
    }
    
    /* Nav links clean */
    .navbar-nav .nav-link {
        color: rgba(255,255,255,0.9);
        padding: 0.5rem 1rem;
        font-weight: 500;
    }
    
    .navbar-nav .nav-link:hover {
        color: #fff;
    }
    
    .navbar-nav .nav-link.active {
        color: #fff;
        font-weight: 600;
    }
    
    /* Buttons đẹp hơn */
    .btn-outline-light {
        border-width: 2px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-outline-light:hover {
        background-color: #fff;
        color: #003087;
    }
    
    .btn-light {
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-light:hover {
        background-color: #f8f9fa;
    }
    
    /* Mobile responsive */
    @media (max-width: 991px) {
        .d-flex.gap-2 {
            margin-top: 1rem;
            flex-direction: column;
        }
        
        .d-flex.gap-2 .btn {
            width: 100%;
        }
    }
</style>