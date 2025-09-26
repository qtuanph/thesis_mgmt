{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\submissions\index.blade.php --}}
@extends('layouts.admin_dashboard')

@section('page-title', 'Quản lý Bài nộp - Admin')
@section('nav-submissions', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-file-earmark-arrow-up me-3"></i>QUẢN LÝ BÀI NỘP
    </h1>
    <p class="lead text-muted">Xem và đánh giá tất cả bài nộp của sinh viên</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-file-earmark text-danger fs-1 mb-2"></i>
                <h4 class="fw-bold text-danger">{{ $stats['total'] }}</h4>
                <small class="text-muted">Tổng bài nộp</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-award text-success fs-1 mb-2"></i>
                <h4 class="fw-bold text-success">{{ $stats['graded'] }}</h4>
                <small class="text-muted">Có feedback</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-hourglass-split text-warning fs-1 mb-2"></i>
                <h4 class="fw-bold text-warning">{{ $stats['ungraded'] }}</h4>
                <small class="text-muted">Chưa có feedback</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-chat-text text-info fs-1 mb-2"></i>
                <h4 class="fw-bold text-info">{{ $stats['has_feedback'] }}</h4>
                <small class="text-muted">Có feedback</small>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-eye text-secondary fs-1 mb-2"></i>
                <h4 class="fw-bold text-secondary">{{ $stats['pending_review'] }}</h4>
                <small class="text-muted">Chờ đánh giá</small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" action="{{ route('admin.submissions.index') }}">
            <div class="row g-3">
                <div class="col-md-2">
                    <select name="batch_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả đợt</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="milestone_type" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả loại</option>
                        @foreach($milestoneTypes as $key => $value)
                            <option value="{{ $key }}" {{ request('milestone_type') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="graded" {{ request('status') == 'graded' ? 'selected' : '' }}>Có feedback</option>
                        <option value="ungraded" {{ request('status') == 'ungraded' ? 'selected' : '' }}>Chưa có feedback</option>
                        <option value="has_feedback" {{ request('status') == 'has_feedback' ? 'selected' : '' }}>Có feedback</option>
                        <option value="no_feedback" {{ request('status') == 'no_feedback' ? 'selected' : '' }}>Chưa có feedback</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Tìm theo sinh viên, đồ án..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.submissions.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Submissions List -->
@if($submissions->count() > 0)
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-white mb-0">
                <i class="bi bi-list me-2"></i>Danh sách bài nộp ({{ $submissions->total() }})
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="20%">Sinh viên</th>
                            <th width="25%">Đồ án</th>
                            <th width="15%">Loại bài nộp</th>
                            <th width="10%">Điểm</th>
                            <th width="10%">Trạng thái</th>
                            <th width="15%">Thời gian nộp</th>
                            <th width="5%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($submissions as $submission)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $submission->project->student->display_name ?? $submission->project->student->username }}</div>
                                    <small class="text-muted">{{ $submission->project->student->username }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ Str::limit($submission->project->title, 30) }}</div>
                                    <small class="text-muted">{{ $submission->project->code }}</small>
                                    @if($submission->project->supervisor1)
                                        <br><small class="text-muted">GVHD: {{ $submission->project->supervisor1->display_name ?? $submission->project->supervisor1->username }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $submission->milestone->name }}</span>
                                    <br><small class="text-muted">{{ $submission->project->batch->code }}</small>
                                </td>
                                <td>
                                    @if($submission->grade !== null)
                                        <span class="badge bg-success">{{ number_format($submission->grade, 1) }}/10</span>
                                    @else
                                        <span class="badge bg-secondary">Chưa chấm</span>
                                    @endif
                                </td>
                                <td>
                                    @if($submission->feedback)
                                        <span class="badge bg-success">Có feedback</span>
                                    @else
                                        <span class="badge bg-secondary">Chưa có feedback</span>
                                    @endif
                                </td>
                                <td>
                                    @if($submission->feedback)
                                        <span class="badge bg-success">Có feedback</span>
                                    @else
                                        <span class="badge bg-danger">Chờ feedback</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group-vertical btn-group-sm">
                                        <a href="{{ route('admin.submissions.show', $submission->id) }}" 
                                           class="btn btn-outline-primary btn-sm" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.submissions.download', $submission->id) }}" 
                                           class="btn btn-outline-success btn-sm" title="Tải file">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $submissions->appends(request()->query())->links() }}
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-file-earmark text-muted" style="font-size: 4rem;"></i>
        <h5 class="mt-3 text-muted">Không có bài nộp nào</h5>
        <p class="text-muted">
            @if(request()->hasAny(['batch_id', 'milestone_type', 'status', 'search']))
                Không tìm thấy bài nộp phù hợp với bộ lọc.
            @else
                Chưa có sinh viên nào nộp bài.
            @endif
        </p>
    </div>
@endif

@endsection