@extends('layouts.student_layout')

@section('page-title', 'Chi tiết đề tài')
@section('nav-topics', 'active')

@section('dashboard-content')

    <div class="page-header">
        <h1><i class="bi bi-journal-text me-2"></i>Chi tiết đề tài</h1>
        <p class="text-muted mb-0">Thông tin chi tiết đề tài công khai</p>
        <hr>
        <a href="{{ route('student.search.topics') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>

    <div class="card-clean">
        <div class="card-header-clean d-flex align-items-center justify-content-between">
            <div><i class="bi bi-file-text me-2"></i>{{ $publicProject->title }}</div>
            <span
                class="badge {{ $publicProject->project->grade_class }}">{{ $publicProject->project->letter_grade }}</span>
        </div>
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-8">
                    <h6 class="fw-bold">Mô tả đề tài:</h6>
                    <p class="text-muted mb-4 text-prewrap">{{ $publicProject->description }}</p>

                    <h6 class="fw-bold">Thông tin thực hiện:</h6>
                    <ul class="list-unstyled">
                        <li><strong>Sinh viên:</strong> {{ $publicProject->student_name }}</li>
                        <li><strong>GVHD 1:</strong> {{ $publicProject->supervisor1_name }}</li>
                        @if($publicProject->supervisor2_name)
                            <li><strong>GVHD 2:</strong> {{ $publicProject->supervisor2_name }}</li>
                        @endif
                        <li><strong>Năm thực hiện:</strong> {{ $publicProject->year }}</li>
                        <li><strong>Ngành học:</strong> {{ $publicProject->major }}</li>
                        <li><strong>Lớp:</strong> {{ $publicProject->student_class }}</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="mt-2">
                            <strong>{{ number_format((float) ($publicProject->final_grade ?? 0), 1) }}/10</strong>
                        </div>
                    </div>

                    @if($publicProject->file_path)
                        <div class="mt-4">
                            <a href="{{ route('student.download.public.project', $publicProject->id) }}"
                                class="btn btn-primary-clean w-100">
                                <i class="bi bi-download me-2"></i> Tải về đồ án
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection