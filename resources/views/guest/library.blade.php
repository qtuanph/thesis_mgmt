@extends('layouts.layout')

@section('title', 'Thư viện Đồ án Công khai - CSE')

@section('content')

    <style>
        .library-header {
            background: #003087;
            color: #ffffff;
            padding: 2.5rem 0;
            margin-bottom: 2rem;
        }

        .project-card {
            border: 1px solid var(--bs-border-color);
            border-radius: 12px;
            transition: transform .18s ease, box-shadow .18s ease;
            height: 100%;
        }

        .project-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, .08);
        }

        .grade-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 6px 10px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--bs-border-color);
            font-weight: 600;
        }

        .filter-card {
            background: #fff;
            border: 1px solid var(--bs-border-color);
            border-radius: 12px;
        }

        .stats-card {
            background: #f5f8ff;
            color: #0b1b33;
            border: 1px solid var(--bs-border-color);
            border-radius: 12px;
            padding: 1.25rem;
            text-align: center;
        }

        .footer {
            background: #003087;
            color: #e9f2ff;
            padding: 2rem 0;
            margin-top: 3rem;
        }
    </style>

    <!-- Navbar - SỬ DỤNG COMPONENT CHUNG -->
    @include('components.guest-navbar')

    <!-- Header -->
    <div class="library-header">
        <div class="container text-center">
            <h1 class="display-6 fw-bold mb-2">
                <i class="bi bi-book me-2"></i>Thư viện đồ án công khai
            </h1>
            <p class="mb-0">Tham khảo các đồ án xuất sắc đã được chấm điểm và công khai</p>
        </div>
    </div>

    <div class="container mb-5">
        <!-- Statistics -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="mb-0">{{ $stats['total'] }}</h3>
                    <small>Tổng đồ án</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="mb-0">{{ $stats['excellent'] }}</h3>
                    <small>Điểm xuất sắc (≥9.0)</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="mb-0">{{ $stats['this_year'] }}</h3>
                    <small>Đồ án năm nay</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="mb-0">{{ $stats['downloads'] }}</h3>
                    <small>Lượt tải về</small>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card filter-card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Tìm theo tên đề tài, sinh viên...">
                    </div>
                    <div class="col-md-2">
                        <select name="year" class="form-select">
                            <option value="">Tất cả năm</option>
                            @foreach($years as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="min_grade" class="form-select">
                            <option value="">Tất cả điểm</option>
                            <option value="9" {{ request('min_grade') == '9' ? 'selected' : '' }}>≥ 9.0</option>
                            <option value="8" {{ request('min_grade') == '8' ? 'selected' : '' }}>≥ 8.0</option>
                            <option value="7" {{ request('min_grade') == '7' ? 'selected' : '' }}>≥ 7.0</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort" class="form-select">
                            <option value="newest">Mới nhất</option>
                            <option value="grade_high" {{ request('sort') == 'grade_high' ? 'selected' : '' }}>Điểm cao
                            </option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Phổ biến</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary-clean w-100">
                            <i class="bi bi-search"></i> Tìm kiếm
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Projects Grid -->
        @if($projects->count() > 0)
            <div class="row g-4">
                @foreach($projects as $project)
                    <div class="col-lg-4 col-md-6">
                        <div class="card project-card">
                            <div class="card-body p-4 position-relative">
                                <!-- Grade Badge -->
                                <div class="grade-badge text-{{ $project->grade_color }}">
                                    <i class="bi bi-star-fill me-1"></i>{{ $project->final_grade }}/10
                                </div>

                                <!-- Project Info -->
                                <h5 class="card-title text-primary fw-bold mb-3" style="min-height: 60px;">
                                    {{ Str::limit($project->title, 70) }}
                                </h5>

                                <div class="mb-3">
                                    <small class="text-muted d-block">
                                        <i class="bi bi-person me-1"></i>{{ $project->student_name }}
                                    </small>
                                    <small class="text-muted d-block">
                                        <i class="bi bi-person-video2 me-1"></i>{{ $project->supervisor1_name }}
                                    </small>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar me-1"></i>{{ $project->year }}
                                        @if($project->major)
                                            • {{ $project->major }}
                                        @endif
                                    </small>
                                </div>

                                <p class="card-text text-muted small" style="min-height: 60px;">
                                    {{ Str::limit($project->description, 120) }}
                                </p>

                                <!-- Stats -->
                                <div class="d-flex justify-content-between text-muted small mb-3">
                                    <span><i class="bi bi-eye me-1"></i>{{ $project->views_count }}</span>
                                    <span><i class="bi bi-download me-1"></i>{{ $project->downloads_count }}</span>
                                </div>

                                <!-- Actions -->
                                <a href="{{ route('guest.project.detail', $project->id) }}" class="btn btn-secondary-clean w-100">
                                    <i class="bi bi-eye me-1"></i>Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $projects->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">Không tìm thấy đồ án nào</h4>
                <p class="text-muted">Thử thay đổi từ khóa tìm kiếm hoặc bộ lọc</p>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="container text-center">
            <p class="mb-1"><strong>Thư viện đồ án công khai</strong></p>
            <p class="small mb-0">Liên hệ: vpkcntt@tlu.edu.vn • 175 Tây Sơn, Đống Đa, Hà Nội</p>
        </div>
    </div>

@endsection