@extends('layouts.student_layout')

@section('page-title', 'Đăng ký đồ án')
@section('nav-register', 'active')

@section('dashboard-content')

<!-- Page header -->
<div class="page-header text-center mb-4">
    <h1 class="mb-2">Đăng ký Đồ án Tốt nghiệp</h1>
    <div class="breadcrumb-text">Hoàn thành 3 bước đơn giản để bắt đầu hành trình đồ án.</div>
</div>

<!-- Step indicators -->
<div class="card-clean mb-4">
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-4">
                <div class="p-3">
                    @php($s1 = $registrationStep === 'batch_selection' ? 'Đang chọn' : 'Hoàn thành')
                    @if($registrationStep === 'batch_selection')
                        <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                    @else
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                    @endif
                    <div class="mt-2 fw-semibold">Bước 1: Chọn đợt đồ án</div>
                    <span class="badge {{ $registrationStep === 'batch_selection' ? 'bg-primary' : 'bg-success' }} mt-1">{{ $s1 }}</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    @php($s2 = $registrationStep === 'supervisor_selection' ? 'Đang chọn' : ($registrationStep === 'completed' ? 'Hoàn thành' : 'Chờ'))
                    @if($registrationStep === 'supervisor_selection')
                        <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                    @elseif($registrationStep === 'completed')
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                    @else
                        <i class="bi bi-circle text-secondary" style="font-size: 2rem;"></i>
                    @endif
                    <div class="mt-2 fw-semibold">Bước 2: Chọn giảng viên</div>
                    <span class="badge {{ $registrationStep === 'supervisor_selection' ? 'bg-primary' : ($registrationStep === 'completed' ? 'bg-success' : 'bg-secondary') }} mt-1">{{ $s2 }}</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="bi bi-circle text-secondary" style="font-size: 2rem;"></i>
                    <div class="mt-2 fw-semibold">Bước 3: Đăng ký đề tài</div>
                    <span class="badge bg-secondary mt-1">Chờ</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ALERTS -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-x-circle-fill me-2"></i>
        <strong>Có lỗi xảy ra:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


@if($registrationStep === 'batch_selection')
    <!-- Bước 1: chọn đợt đồ án -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-clean mb-4">
                <div class="card-header-clean d-flex justify-content-between align-items-center">
                    <div class="section-title">Bước 1: Chọn đợt đồ án</div>
                    <span class="badge bg-primary">Đang chọn</span>
                </div>
                <div class="card-body">
                    <form action="{{ route('student.register.batch') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="batch_id" class="form-label fw-semibold">Đợt đồ án khả dụng</label>
                            <select class="form-select form-select-lg" id="batch_id" name="batch_id" required>
                                <option value="">-- Chọn đợt đồ án phù hợp --</option>
                                @foreach($availableBatches as $batch)
                                    <option value="{{ $batch->id }}">
                                        {{ $batch->name }} ({{ $batch->semester->name }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>Mỗi sinh viên chỉ được đăng ký một đợt đồ án duy nhất
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean btn-lg">
                                <i class="bi bi-arrow-left me-2"></i>Về Dashboard
                            </a>
                            <button type="submit" class="btn btn-primary-clean btn-lg">
                                Tiếp tục - Chọn GVHD <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@elseif($registrationStep === 'supervisor_selection')
    <!-- Bước 2: chọn giảng viên hướng dẫn -->
    <div class="card-clean mb-4">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <div class="section-title">Bước 2: Chọn giảng viên hướng dẫn</div>
            <span class="badge bg-primary">Đang chọn</span>
        </div>
        <div class="card-body">
            <div class="alert alert-success mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Đã hoàn thành:</strong> Đăng ký đợt "{{ $studentBatch->batch->name }}"
            </div>

            <form action="{{ route('student.register.supervisor') }}" method="POST" id="supervisorForm">
                @csrf

                <div class="row g-4">
                    <!-- Giảng viên chính -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-5 mb-3">
                            Giảng viên hướng dẫn chính <span class="text-danger">*</span>
                        </label>
                        <div class="list-group">
                            @foreach($lecturers as $lecturer)
                                <label class="list-group-item list-group-item-action d-flex align-items-center p-3" 
                                       for="supervisor1_{{ $lecturer->id }}" style="cursor: pointer;">
                                    <input class="form-check-input me-3 flex-shrink-0" 
                                           type="radio" 
                                           name="supervisor_id1" 
                                           id="supervisor1_{{ $lecturer->id }}" 
                                           value="{{ $lecturer->id }}"
                                           style="width: 20px; height: 20px;">
                                    <div>
                                        <div class="fw-semibold fs-6">{{ $lecturer->display_name ?? $lecturer->username }}</div>
                                        <div class="text-muted small">{{ $lecturer->department ?? 'Khoa CNTT' }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Giảng viên phụ -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold fs-5 mb-3">
                            Giảng viên hướng dẫn phụ <span class="text-muted">(tùy chọn)</span>
                        </label>
                        <div class="list-group">
                            <label class="list-group-item list-group-item-action d-flex align-items-center p-3" 
                                   for="supervisor2_none" style="cursor: pointer;">
                                <input class="form-check-input me-3 flex-shrink-0" 
                                       type="radio" 
                                       name="supervisor_id2" 
                                       id="supervisor2_none" 
                                       value="" 
                                       checked
                                       style="width: 20px; height: 20px;">
                                <div>
                                    <div class="fw-semibold fs-6">Không chọn GVHD phụ</div>
                                    <div class="text-muted small">Chỉ có 1 giảng viên hướng dẫn</div>
                                </div>
                            </label>
                            @foreach($lecturers as $lecturer)
                                <label class="list-group-item list-group-item-action d-flex align-items-center p-3" 
                                       for="supervisor2_{{ $lecturer->id }}" style="cursor: pointer;">
                                    <input class="form-check-input me-3 flex-shrink-0" 
                                           type="radio" 
                                           name="supervisor_id2" 
                                           id="supervisor2_{{ $lecturer->id }}" 
                                           value="{{ $lecturer->id }}"
                                           style="width: 20px; height: 20px;">
                                    <div>
                                        <div class="fw-semibold fs-6">{{ $lecturer->display_name ?? $lecturer->username }}</div>
                                        <div class="text-muted small">{{ $lecturer->department ?? 'Khoa CNTT' }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <div class="form-text mt-2">
                            <i class="bi bi-lightbulb me-1"></i>GVHD phụ giúp hỗ trợ thêm chuyên môn cho đồ án của bạn
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-4">
                    <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean btn-lg">
                        <i class="bi bi-arrow-left me-2"></i>Về Dashboard
                    </a>
                    <button type="submit" class="btn btn-primary-clean btn-lg">
                        Tiếp tục - Đăng ký đề tài <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

@endsection