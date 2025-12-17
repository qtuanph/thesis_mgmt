@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết Đồ án Công khai - Admin')
@section('nav-public-library', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h1 class="mb-1"><i class="bi bi-folder-open me-2 text-danger"></i>{{ $publicProject->title }}</h1>
                <div class="breadcrumb-text">Chi tiết đồ án công khai</div>
            </div>
            <a href="{{ route('admin.public-library.index') }}" class="btn btn-secondary-clean">Quay lại danh sách</a>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3 mb-0" role="alert">
                {!! session('success') !!}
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
                            <strong>Sinh viên:</strong> {{ $publicProject->student_name }}
                        </div>
                        <div class="col-md-6">
                            <strong>Ngành:</strong> {{ $publicProject->major }}
                        </div>
                        @if($publicProject->student_class)
                            <div class="col-md-6">
                                <strong>Lớp:</strong> {{ $publicProject->student_class }}
                            </div>
                        @endif
                        <div class="col-md-6">
                            <strong>Năm học:</strong> {{ $publicProject->year }}
                        </div>
                        <div class="col-md-6">
                            <strong>Điểm số:</strong>
                            <span class="badge bg-{{ $publicProject->grade_color }}">
                                {{ $publicProject->final_grade }}/10 - {{ $publicProject->grade_letter }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <strong>GVHD 1:</strong> {{ $publicProject->supervisor1_name ?? 'Chưa có' }}
                        </div>
                        <div class="col-md-6">
                            <strong>GVHD 2:</strong> {{ $publicProject->supervisor2_name ?? 'Chưa có' }}
                        </div>
                        <div class="col-12">
                            <strong>Mô tả:</strong>
                            <p class="mt-2 text-prewrap">{{ $publicProject->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Info -->
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-file-earmark-zip me-2"></i>File tài liệu</div>
                </div>
                <div class="card-body">
                    @if($publicProject->file_path)
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-file-earmark-zip-fill text-primary fs-3 me-3"></i>
                                <strong>{{ basename($publicProject->file_path) }}</strong>
                            </div>
                            <a href="{{ route('admin.public-library.download', $publicProject->id) }}"
                                class="btn btn-primary-clean">
                                <i class="bi bi-download me-2"></i>Tải xuống
                            </a>
                        </div>
                    @else
                        <p class="text-muted mb-0">Không có file</p>
                    @endif
                </div>
            </div>

            <!-- Stats -->
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-bar-chart me-2"></i>Thống kê</div>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-6">
                            <h3 class="text-info">{{ $publicProject->views_count }}</h3>
                            <p class="text-muted">Lượt xem</p>
                        </div>
                        <div class="col-md-6">
                            <h3 class="text-success">{{ $publicProject->downloads_count }}</h3>
                            <p class="text-muted">Lượt tải</p>
                        </div>
                    </div>
                    <hr>
                    <small class="text-muted">
                        <i class="bi bi-calendar me-2"></i>Thêm vào: {{ $publicProject->added_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>
        </div>

        <!-- Actions Sidebar -->
        <div class="col-lg-4">
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-gear me-2"></i>Thao tác</div>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.public-library.index') }}" class="btn btn-secondary-clean">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
                        </a>

                        <a href="{{ route('admin.public-library.edit', $publicProject->id) }}"
                            class="btn btn-secondary-clean">
                            <i class="bi bi-pencil me-1"></i>Chỉnh sửa thông tin
                        </a>

                        @if($publicProject->project)
                            <a href="{{ route('admin.projects.show', $publicProject->project_id) }}"
                                class="btn btn-secondary-clean">
                                <i class="bi bi-link-45deg me-1"></i>Xem đồ án gốc
                            </a>
                        @endif

                        <a href="{{ route('guest.project.detail', $publicProject->id) }}" class="btn btn-primary-clean"
                            target="_blank">
                            <i class="bi bi-eye me-1"></i>Xem trang công khai
                        </a>

                        <hr>

                        <form method="POST" action="{{ route('admin.public-library.destroy', $publicProject->id) }}"
                            onsubmit="return confirm('Xóa dự án này khỏi thư viện công khai?\n\nLưu ý: File ZIP sẽ bị xóa và dự án gốc sẽ chuyển về trạng thái Completed.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary-clean w-100">
                                <i class="bi bi-trash me-1"></i>Xóa khỏi thư viện
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection