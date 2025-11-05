{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\submissions\show.blade.php --}}
@extends('layouts.admin_layout')

@section('page-title', 'Chi tiết Bài nộp - Admin')
@section('nav-submissions', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Chi tiết bài nộp</h1>
            <div class="breadcrumb-text">Quản trị / Bài nộp / Chi tiết</div>
        </div>
        <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary-clean">Quay lại</a>
    </div>
    <div class="mt-3 text-muted fs-0875">Đánh giá và feedback bài nộp của sinh viên</div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Submission Info -->
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin bài nộp</div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <strong>Sinh viên:</strong>
                        <div>{{ $submission->project->student->display_name ?? $submission->project->student->username }}</div>
                        <small class="text-muted">{{ $submission->project->student->username }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Đồ án:</strong>
                        <div>{{ $submission->project->title }}</div>
                        <small class="text-muted">{{ $submission->project->code }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Loại bài nộp:</strong>
                        <div><span class="badge bg-info">{{ $submission->milestone->name }}</span></div>
                    </div>
                    <div class="col-md-6">
                        <strong>Thời gian nộp:</strong>
                        <div>{{ $submission->submitted_at->format('d/m/Y H:i:s') }}</div>
                        <small class="text-muted">{{ $submission->submitted_at->diffForHumans() }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>GVHD:</strong>
                        <div>
                            @if($submission->project->supervisor1)
                                {{ $submission->project->supervisor1->display_name ?? $submission->project->supervisor1->username }}
                            @else
                                <span class="text-muted">Chưa phân công</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <strong>Đợt đồ án:</strong>
                        <div>{{ $submission->project->batch->name }}</div>
                        <small class="text-muted">{{ $submission->project->batch->semester->name }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- File Download -->
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-file-arrow-down me-2"></i>File đã nộp</div>
            </div>
            <div class="card-body">
                @if($submission->file_path)
                    @php
                        // CHECK FILE: Bỏ 'private/' prefix vì local disk root đã là storage/app/private
                        $checkPath = str_replace('private/', '', $submission->file_path);
                        $fileExists = \Storage::disk('local')->exists($checkPath);
                        
                        if ($fileExists) {
                            $fileInfo = pathinfo($submission->file_path);
                            $extension = strtolower($fileInfo['extension'] ?? '');
                            $fileName = $submission->original_filename ?? basename($submission->file_path);
                            $fileSize = \Storage::disk('local')->size($checkPath);
                            $fileSizeMB = number_format($fileSize / 1024 / 1024, 2);
                        } else {
                            // DEBUG INFO
                            \Log::info('Admin: File not found in storage', [
                                'submission_id' => $submission->id,
                                'file_path' => $submission->file_path,
                                'check_path' => $checkPath,
                                'storage_path' => storage_path('app/private/' . $checkPath),
                                'file_exists_check' => file_exists(storage_path('app/private/' . $checkPath))
                            ]);
                        }
                        
                        $iconClass = 'bi-file-earmark text-muted';
                        if (isset($extension)) {
                            $iconClass = match($extension) {
                                'pdf' => 'bi-file-earmark-pdf text-danger',
                                'doc', 'docx' => 'bi-file-earmark-word text-primary',
                                'xls', 'xlsx' => 'bi-file-earmark-excel text-success',
                                'ppt', 'pptx' => 'bi-file-earmark-ppt text-warning',
                                'zip', 'rar', '7z' => 'bi-file-earmark-zip text-secondary',
                                default => 'bi-file-earmark text-muted'
                            };
                        }
                    @endphp
                    
                    @if($fileExists)
                        <div class="text-center mb-3">
                            <i class="{{ $iconClass }} icon-4rem"></i>
                        </div>
                        
                        <div class="text-center">
                            <h6 class="fw-bold">{{ basename($submission->file_path) }}</h6>
                            <p class="text-muted">
                                Định dạng: <span class="badge bg-secondary">{{ strtoupper($extension) }}</span>
                                • Kích thước: {{ $fileSizeMB }} MB
                            </p>
                            <p class="text-muted small">
                                <i class="bi bi-folder me-1"></i>Đường dẫn: <code>{{ $submission->file_path }}</code>
                            </p>
                            
                            <div class="d-flex gap-2 justify-content-center mb-3">
                                <!-- DOWNLOAD ONLY -->
                                <a href="{{ route('admin.submissions.download', $submission->id) }}" 
                                   class="btn btn-secondary-clean">
                                    <i class="bi bi-download me-1"></i>Tải xuống
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-exclamation-triangle text-warning icon-4rem"></i>
                            <h6 class="mt-3 text-warning">⚠️ File không tồn tại</h6>
                            <div class="alert alert-warning mt-3">
                                <strong>Thông tin debug:</strong><br>
                                <small>Database path: <code>{{ $submission->file_path }}</code></small><br>
                                <small>Storage path: <code>{{ storage_path('app/' . $submission->file_path) }}</code></small><br>
                                <small>File exists: {{ file_exists(storage_path('app/' . $submission->file_path)) ? 'YES ✅' : 'NO ❌' }}</small><br>
                                @if($submission->original_filename)
                                    <small>Original name: <code>{{ $submission->original_filename }}</code></small><br>
                                @endif
                                <small>Submission ID: {{ $submission->id }}</small><br>
                                <small>Uploaded at: {{ $submission->submitted_at }}</small>
                            </div>
                            <p class="text-muted">File có thể đã bị xóa, di chuyển hoặc tên thư mục thay đổi</p>
                        </div>
                    @endif
                @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-file-x icon-4rem"></i>
                        <h6 class="mt-3">Không có file đính kèm</h6>
                        <p class="text-muted">Submission này không có file path trong database</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Admin Feedback Form - BỎ ADMIN_NOTES -->
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-chat-text me-2"></i>Đánh giá và Feedback</div>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.submissions.feedback', $submission->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="feedback" class="form-label fw-semibold">Feedback chi tiết cho sinh viên</label>
                        <textarea class="form-control" id="feedback" name="feedback" rows="6" 
                                  placeholder="Nhập feedback chi tiết cho bài nộp này...">{{ old('feedback', $submission->feedback) }}</textarea>
                        <small class="text-muted">Feedback này sẽ hiển thị cho sinh viên</small>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary-clean me-2">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                        <button type="submit" class="btn btn-primary-clean">
                            <i class="bi bi-floppy me-1"></i>Lưu feedback
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Current Status -->
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-activity me-2"></i>Trạng thái hiện tại</div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    @if($submission->feedback)
                        <i class="bi bi-check-circle-fill text-success icon-3rem"></i>
                        <div class="mt-2">
                            <span class="badge bg-success">Đã có feedback</span>
                        </div>
                    @else
                        <i class="bi bi-hourglass-split text-danger icon-3rem"></i>
                        <div class="mt-2">
                            <span class="badge bg-danger">Chờ feedback</span>
                        </div>
                    @endif
                </div>

                @if($submission->feedback_at)
                    <hr>
                    <div class="small text-muted">
                        <div><strong>Feedback lần cuối:</strong></div>
                        <div>{{ $submission->feedback_at->format('d/m/Y H:i') }}</div>
                        <div>{{ $submission->feedback_at->diffForHumans() }}</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Project Overview -->
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-diagram-3 me-2"></i>Tổng quan dự án</div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Tiến độ dự án:</strong>
                    @php
                        $totalSubmissions = $submission->project->submissions->count();
                        $withFeedback = $submission->project->submissions->whereNotNull('feedback')->count();
                        $progress = $totalSubmissions > 0 ? round(($withFeedback / $totalSubmissions) * 100) : 0;
                    @endphp
                    <div class="progress mt-2">
                        <div class="progress-bar" style="width: {{ $progress }}%">{{ $progress }}%</div>
                    </div>
                </div>
                
                <div class="small">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Tổng bài nộp:</span>
                        <strong>{{ $totalSubmissions }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Có feedback:</span>
                        <strong>{{ $withFeedback }}</strong>
                    </div>
                    @if($submission->project->final_grade)
                        <div class="d-flex justify-content-between">
                            <span>Điểm cuối:</span>
                            <strong class="text-success">{{ number_format($submission->project->final_grade, 1) }}/10</strong>
                        </div>
                    @endif
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('admin.projects.show', $submission->project->id) }}" 
                       class="btn btn-secondary-clean btn-sm w-100">
                        <i class="bi bi-eye me-1"></i>Xem chi tiết dự án
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-lightning me-2"></i>Thao tác nhanh</div>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if($submission->file_path && \Storage::exists($submission->file_path))
                        <a href="{{ route('admin.submissions.download', $submission->id) }}" 
                           class="btn btn-secondary-clean btn-sm">
                            <i class="bi bi-download me-1"></i>Tải file
                        </a>
                    @endif
                    
                    <a href="{{ route('admin.submissions.index', ['batch_id' => $submission->project->batch_id]) }}" 
                       class="btn btn-secondary-clean btn-sm">
                        <i class="bi bi-list me-1"></i>Bài nộp cùng đợt
                    </a>
                    
                    <a href="{{ route('admin.submissions.index', ['milestone_type' => strtolower($submission->milestone->name)]) }}" 
                       class="btn btn-secondary-clean btn-sm">
                        <i class="bi bi-collection me-1"></i>Bài nộp cùng loại
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview and inline view removed: download only -->

@endsection