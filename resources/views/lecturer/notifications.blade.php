@extends('layouts.lecturer_layout')

@section('page-title', 'Thông báo - Giảng viên')
@section('nav-notifications', 'active')

@section('dashboard-content')

<div class="page-header">
    <h1>
        <i class="bi bi-bell-fill me-2 text-brand"></i>Thông báo của tôi
    </h1>
    <div class="breadcrumb-text">Cập nhật thông tin mới nhất về sinh viên và hệ thống</div>
 </div>

@if($notifications->count() > 0)
    <div class="row">
        @foreach($notifications as $notification)
            <div class="col-12 mb-3">
                <div class="card-clean">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <div class="me-3">
                                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center avatar-40">
                                    <i class="bi bi-bell text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold">{{ $notification->title }}</h6>
                                <p class="text-muted mb-2 text-prewrap">{{ $notification->message }}</p>
                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $notifications->links() }}
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-bell-slash text-muted icon-4rem"></i>
        <h5 class="mt-3 text-muted">Chưa có thông báo nào</h5>
        <p class="text-muted">Bạn sẽ nhận được thông báo về sinh viên và hệ thống ở đây.</p>
        <a href="{{ route('lecturer.dashboard') }}" class="btn btn-primary-clean">
            <i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard
        </a>
    </div>
@endif

@endsection
