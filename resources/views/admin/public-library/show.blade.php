@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết Đồ án Công khai - Admin')
@section('nav-public-library', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h1 class="mb-1"><i class="bi bi-folder-open me-2 text-primary"></i>{{ $publicProject->title }}</h1>
                <div class="breadcrumb-text">Quản trị / Thư viện công khai / Chi tiết</div>
            </div>
            <a href="{{ route('admin.public-library.index') }}" class="btn btn-secondary-clean">
                <i class="bi bi-arrow-left me-1"></i>Quay lại
            </a>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3 mb-0" role="alert">
                {!! session('success') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3 mb-0" role="alert">
                {!! session('error') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Project Info -->
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin đồ án</div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-label">Sinh viên</div>
                            <div class="info-value">{{ $publicProject->student_name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Ngành</div>
                            <div class="info-value">{{ $publicProject->major ?? 'Chưa cập nhật' }}</div>
                        </div>
                        @if($publicProject->student_class)
                            <div class="col-md-6">
                                <div class="info-label">Lớp</div>
                                <div class="info-value">{{ $publicProject->student_class }}</div>
                            </div>
                        @endif
                        <div class="col-md-6">
                            <div class="info-label">Năm học</div>
                            <div class="info-value">{{ $publicProject->year }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Điểm số</div>
                            <div class="info-value">
                                <span class="badge bg-{{ $publicProject->grade_color }} fs-6">
                                    {{ $publicProject->final_grade }}/10 - {{ $publicProject->grade_letter }}
                                    ({{ $publicProject->grade_description }})
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">GVHD chính</div>
                            <div class="info-value">{{ $publicProject->supervisor1_name ?? 'Chưa có' }}</div>
                        </div>
                        @if($publicProject->supervisor2_name)
                            <div class="col-md-6">
                                <div class="info-label">GVHD phụ</div>
                                <div class="info-value">{{ $publicProject->supervisor2_name }}</div>
                            </div>
                        @endif
                        <div class="col-12">
                            <div class="info-label">Mô tả</div>
                            <div class="info-value text-prewrap">{{ $publicProject->description }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Info -->
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-file-earmark-text me-2"></i>File tài liệu</div>
                </div>
                <div class="card-body">
                    @if($publicProject->file_path)
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                            <div class="d-flex align-items-center">
                                @php
                                    $extension = strtolower(pathinfo($publicProject->file_path, PATHINFO_EXTENSION));
                                    $iconClass = match ($extension) {
                                        'pdf' => 'bi-file-earmark-pdf-fill text-danger',
                                        'doc', 'docx' => 'bi-file-earmark-word-fill text-primary',
                                        'zip', 'rar' => 'bi-file-earmark-zip-fill text-warning',
                                        default => 'bi-file-earmark-fill text-secondary'
                                    };
                                @endphp
                                <i class="bi {{ $iconClass }} fs-2 me-3"></i>
                                <div>
                                    <strong>{{ basename($publicProject->file_path) }}</strong>
                                    @if($publicProject->has_files)
                                        <div class="text-muted small">{{ $publicProject->formatted_file_size }}</div>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('admin.public-library.download', $publicProject->id) }}"
                                class="btn btn-primary-clean">
                                <i class="bi bi-download me-2"></i>Tải xuống
                            </a>
                        </div>
                    @else
                        <p class="text-muted mb-0"><i class="bi bi-exclamation-circle me-2"></i>Không có file tài liệu</p>
                    @endif
                </div>
            </div>

            <!-- Stats -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-bar-chart me-2"></i>Thống kê</div>
                </div>
                <div class="card-body">
                    <div class="row text-center g-3">
                        <div class="col-md-6">
                            <div class="stat-card">
                                <i class="bi bi-eye fs-1 text-info mb-2"></i>
                                <h3 class="text-info mb-0">{{ $publicProject->views_count }}</h3>
                                <p class="text-muted mb-0">Lượt xem</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stat-card">
                                <i class="bi bi-download fs-1 text-success mb-2"></i>
                                <h3 class="text-success mb-0">{{ $publicProject->downloads_count }}</h3>
                                <p class="text-muted mb-0">Lượt tải</p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-muted small">
                        <i class="bi bi-calendar-plus me-2"></i>Thêm vào:
                        {{ $publicProject->added_at->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Sidebar -->
        <div class="col-lg-4">
            <div class="card-clean sticky-top" style="top: 20px;">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-gear me-2"></i>Thao tác</div>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.public-library.edit', $publicProject->id) }}"
                            class="btn btn-primary-clean">
                            <i class="bi bi-pencil me-1"></i>Chỉnh sửa thông tin
                        </a>

                        @if($publicProject->project)
                            <a href="{{ route('admin.projects.show', $publicProject->project_id) }}"
                                class="btn btn-secondary-clean">
                                <i class="bi bi-link-45deg me-1"></i>Xem đồ án gốc
                            </a>
                        @endif

                        <hr class="my-2">

                        <form method="POST" action="{{ route('admin.public-library.destroy', $publicProject->id) }}"
                            onsubmit="return confirm('⚠️ XÁC NHẬN XÓA\n\nBạn có chắc muốn xóa đồ án này khỏi thư viện công khai?\n\nLưu ý:\n• Chỉ xóa khỏi thư viện công khai\n• Đồ án gốc sẽ chuyển về trạng thái \'Đã chấm điểm\'\n• File gốc KHÔNG bị xóa\n\nBạn có muốn tiếp tục?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-clean w-100">
                                <i class="bi bi-trash me-1"></i>Xóa khỏi thư viện
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection