@extends('layouts.admin_dashboard')

@section('page-title', 'Báo cáo Nộp bài')
@section('nav-reports-submissions', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #0d6efd;">
        <i class="bi bi-file-earmark-bar-graph me-3"></i>BÁO CÁO NỘP BÀI
    </h1>
    <p class="lead text-muted">Thống kê chi tiết các bài nộp của sinh viên</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="border-radius: 15px; border-left: 5px solid #0d6efd;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-files text-primary" style="font-size: 2.5rem;"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="fw-bold mb-0">{{ $stats['total'] }}</h3>
                        <p class="text-muted mb-0">Tổng bài nộp</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="border-radius: 15px; border-left: 5px solid #198754;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-check-circle text-success" style="font-size: 2.5rem;"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="fw-bold mb-0">{{ $stats['with_feedback'] }}</h3>
                        <p class="text-muted mb-0">Đã có feedback</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="border-radius: 15px; border-left: 5px solid #ffc107;">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="bi bi-hourglass-split text-warning" style="font-size: 2.5rem;"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h3 class="fw-bold mb-0">{{ $stats['without_feedback'] }}</h3>
                        <p class="text-muted mb-0">Chờ feedback</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="bi bi-funnel me-2"></i>Bộ lọc</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.submissions') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small">Đợt đồ án</label>
                    <select name="batch_id" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->code }} - {{ $batch->semester->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Từ ngày</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Đến ngày</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Trạng thái feedback</label>
                    <select name="feedback_status" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        <option value="has_feedback" {{ request('feedback_status') == 'has_feedback' ? 'selected' : '' }}>Có feedback</option>
                        <option value="no_feedback" {{ request('feedback_status') == 'no_feedback' ? 'selected' : '' }}>Chưa có</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="bi bi-search me-1"></i>Lọc
                        </button>
                        <a href="{{ route('admin.reports.submissions') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Submissions Table -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-list me-2"></i>Chi tiết Bài nộp ({{ $submissions->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="15%">Sinh viên</th>
                        <th width="20%">Đồ án</th>
                        <th width="15%">Milestone</th>
                        <th width="15%">Thời gian nộp</th>
                        <th width="10%">Feedback</th>
                        <th width="10%">File</th>
                        <th width="15%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $submission->project->student->display_name ?? $submission->project->student->username }}</div>
                                <small class="text-muted">{{ $submission->project->student->username }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($submission->project->title, 30) }}</div>
                                <small class="text-muted">{{ $submission->project->code }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $submission->milestone->name ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <small>{{ $submission->submitted_at->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>
                                @if($submission->feedback)
                                    <span class="badge bg-success">Có</span>
                                @else
                                    <span class="badge bg-secondary">Chưa có</span>
                                @endif
                            </td>
                            <td>
                                @if($submission->file_path)
                                    <i class="bi bi-file-earmark-check text-success"></i>
                                @else
                                    <i class="bi bi-file-earmark-x text-danger"></i>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.submissions.show', $submission->id) }}" 
                                       class="btn btn-outline-primary btn-sm" title="Xem chi tiết">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($submission->file_path)
                                        <a href="{{ route('admin.submissions.download', $submission->id) }}" 
                                           class="btn btn-outline-success btn-sm" title="Tải file">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-3">Không có dữ liệu</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($submissions->hasPages())
        <div class="card-footer bg-light">
            <div class="d-flex justify-content-center">
                {{ $submissions->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

@endsection
