@extends('layouts.admin_dashboard')

@section('page-title', 'Quản lý Đề cương - Admin')
@section('nav-proposals', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-file-earmark-word-fill me-3"></i>QUẢN LÝ ĐỀ CƯƠNG
    </h1>
    <p class="lead text-muted">Quản lý đề cương đồ án do sinh viên nộp</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-funnel-fill me-2"></i>Bộ lọc đề cương
        </h5>
    </div>
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.proposals.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Đợt đồ án</label>
                    <select name="batch_id" class="form-select">
                        <option value="">Tất cả đợt</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->code }} - {{ $batch->semester->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Trạng thái feedback</label>
                    <select name="feedback_status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="pending" {{ request('feedback_status') == 'pending' ? 'selected' : '' }}>
                            Chưa feedback
                        </option>
                        <option value="completed" {{ request('feedback_status') == 'completed' ? 'selected' : '' }}>
                            Đã feedback
                        </option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-search me-1"></i>Lọc
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Proposals List -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-list-check me-2"></i>Danh sách đề cương ({{ $proposals->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        @if($proposals->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Sinh viên</th>
                            <th>Đề tài</th>
                            <th>GVHD</th>
                            <th>Đợt</th>
                            <th>Ngày nộp</th>
                            <th>File</th>
                            <th>Feedback</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proposals as $proposal)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $proposal->project->student->display_name ?? $proposal->project->student->username }}</strong>
                                    </div>
                                    <small class="text-muted">{{ $proposal->project->student->username }}</small>
                                </td>
                                <td>
                                    <div class="text-wrap" style="max-width: 250px;">
                                        <strong>{{ $proposal->project->code }}</strong><br>
                                        {{ Str::limit($proposal->project->title, 100) }}
                                    </div>
                                </td>
                                <td>
                                    @if($proposal->project->supervisor)
                                        <div>{{ $proposal->project->supervisor->display_name ?? $proposal->project->supervisor->username }}</div>
                                    @else
                                        <span class="text-muted">Chưa phân công</span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $proposal->project->batch->code }}</div>
                                    <small class="text-muted">{{ $proposal->project->batch->semester->name }}</small>
                                </td>
                                <td>
                                    <div>{{ $proposal->submitted_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $proposal->submitted_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <button class="btn btn-outline-primary btn-sm" onclick="downloadFile('{{ $proposal->file_path }}')">
                                        <i class="bi bi-download me-1"></i>
                                        @php
                                            $fileName = basename($proposal->file_path);
                                            $extension = pathinfo($fileName, PATHINFO_EXTENSION);
                                        @endphp
                                        {{ strtoupper($extension) }}
                                    </button>
                                </td>
                                <td>
                                    @if($proposal->feedback)
                                        <span class="badge bg-success">Đã feedback</span>
                                        <br><small class="text-muted">{{ $proposal->feedback_at?->format('d/m/Y') }}</small>
                                    @else
                                        <span class="badge bg-warning">Chưa feedback</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.proposals.show', $proposal->id) }}" 
                                           class="btn btn-outline-primary btn-sm" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(!$proposal->feedback)
                                            <button class="btn btn-outline-success btn-sm" 
                                                    onclick="provideFeedback({{ $proposal->id }})" title="Feedback">
                                                <i class="bi bi-chat-dots"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $proposals->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-file-earmark-word text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3">Không tìm thấy đề cương nào</h5>
                <p class="text-muted">Sinh viên chưa nộp đề cương hoặc thử thay đổi bộ lọc</p>
            </div>
        @endif
    </div>
</div>

<script>
function downloadFile(filePath) {
    window.open(`/storage/${filePath}`, '_blank');
}

function provideFeedback(id) {
    // TODO: Implement feedback modal
    alert('Chức năng feedback sẽ được triển khai sau');
}
</script>

@endsection
