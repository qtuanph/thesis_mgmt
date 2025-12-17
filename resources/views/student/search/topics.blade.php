@extends('layouts.student_layout')

@section('page-title', 'Tìm kiếm đồ án công khai')
@section('nav-topics', 'active')

@section('dashboard-content')

    <div class="page-header">
        <h1><i class="bi bi-search me-2"></i>Thư viện đồ án công khai</h1>
        <p class="text-muted mb-0">Tìm kiếm và tham khảo các đồ án tốt nghiệp xuất sắc</p>
        <hr>
    </div>

    <!-- Filters -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <i class="bi bi-funnel me-2"></i>Bộ lọc
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                        placeholder="Tìm kiếm đề tài, sinh viên, GVHD...">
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
                    <select name="major" class="form-select">
                        <option value="">Ngành học</option>
                        @foreach($majors as $mj)
                            <option value="{{ $mj }}" {{ request('major') == $mj ? 'selected' : '' }}>
                                {{ $mj }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="min_grade" class="form-select">
                        <option value="">Điểm số</option>
                        <option value="9" {{ request('min_grade') == '9' ? 'selected' : '' }}>≥ 9.0</option>
                        <option value="8" {{ request('min_grade') == '8' ? 'selected' : '' }}>≥ 8.0</option>
                        <option value="7" {{ request('min_grade') == '7' ? 'selected' : '' }}>≥ 7.0</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="grade_high" {{ request('sort') == 'grade_high' ? 'selected' : '' }}>Điểm cao</option>
                        <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Tên đề tài</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary-clean w-100">
                        <i class="bi bi-search"></i> Tìm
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
                    <div class="card-clean h-100">
                        <div class="card-header-clean d-flex align-items-center justify-content-between">
                            <div class="me-2">{{ Str::limit($project->title, 60) }}</div>
                            <span class="badge bg-{{ $project->grade_color }}">{{ $project->final_grade }}/10</span>
                        </div>
                        <div class="card-body p-4">

                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="bi bi-person me-1"></i>{{ $project->student_name }}
                                </small><br>
                                <small class="text-muted">
                                    <i class="bi bi-person-video2 me-1"></i>{{ $project->supervisor1_name }}
                                    @if($project->supervisor2_name)
                                        , {{ $project->supervisor2_name }}
                                    @endif
                                </small><br>
                                <small class="text-muted">
                                    <i class="bi bi-calendar me-1"></i>{{ $project->year }}
                                    @if($project->major)
                                        • {{ $project->major }}
                                    @endif
                                </small>
                            </div>

                            <p class="card-text text-muted small">
                                {{ Str::limit($project->description, 120) }}
                            </p>

                            <!-- Stats -->
                            <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                                <span><i class="bi bi-eye me-1"></i>{{ $project->views_count }} lượt xem</span>
                                <span><i class="bi bi-download me-1"></i>{{ $project->downloads_count }} tải về</span>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex gap-2">
                                <a href="{{ route('student.search.topic-detail', $project->id) }}"
                                    class="btn btn-secondary-clean btn-sm flex-fill">
                                    <i class="bi bi-eye me-1"></i> Xem chi tiết
                                </a>
                                @if($project->file_path)
                                    <a href="{{ route('student.search.download', $project->id) }}"
                                        class="btn btn-secondary-clean btn-sm">
                                        <i class="bi bi-download"></i>
                                    </a>
                                @endif
                            </div>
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
        <!-- Empty State -->
        <div class="text-center py-5">
            <i class="bi bi-search text-muted icon-3rem"></i>
            <h4 class="mt-3 text-muted">Không tìm thấy đồ án nào</h4>
            <p class="text-muted">Thử thay đổi từ khóa tìm kiếm hoặc bộ lọc</p>
            <a href="{{ route('student.search.topics') }}" class="btn btn-primary-clean">
                <i class="bi bi-arrow-left me-2"></i> Xem tất cả đồ án
            </a>
        </div>
    @endif

@endsection