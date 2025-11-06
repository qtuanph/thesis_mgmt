@extends('layouts.student_layout')

@section('page-title', 'Tìm kiếm đề tài')
@section('nav-topics', 'active')

@section('dashboard-content')

<div class="page-header">
    <h1><i class="bi bi-search me-2"></i>Tìm kiếm đề tài đồ án</h1>
    <p class="text-muted mb-0">Khám phá các đề tài đồ án tốt nghiệp của cựu sinh viên</p>
    <hr>
</div>

<!-- Search Filters -->
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <i class="bi bi-funnel me-2"></i>Bộ lọc
    </div>
    <div class="card-body p-4">
        <form method="GET" action="{{ route('student.search.topics') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tìm kiếm</label>
                    <input type="text" class="form-control" name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Nhập từ khóa, tên đề tài, sinh viên...">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Chuyên ngành</label>
                    <select class="form-select" name="department">
                        <option value="">Tất cả</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>
                                {{ $dept }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Năm học</label>
                    <select class="form-select" name="year">
                        <option value="">Tất cả</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Điểm tối thiểu</label>
                    <select class="form-select" name="grade_min">
                        <option value="">Tất cả</option>
                        @foreach($gradeRanges as $value => $label)
                            <option value="{{ $value }}" {{ request('grade_min') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-clean">
                            <i class="bi bi-search me-1"></i> Tìm kiếm
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@if($publicProjects->count() > 0)
    <div class="row g-4">
        @foreach($publicProjects as $topic)
            <div class="col-lg-6 col-xl-4">
                <div class="card-clean h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <h6 class="card-title fw-bold text-primary mb-2">
                                    {{ $topic->title }}
                                </h6>
                                <div class="text-muted small mb-2">
                                    <i class="bi bi-person me-1"></i>{{ $topic->student_name }}
                                    <br>
                                    <i class="bi bi-calendar me-1"></i>{{ $topic->year }}
                                </div>
                            </div>
                            <span class="badge {{ $topic->project->grade_class }}">
                                {{ $topic->project->letter_grade }}
                            </span>
                        </div>

                        <p class="card-text text-muted small mb-3">
                            {{ Str::limit($topic->description, 120) }}
                        </p>

                        <div class="d-flex gap-2">
                            <a href="{{ route('student.view.public.project', $topic->id) }}" 
                               class="btn btn-secondary-clean btn-sm flex-grow-1">
                                <i class="bi bi-eye me-1"></i> Xem chi tiết
                            </a>
                            @if($topic->file_path)
                                <a href="{{ route('student.download.public.project', $topic->id) }}" 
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

    <div class="d-flex justify-content-center mt-5">
        {{ $publicProjects->appends(request()->query())->links() }}
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-search text-muted icon-3rem"></i>
        <h4 class="mt-3 text-muted">Không tìm thấy đề tài nào</h4>
        <p class="text-muted">Thử điều chỉnh bộ lọc để tìm kiếm rộng hơn</p>
    </div>
@endif

@endsection
