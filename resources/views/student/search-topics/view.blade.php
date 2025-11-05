@extends('layouts.student_dashboard')

@section('page-title', 'Chi tiết đề tài')
@section('nav-topics', 'active')

@section('dashboard-content')

<div class="mb-3">
    <a href="{{ route('student.search.topics') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Quay lại danh sách
    </a>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-file-text me-2"></i>{{ $publicProject->title }}
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-8">
                <h6 class="fw-bold">Mô tả đề tài:</h6>
                <p class="text-muted mb-4">{{ $publicProject->description }}</p>
                
                <h6 class="fw-bold">Thông tin thực hiện:</h6>
                <ul class="list-unstyled">
                    <li><strong>Sinh viên:</strong> {{ $publicProject->student_name }}</li>
                    <li><strong>GVHD 1:</strong> {{ $publicProject->supervisor1_name }}</li>
                    @if($publicProject->supervisor2_name)
                        <li><strong>GVHD 2:</strong> {{ $publicProject->supervisor2_name }}</li>
                    @endif
                    <li><strong>Năm thực hiện:</strong> {{ $publicProject->year }}</li>
                    <li><strong>Chuyên ngành:</strong> {{ $publicProject->department }}</li>
                </ul>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="badge {{ $publicProject->project->grade_class }} fs-1 p-3 rounded-circle">
                        {{ $publicProject->project->letter_grade }}
                    </div>
                    <div class="mt-2">
                        <strong>{{ number_format((float) ($publicProject->final_grade ?? 0), 1) }}/10</strong>
                    </div>
                </div>
                
                @if($publicProject->file_path)
                    <div class="mt-4">
                        <a href="{{ route('student.download.public.project', $publicProject->id) }}" 
                           class="btn btn-success w-100">
                            <i class="bi bi-download me-2"></i>Tải về đồ án
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
