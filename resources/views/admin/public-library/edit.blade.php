@extends('layouts.admin_layout')

@section('page-title', 'Chỉnh sửa Đồ án Công khai - Admin')
@section('nav-public-library', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h1 class="mb-1"><i class="bi bi-pencil-square me-2 text-danger"></i>Chỉnh sửa Đồ án Công khai</h1>
                <div class="breadcrumb-text">Cập nhật thông tin hiển thị trên thư viện công khai</div>
            </div>
            <a href="{{ route('admin.public-library.show', $publicProject->id) }}" class="btn btn-secondary-clean">Hủy</a>
        </div>
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mt-3 mb-0">
                <strong>Có lỗi xảy ra:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin đồ án</div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.public-library.update', $publicProject->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tên đề tài <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $publicProject->title) }}" required maxlength="500">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Mô tả</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                rows="5">{{ old('description', $publicProject->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tên sinh viên <span class="text-danger">*</span></label>
                                <input type="text" name="student_name"
                                    class="form-control @error('student_name') is-invalid @enderror"
                                    value="{{ old('student_name', $publicProject->student_name) }}" required
                                    maxlength="255">
                                @error('student_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Ngành học</label>
                                <input type="text" name="major" class="form-control @error('major') is-invalid @enderror"
                                    value="{{ old('major', $publicProject->major) }}" maxlength="100">
                                @error('major')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Lớp</label>
                                <input type="text" name="student_class"
                                    class="form-control @error('student_class') is-invalid @enderror"
                                    value="{{ old('student_class', $publicProject->student_class) }}" maxlength="50">
                                @error('student_class')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">GVHD 1</label>
                                <input type="text" name="supervisor1_name"
                                    class="form-control @error('supervisor1_name') is-invalid @enderror"
                                    value="{{ old('supervisor1_name', $publicProject->supervisor1_name) }}" maxlength="255">
                                @error('supervisor1_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">GVHD 2</label>
                                <input type="text" name="supervisor2_name"
                                    class="form-control @error('supervisor2_name') is-invalid @enderror"
                                    value="{{ old('supervisor2_name', $publicProject->supervisor2_name) }}" maxlength="255">
                                @error('supervisor2_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Năm học</label>
                                <input type="text" name="year" class="form-control @error('year') is-invalid @enderror"
                                    value="{{ old('year', $publicProject->year) }}" placeholder="2025-2026" maxlength="50">
                                @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Điểm số</label>
                                <input type="number" name="final_grade"
                                    class="form-control @error('final_grade') is-invalid @enderror"
                                    value="{{ old('final_grade', $publicProject->final_grade) }}" min="0" max="10"
                                    step="0.01">
                                @error('final_grade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-clean">
                                <i class="bi bi-check-circle me-2"></i>Lưu thay đổi
                            </button>
                            <a href="{{ route('admin.public-library.show', $publicProject->id) }}"
                                class="btn btn-secondary-clean">
                                <i class="bi bi-x-circle me-2"></i>Hủy
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-clean">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-info-circle me-2"></i>Lưu ý</div>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Các thay đổi sẽ hiển thị ngay trên trang công khai</li>
                        <li>Không thể thay đổi file ZIP đã upload</li>
                        <li>Thông tin sinh viên và GVHD có thể chỉnh sửa</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

@endsection