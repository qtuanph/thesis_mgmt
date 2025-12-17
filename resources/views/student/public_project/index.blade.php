@extends('layouts.student_layout')

@section('page-title', 'Chi tiết đề tài')
@section('nav-topics', 'active')

@section('dashboard-content')

    <!-- Back Navigation -->
    <div class="mb-2">
        <a href="{{ route('student.search.topics') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
        </a>
        <div class="page-header mt-2">
            <h1 class="mb-0">Chi tiết đề tài công khai</h1>
        </div>

    </div>

    <!-- Project Header -->
    <div class="card-clean mb-3">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <div class="section-title"><i class="bi bi-book me-2"></i>{{ $publicProject->title }}</div>
            <div class="d-flex align-items-center gap-2">
                <div
                    class="avatar-64 bg-brand-soft border-soft rounded-circle d-flex align-items-center justify-content-center fw-bold fs-5">
                    {{ $publicProject->project->letter_grade }}
                </div>
                <div class="text-end ms-1">
                    <div class="text-muted small">Điểm</div>
                    <div class="fw-semibold">@if(!is_null($publicProject->final_grade))
                    {{ number_format((float) $publicProject->final_grade, 1) }}/10 @else — @endif</div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">Sinh viên</div>
                    <div class="fw-semibold">{{ $publicProject->student_name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Mã đồ án</div>
                    <div class="fw-semibold">{{ $publicProject->project->code }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Ngành học</div>
                    <div class="fw-semibold">{{ $publicProject->major }}</div>
                </div>
                @if($publicProject->student_class)
                    <div class="col-md-6">
                        <div class="text-muted small">Lớp</div>
                        <div class="fw-semibold">{{ $publicProject->student_class }}</div>
                    </div>
                @endif
                <div class="col-md-6">
                    <div class="text-muted small">Năm thực hiện</div>
                    <div class="fw-semibold">{{ $publicProject->year }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Project Description -->
            <div class="card-clean mb-3">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-file-text me-2"></i>Mô tả đề tài</div>
                </div>
                <div class="card-body text-muted text-prewrap">{{ $publicProject->description }}</div>
            </div>

            <!-- Project Details from Original -->
            @if($publicProject->project)
                @if($publicProject->project->description !== $publicProject->description)
                    <div class="card-clean mb-3">
                        <div class="card-header-clean">
                            <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin chi tiết</div>
                        </div>
                        <div class="card-body text-muted text-prewrap">{{ $publicProject->project->description }}</div>
                    </div>
                @endif
            @endif

            <!-- Academic Information -->
            <div class="card-clean mb-3">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-mortarboard me-2"></i>Thông tin học thuật</div>
                </div>
                <div class="card-body">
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
            </div>

            <!-- Download Section -->
            @if($publicProject->file_path)
                <div class="card-clean mb-3">
                    <div class="card-header-clean">
                        <div class="section-title text-success"><i class="bi bi-download me-2"></i>Tải về đồ án</div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Tải về toàn bộ tài liệu đồ án để tham khảo và nghiên cứu</p>
                        <div class="d-grid gap-2 d-md-inline-flex align-items-center">
                            <a href="{{ route('student.download.public.project', $publicProject->id) }}"
                                class="btn btn-primary-clean"><i class="bi bi-download me-2"></i>Tải về đồ án (PDF)</a>
                            <span class="text-muted small ms-2"><i
                                    class="bi bi-download me-1"></i>{{ $publicProject->downloads_count }} lượt tải</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Supervisors -->
            <div class="card-clean mb-3">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-person-workspace me-2"></i>Giảng viên hướng dẫn</div>
                </div>
                <div class="card-body">
                    <!-- GVHD 1 -->
                    <div class="d-flex align-items-center mb-3">
                        <div
                            class="avatar-40 rounded-circle bg-brand-soft border-soft d-flex align-items-center justify-content-center me-3 fw-semibold">
                            {{ strtoupper(substr($publicProject->supervisor1_name, 0, 1)) }}</div>
                        <div>
                            <div class="fw-semibold">{{ $publicProject->supervisor1_name }}</div>
                            <small class="text-muted">Giảng viên hướng dẫn chính</small>
                        </div>
                    </div>

                    <!-- GVHD 2 -->
                    @if($publicProject->supervisor2_name)
                        <div class="d-flex align-items-center">
                            <div
                                class="avatar-40 rounded-circle bg-brand-soft border-soft d-flex align-items-center justify-content-center me-3 fw-semibold">
                                {{ strtoupper(substr($publicProject->supervisor2_name, 0, 1)) }}</div>
                            <div>
                                <div class="fw-semibold">{{ $publicProject->supervisor2_name }}</div>
                                <small class="text-muted">Giảng viên hướng dẫn phụ</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Statistics -->
            <div class="card-clean mb-3">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-bar-chart me-2"></i>Thống kê</div>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6 col-md-6">
                            <div class="stat-card text-center">
                                <i class="bi bi-eye text-brand"></i>
                                <div class="fw-bold mt-1">{{ $publicProject->views_count }}</div>
                                <small class="text-muted">Lượt xem</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-6">
                            <div class="stat-card text-center">
                                <i class="bi bi-download text-brand"></i>
                                <div class="fw-bold mt-1">{{ $publicProject->downloads_count }}</div>
                                <small class="text-muted">Lượt tải</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-6">
                            <div class="stat-card text-center">
                                <i class="bi bi-award text-brand"></i>
                                <div class="fw-bold mt-1">{{ $publicProject->project->letter_grade }}</div>
                                <small class="text-muted">Xếp loại</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-6">
                            <div class="stat-card text-center">
                                <i class="bi bi-calendar text-brand"></i>
                                <div class="fw-bold mt-1">{{ $publicProject->year }}</div>
                                <small class="text-muted">Năm thực hiện</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Projects -->
            <div class="card-clean mb-3">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-lightbulb me-2"></i>Gợi ý tương tự</div>
                </div>
                <div class="card-body">
                    @php
                        $relatedProjects = \App\Models\PublicProject::where('id', '!=', $publicProject->id)
                            ->where('major', $publicProject->major)
                            ->limit(3)
                            ->get();
                    @endphp

                    @if($relatedProjects->count() > 0)
                        @foreach($relatedProjects as $related)
                            <div class="border-bottom pb-2 mb-2">
                                <a href="{{ route('student.view.public.project', $related->id) }}" class="text-decoration-none">
                                    <div class="small fw-semibold text-primary">{{ Str::limit($related->title, 60) }}</div>
                                    <div class="small text-muted">{{ $related->student_name }} • {{ $related->year }}</div>
                                </a>
                            </div>
                        @endforeach

                        <div class="mt-3">
                            <a href="{{ route('student.search.topics', ['major' => $publicProject->major]) }}"
                                class="btn btn-secondary-clean w-100"><i class="bi bi-search me-1"></i>Xem thêm cùng chuyên
                                ngành</a>
                        </div>
                    @else
                        <p class="text-muted small">Chưa có đề tài tương tự trong cùng chuyên ngành</p>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-lightning me-2"></i>Thao tác nhanh</div>
                </div>
                <div class="card-body d-grid gap-2">
                    @if($publicProject->file_path)
                        <a href="{{ route('student.download.public.project', $publicProject->id) }}"
                            class="btn btn-primary-clean">
                            <i class="bi bi-download me-1"></i>Tải về đồ án
                        </a>
                    @endif
                    <a href="{{ route('student.search.topics', ['search' => $publicProject->supervisor1_name]) }}"
                        class="btn btn-secondary-clean">
                        <i class="bi bi-person me-1"></i>Xem đồ án cùng GVHD
                    </a>
                    <a href="{{ route('student.search.topics', ['year' => $publicProject->year]) }}"
                        class="btn btn-secondary-clean">
                        <i class="bi bi-calendar me-1"></i>Xem đồ án cùng năm
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection