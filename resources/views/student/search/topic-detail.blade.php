@extends('layouts.student_layout')

@section('page-title', 'Chi tiết đồ án')
@section('nav-topics', 'active')

@section('dashboard-content')

    <!-- Back Button -->
    <div class="page-header">
        <h1><i class="bi bi-journal-text me-2"></i>Chi tiết đồ án</h1>
        <p class="text-muted mb-0">Xem đầy đủ nội dung và thông tin liên quan</p>
        <hr>
        <a href="{{ route('student.search.topics') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-2"></i> Quay lại danh sách
        </a>

    </div>

    <!-- Main Project Detail -->
    <div class="card-clean mb-4">
        <div class="card-header-clean d-flex align-items-center justify-content-between">
            <div><i class="bi bi-journal-text me-2"></i>{{ $project->title }}</div>
            <span class="badge bg-{{ $project->grade_color ?? 'primary' }}">{{ $project->final_grade }}/10</span>
        </div>

        <div class="card-body p-4">
            <!-- Description -->
            <div class="mb-4">
                <h6 class="mb-2"><i class="bi bi-file-text me-2"></i>Mô tả đề tài</h6>
                <p class="text-muted mb-0 text-prewrap">{{ $project->description }}</p>
            </div>

            <!-- Project Info -->
            <div class="row g-3 mb-4">
                @if($project->major)
                    <div class="col-md-6">
                        <div class="border rounded p-3 bg-light">
                            <div class="small text-muted">NGÀNH HỌC</div>
                            <div class="fw-semibold">{{ $project->major }}</div>
                        </div>
                    </div>
                @endif
                @if($project->student_class)
                    <div class="col-md-6">
                        <div class="border rounded p-3 bg-light">
                            <div class="small text-muted">LỚP</div>
                            <div class="fw-semibold">{{ $project->student_class }}</div>
                        </div>
                    </div>
                @endif
                <div class="col-md-6">
                    <div class="border rounded p-3 bg-light">
                        <div class="small text-muted">LƯỢT XEM</div>
                        <div class="fw-semibold">{{ $project->views_count }} lượt</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded p-3 bg-light">
                        <div class="small text-muted">LƯỢT TẢI VỀ</div>
                        <div class="fw-semibold">{{ $project->downloads_count }} lượt</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded p-3 bg-light">
                        <div class="small text-muted">NGÀY THÊM VÀO THƯ VIỆN</div>
                        <div class="fw-semibold">{{ $project->added_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Download Section -->
            @if($project->file_path)
                <div class="text-center p-4 bg-light rounded-3">
                    @php
                        $extension = strtolower(pathinfo($project->file_path, PATHINFO_EXTENSION));
                        $iconClass = match($extension) {
                            'pdf' => 'bi-file-earmark-pdf-fill text-danger',
                            'doc', 'docx' => 'bi-file-earmark-word-fill text-primary',
                            'zip', 'rar' => 'bi-file-earmark-zip-fill text-warning',
                            default => 'bi-file-earmark-fill text-secondary'
                        };
                    @endphp
                    
                    <i class="bi {{ $iconClass }}" style="font-size: 4rem;"></i>
                    <h6 class="mt-3 mb-2">Tải về tài liệu đồ án</h6>
                    <p class="text-muted mb-3">Tài liệu đồ án hoàn chỉnh của sinh viên</p>
                    <a href="{{ route('student.search.download', $project->id) }}" class="btn btn-primary-clean">
                        <i class="bi bi-cloud-download me-2"></i>Tải về đồ án
                    </a>
                </div>
            @else
                <div class="text-center p-4 bg-light rounded-3">
                    <i class="bi bi-file-x text-muted icon-3rem"></i>
                    <h5 class="text-muted mt-3">Chưa có file tài liệu</h5>
                    <p class="text-muted">File đồ án chưa được upload hoặc đã bị xóa</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Related Projects -->
    @if($relatedProjects->count() > 0)
        <div class="card-clean">
            <div class="card-header-clean">
                <i class="bi bi-collection me-2"></i>Đồ án liên quan
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($relatedProjects as $related)
                        <div class="col-md-6">
                            <div class="card-clean bg-light">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-primary mb-2">
                                        <a href="{{ route('student.search.topic-detail', $related->id) }}"
                                            class="text-decoration-none">
                                            {{ Str::limit($related->title, 50) }}
                                        </a>
                                    </h6>
                                    <div class="small text-muted">
                                        <div>{{ $related->student_name }} • {{ $related->year }}</div>
                                        <div>{{ $related->supervisor1_name }}</div>
                                        <span class="badge bg-{{ $related->grade_color }} mt-1">
                                            {{ $related->final_grade }}/10
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

@endsection