{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\submissions\index.blade.php --}}
@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Bài nộp - Admin')
@section('nav-submissions', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">Quản lý bài nộp</h1>
            <div class="breadcrumb-text">Quản trị / Bài nộp</div>
        </div>
    </div>
    <div class="mt-3 text-muted fs-0875">Xem và đánh giá tất cả bài nộp của sinh viên</div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics, neutral style -->
<div class="row g-2 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="fs-075 text-muted-600">Tổng bài nộp</div>
            <div class="fw-semibold text-primary">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="fs-075 text-muted-600">Có feedback</div>
            <div class="fw-semibold text-success">{{ $stats['with_feedback'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="fs-075 text-muted-600">Chưa có feedback</div>
            <div class="fw-semibold text-warning">{{ $stats['no_feedback'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="fs-075 text-muted-600">Đồ án có điểm</div>
            <div class="fw-semibold text-info">{{ $stats['graded_projects'] }}</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <div class="section-title">Lọc và tìm kiếm</div>
    </div>
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.submissions.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Đợt</label>
                    <select name="batch_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả đợt</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Loại mốc</label>
                    <select name="milestone_type" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả loại</option>
                        @foreach($milestoneTypes as $key => $value)
                            <option value="{{ $key }}" {{ request('milestone_type') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        <option value="graded" {{ request('status') == 'graded' ? 'selected' : '' }}>Có feedback</option>
                        <option value="ungraded" {{ request('status') == 'ungraded' ? 'selected' : '' }}>Chưa có feedback</option>
                        <option value="has_feedback" {{ request('status') == 'has_feedback' ? 'selected' : '' }}>Có feedback</option>
                        <option value="no_feedback" {{ request('status') == 'no_feedback' ? 'selected' : '' }}>Chưa có feedback</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tìm kiếm</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Sinh viên, đồ án..." 
                               value="{{ request('search') }}">
                        <button class="btn btn-secondary-clean" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('admin.submissions.index') }}" class="btn btn-secondary-clean">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Submissions List -->
@if($submissions->count() > 0)
    <div class="card-clean">
        <div class="card-header-clean d-flex justify-content-between align-items-center">
            <div class="section-title"><i class="bi bi-list me-2"></i>Danh sách bài nộp</div>
            <div class="text-muted fs-0875">{{ $submissions->total() }} kết quả</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 table-clean">
                    <thead>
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
                                        <span class="badge bg-danger">Chờ feedback</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.submissions.show', $submission->id) }}" class="btn btn-secondary-clean btn-sm" title="Xem chi tiết">
                                            Xem
                                        </a>
                                        <a href="{{ route('admin.submissions.download', $submission->id) }}" class="btn btn-primary-clean btn-sm" title="Tải file">
                                            Tải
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
        <i class="bi bi-file-earmark text-muted icon-4rem"></i>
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