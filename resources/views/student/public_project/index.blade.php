@extends('layouts.student_layout')

@section('page-title', 'Chi tiết đề tài')
@section('nav-topics', 'active')

@section('dashboard-content')

<style>
    .project-header {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        border-radius: 15px;
        color: white;
        padding: 30px;
        margin-bottom: 30px;
    }
    
    .grade-display {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: bold;
        border: 3px solid rgba(255,255,255,0.3);
    }
    
    .info-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    
    .supervisor-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #e9ecef;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #495057;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin: 20px 0;
    }
    
    .stat-item {
        text-align: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
    }
</style>

<!-- Back Navigation -->
<div class="mb-3">
    <a href="{{ route('student.search.topics') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
    </a>
</div>

<!-- Project Header -->
<div class="project-header">
    <div class="row align-items-center">
        <div class="col-lg-9">
            <h1 class="display-6 fw-bold mb-3">{{ $publicProject->title }}</h1>
            <div class="row g-3">
                <div class="col-md-6">
                    <p class="mb-1">
                        <i class="bi bi-person me-2"></i>
                        <strong>Sinh viên:</strong> {{ $publicProject->student_name }}
                    </p>
                    <p class="mb-1">
                        <i class="bi bi-building me-2"></i>
                        <strong>Chuyên ngành:</strong> {{ $publicProject->department }}
                    </p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1">
                        <i class="bi bi-calendar me-2"></i>
                        <strong>Năm thực hiện:</strong> {{ $publicProject->year }}
                    </p>
                    <p class="mb-1">
                        <i class="bi bi-hash me-2"></i>
                        <strong>Mã đồ án:</strong> {{ $publicProject->project->code }}
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 text-center">
            <div class="grade-display {{ $publicProject->project->grade_class }} mx-auto">
                {{ $publicProject->project->letter_grade }}
            </div>
            <div class="mt-2">
                @if(!is_null($publicProject->final_grade))
                    <strong>{{ number_format((float)$publicProject->final_grade, 1) }}/10</strong>
                @else
                    <strong>—</strong>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Project Description -->
        <div class="info-card">
            <h5 class="fw-bold text-primary mb-3">
                <i class="bi bi-file-text me-2"></i>Mô tả đề tài
            </h5>
            <div class="text-muted" style="line-height: 1.6;">
                {{ $publicProject->description }}
            </div>
        </div>

        <!-- Project Details from Original -->
        @if($publicProject->project)
            @if($publicProject->project->description !== $publicProject->description)
                <div class="info-card">
                    <h5 class="fw-bold text-primary mb-3">
                        <i class="bi bi-info-circle me-2"></i>Thông tin chi tiết
                    </h5>
                    <div class="text-muted" style="line-height: 1.6;">
                        {{ $publicProject->project->description }}
                    </div>
                </div>
            @endif
        @endif

        <!-- Academic Information -->
        <div class="info-card">
            <h5 class="fw-bold text-primary mb-3">
                <i class="bi bi-mortarboard me-2"></i>Thông tin học thuật
            </h5>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <strong class="text-muted">Học kỳ thực hiện:</strong><br>
                        {{ $publicProject->project->batch->semester->name ?? 'Không xác định' }}
                    </div>
                    <div class="mb-3">
                        <strong class="text-muted">Đợt đồ án:</strong><br>
                        {{ $publicProject->project->batch->name ?? 'Không xác định' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <strong class="text-muted">Thời gian thực hiện:</strong><br>
                        @if($publicProject->project->batch)
                            {{ \Carbon\Carbon::parse($publicProject->project->batch->start_date)->format('d/m/Y') }} - 
                            {{ \Carbon\Carbon::parse($publicProject->project->batch->end_date)->format('d/m/Y') }}
                        @else
                            Không xác định
                        @endif
                    </div>
                    <div class="mb-3">
                        <strong class="text-muted">Ngày thêm vào thư viện:</strong><br>
                        {{ \Carbon\Carbon::parse($publicProject->added_at)->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Download Section -->
        @if($publicProject->file_path)
            <div class="info-card border-2 border-success">
                <h5 class="fw-bold text-success mb-3">
                    <i class="bi bi-download me-2"></i>Tải về đồ án
                </h5>
                <p class="text-muted mb-3">
                    Tải về toàn bộ tài liệu đồ án để tham khảo và nghiên cứu
                </p>
                <div class="d-grid gap-2 d-md-block">
                    <a href="{{ route('student.download.public.project', $publicProject->id) }}" 
                       class="btn btn-success btn-lg">
                        <i class="bi bi-download me-2"></i>Tải về đồ án (PDF)
                    </a>
                    <span class="text-muted small ms-3">
                        <i class="bi bi-download me-1"></i>{{ $publicProject->downloads_count }} lượt tải
                    </span>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <!-- Supervisors -->
        <div class="info-card">
            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-person-workspace me-2"></i>Giảng viên hướng dẫn
            </h6>
            
            <!-- GVHD 1 -->
            <div class="d-flex align-items-center mb-3">
                <div class="supervisor-avatar me-3">
                    {{ strtoupper(substr($publicProject->supervisor1_name, 0, 1)) }}
                </div>
                <div>
                    <div class="fw-semibold">{{ $publicProject->supervisor1_name }}</div>
                    <small class="text-muted">Giảng viên hướng dẫn chính</small>
                </div>
            </div>
            
            <!-- GVHD 2 -->
            @if($publicProject->supervisor2_name)
                <div class="d-flex align-items-center">
                    <div class="supervisor-avatar me-3">
                        {{ strtoupper(substr($publicProject->supervisor2_name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $publicProject->supervisor2_name }}</div>
                        <small class="text-muted">Giảng viên hướng dẫn phụ</small>
                    </div>
                </div>
            @endif
        </div>

        <!-- Statistics -->
        <div class="info-card">
            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-bar-chart me-2"></i>Thống kê
            </h6>
            <div class="stats-grid">
                <div class="stat-item">
                    <i class="bi bi-eye text-primary fs-4"></i>
                    <div class="fw-bold mt-1">{{ $publicProject->views_count }}</div>
                    <small class="text-muted">Lượt xem</small>
                </div>
                <div class="stat-item">
                    <i class="bi bi-download text-success fs-4"></i>
                    <div class="fw-bold mt-1">{{ $publicProject->downloads_count }}</div>
                    <small class="text-muted">Lượt tải</small>
                </div>
                <div class="stat-item">
                    <i class="bi bi-award text-warning fs-4"></i>
                    <div class="fw-bold mt-1">{{ $publicProject->project->letter_grade }}</div>
                    <small class="text-muted">Xếp loại</small>
                </div>
                <div class="stat-item">
                    <i class="bi bi-calendar text-info fs-4"></i>
                    <div class="fw-bold mt-1">{{ $publicProject->year }}</div>
                    <small class="text-muted">Năm thực hiện</small>
                </div>
            </div>
        </div>

        <!-- Related Projects -->
        <div class="info-card">
            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-lightbulb me-2"></i>Gợi ý tương tự
            </h6>
            @php
                $relatedProjects = \App\Models\PublicProject::where('id', '!=', $publicProject->id)
                                                           ->where('department', $publicProject->department)
                                                           ->limit(3)
                                                           ->get();
            @endphp
            
            @if($relatedProjects->count() > 0)
                @foreach($relatedProjects as $related)
                    <div class="border-bottom pb-2 mb-2">
                        <a href="{{ route('student.view.public.project', $related->id) }}" 
                           class="text-decoration-none">
                            <div class="small fw-semibold text-primary">{{ Str::limit($related->title, 60) }}</div>
                            <div class="small text-muted">{{ $related->student_name }} • {{ $related->year }}</div>
                        </a>
                    </div>
                @endforeach
                
                <div class="mt-3">
                    <a href="{{ route('student.search.topics', ['department' => $publicProject->department]) }}" 
                       class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-search me-1"></i>Xem thêm cùng chuyên ngành
                    </a>
                </div>
            @else
                <p class="text-muted small">Chưa có đề tài tương tự trong cùng chuyên ngành</p>
            @endif
        </div>

        <!-- Quick Actions -->
        <div class="info-card">
            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-lightning me-2"></i>Thao tác nhanh
            </h6>
            <div class="d-grid gap-2">
                @if($publicProject->file_path)
                    <a href="{{ route('student.download.public.project', $publicProject->id) }}" 
                       class="btn btn-success btn-sm">
                        <i class="bi bi-download me-1"></i>Tải về đồ án
                    </a>
                @endif
                <a href="{{ route('student.search.topics', ['search' => $publicProject->supervisor1_name]) }}" 
                   class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-person me-1"></i>Xem đồ án cùng GVHD
                </a>
                <a href="{{ route('student.search.topics', ['year' => $publicProject->year]) }}" 
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-calendar me-1"></i>Xem đồ án cùng năm
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
