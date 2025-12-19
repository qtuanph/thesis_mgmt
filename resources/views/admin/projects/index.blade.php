@extends('layouts.admin_layout')

@section('page-title', 'Danh sách Đồ án - Admin')
@section('nav-projects', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-1"><i class="bi bi-folder-fill me-2 text-danger"></i>Danh sách Đồ án</h1>
                <div class="breadcrumb-text">Quản lý tất cả đồ án tốt nghiệp trong hệ thống</div>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3 mb-0" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card text-center">
                <div class="icon-3rem text-primary mb-2"><i class="bi bi-folder"></i></div>
                <div class="h4 fw-bold mb-0">{{ number_format($stats['total']) }}</div>
                <div class="text-muted">Tổng đồ án</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card text-center">
                <div class="icon-3rem text-warning mb-2"><i class="bi bi-gear-fill"></i></div>
                <div class="h4 fw-bold mb-0">{{ number_format($stats['in_progress']) }}</div>
                <div class="text-muted">Đang thực hiện</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card text-center">
                <div class="icon-3rem text-success mb-2"><i class="bi bi-check-circle"></i></div>
                <div class="h4 fw-bold mb-0">{{ number_format($stats['completed']) }}</div>
                <div class="text-muted">Hoàn thành</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card text-center">
                <div class="icon-3rem text-info mb-2"><i class="bi bi-award"></i></div>
                <div class="h4 fw-bold mb-0">{{ number_format($stats['graded']) }}</div>
                <div class="text-muted">Đã chấm điểm</div>
            </div>
        </div>

    </div>

    <!-- Filter Card -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-funnel me-2"></i>Bộ lọc và Tìm kiếm</div>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-2">
                    <select name="semester_id" class="form-select" onchange="this.form.batch_id.value=''; this.form.submit()">
                        <option value="">Tất cả học kỳ</option>
                        @foreach($semesters as $semester)
                            <option value="{{ $semester->id }}" {{ (isset($semesterId) && $semesterId == $semester->id) ? 'selected' : '' }}>
                                {{ $semester->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="batch_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả đợt</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả trạng thái</option>
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="supervisor_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Tất cả GVHD</option>
                        @foreach($supervisors as $supervisor)
                            <option value="{{ $supervisor->id }}" {{ request('supervisor_id') == $supervisor->id ? 'selected' : '' }}>
                                {{ $supervisor->display_name ?? $supervisor->username }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm..."
                            value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Projects Table -->
    <div class="card-clean">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-list-ul me-2"></i>Danh sách đồ án ({{ $projects->total() }})</div>
        </div>
        <div class="card-body p-0">
            @if($projects->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-clean mb-0">
                        <thead>
                            <tr>
                                <th width="5%">STT</th>
                                <th width="12%">Mã đồ án</th>
                                <th width="15%">Sinh viên</th>
                                <th width="25%">Đề tài</th>
                                <th width="15%">GVHD</th>
                                <th width="8%">Bài nộp</th>
                                <th width="10%">Trạng thái</th>
                                <th width="8%">Điểm</th>
                                <th width="7%">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projects as $project)
                                <tr>
                                    <td class="text-center fw-bold text-secondary">{{ $projects->firstItem() + $loop->index }}</td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $project->code }}</div>
                                        <small class="text-muted">{{ $project->batch->name }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $project->student->display_name ?? $project->student->username }}</div>
                                        <small class="text-muted">{{ $project->student->username }}</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ Str::limit($project->title, 40) }}</div>
                                        <small class="text-muted">
                                            @if($project->is_public)
                                                <span class="badge bg-info">Public</span>
                                            @else
                                                <span class="badge bg-secondary">Private</span>
                                            @endif
                                        </small>
                                    </td>
                                    <td>
                                        <div class="small">
                                            @if($project->supervisor1)
                                                <i
                                                    class="bi bi-person me-1"></i>{{ Str::limit($project->supervisor1->display_name ?? $project->supervisor1->username, 20) }}
                                            @endif
                                            @if($project->supervisor2)
                                                <br><i
                                                    class="bi bi-person me-1"></i>{{ Str::limit($project->supervisor2->display_name ?? $project->supervisor2->username, 20) }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $totalSubmissions = $project->submission_count;
                                            $requiredSubmissions = count(\App\Models\Project::REQUIRED_MILESTONE_NAMES);
                                            $missingSubmissions = $requiredSubmissions - $totalSubmissions;
                                        @endphp
                                        <span
                                            class="fw-bold {{ $totalSubmissions >= $requiredSubmissions ? 'text-success' : 'text-danger' }}">
                                            {{ $totalSubmissions }}/{{ $requiredSubmissions }}
                                        </span>
                                        @if($missingSubmissions > 0)
                                            <br><small class="text-danger">Thiếu {{ $missingSubmissions }} bài</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'draft' => 'secondary',
                                                'in_progress' => 'primary',
                                                'submitted' => 'info',
                                                'graded' => 'success',
                                                'completed' => 'success',
                                                'archived' => 'dark'
                                            ];
                                            $statusLabels = [
                                                'draft' => 'Nháp',
                                                'in_progress' => 'Đang thực hiện',
                                                'submitted' => 'Đã nộp',
                                                'graded' => 'Đã chấm',
                                                'completed' => 'Hoàn thành',
                                                'archived' => 'Lưu trữ'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusColors[$project->status] ?? 'secondary' }}">
                                            {{ $statusLabels[$project->status] ?? $project->status }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($project->final_grade !== null)
                                            @php
                                                $gradeColor = 'success';
                                                if ($project->final_grade < 5.0)
                                                    $gradeColor = 'danger';
                                                elseif ($project->final_grade < 7.0)
                                                    $gradeColor = 'warning';
                                            @endphp
                                            <span class="badge bg-{{ $gradeColor }}">
                                                {{ number_format($project->final_grade, 1) }}/10
                                            </span>
                                        @else
                                            <span class="text-muted">Chưa đủ bài</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.projects.show', $project->id) }}"
                                                class="btn btn-secondary-clean btn-sm" title="Xem chi tiết">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center p-3">
                    <div class="text-muted">
                        Hiển thị {{ $projects->firstItem() }} - {{ $projects->lastItem() }}
                        trong tổng số {{ $projects->total() }} đồ án
                    </div>
                    {{ $projects->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-folder-x text-muted icon-4rem"></i>
                    <h5 class="mt-3 text-muted">Không có đồ án nào</h5>
                    <p class="text-muted">Không tìm thấy đồ án nào phù hợp với bộ lọc</p>
                </div>
            @endif
        </div>
    </div>

@endsection