@extends('layouts.admin_layout')

@section('page-title', 'Nhập danh sách sinh viên')
@section('nav-users-import', 'active')

@section('dashboard-content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-primary">
                            <i class="bi bi-file-earmark-spreadsheet me-2"></i>Nhập danh sách sinh viên từ Excel
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Instructions -->
                        <div class="alert alert-info border-0 bg-soft-info mb-4">
                            <h6 class="alert-heading fw-bold"><i class="bi bi-info-circle me-2"></i>Hướng dẫn:</h6>
                            <ul class="mb-0 ps-3">
                                <li>File Excel cần có các cột: <strong>MSV, HO_VA_TEN (hoặc HO, TEN), LOP, KHOA</strong>
                                    (Tùy chọn).</li>
                                <li>Hệ thống sẽ tự động tạo tài khoản với mật khẩu mặc định trùng với MSV.</li>
                                <li>Nếu tài khoản đã tồn tại, thông tin sẽ được cập nhật.</li>
                            </ul>
                        </div>

                        <form action="{{ route('admin.users.import.process') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-4">
                                <label for="file" class="form-label fw-bold">Chọn file Excel (.xlsx, .xls, .csv)</label>
                                <input type="file" class="form-control form-control-lg @error('file') is-invalid @enderror"
                                    id="file" name="file" required accept=".xlsx, .xls, .csv">
                                @error('file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Quay lại
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-upload me-1"></i> Tiến hành Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection