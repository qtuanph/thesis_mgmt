@extends('layouts.student_layout')

@section('page-title', 'Đăng ký đồ án')
@section('nav-register', 'active')

@section('dashboard-content')

    {{-- Page Header --}}
    <div class="page-header text-center mb-4">
        <h1 class="mb-2">Đăng ký Đồ án Tốt nghiệp</h1>
        <div class="breadcrumb-text">Hoàn thành các bước để bắt đầu hành trình đồ án của bạn.</div>
    </div>

    {{-- Step Indicator --}}
    @include('student.registration.partials.step_indicator', ['currentStep' => $currentStep])

    {{-- Alerts --}}
    @include('student.registration.partials.alerts')

    {{-- Dynamic Step Content --}}
    @if(view()->exists('student.registration.' . $stepView))
        @include('student.registration.' . $stepView)
    @else
        <div class="alert alert-danger">
            Không tìm thấy view cho bước hiện tại: {{ $stepView }}
        </div>
    @endif

    {{-- Change Request Modal --}}
    @include('student.change-requests.create')

@endsection