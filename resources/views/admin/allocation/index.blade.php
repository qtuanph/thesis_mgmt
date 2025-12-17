@extends('layouts.admin_layout')

@section('page-title', 'Phân công đồ án')
@section('nav-allocation', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>Bảng phân công hướng dẫn</h1>
            <div class="breadcrumb-text">Quản trị / Phân công</div>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.allocation.index') }}" method="GET">
                <select name="batch_id" class="form-select" onchange="this.form.submit()" style="min-width: 250px;">
                    <option value="">-- Chọn đợt đồ án --</option>
                    @foreach($batches as $b)
                        <option value="{{ $b->id }}" {{ isset($batch) && $batch->id == $b->id ? 'selected' : '' }}>
                            {{ $b->name }} ({{ $b->code }})
                        </option>
                    @endforeach
                </select>
            </form>
            
            @if(isset($stats['unassigned']) && $stats['unassigned'] > 0 && isset($canAllocate) && $canAllocate)
                <form action="{{ route('admin.allocation.auto-assign', $batch->id) }}" method="POST" 
                      onsubmit="return confirm('Bạn có chắc chắn muốn phân công tự động cho tất cả sinh viên còn lại?');">
                    @csrf
                    <button type="submit" class="btn btn-primary-clean">
                        <i class="bi bi-lightning-charge me-1"></i> Phân công tự động
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if($batch)
    <div class="mt-3 pt-3 border-top-soft">
        <div class="row g-2">
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                     <div class="fs-075 text-muted-600">Tổng sinh viên</div>
                     <div class="fw-semibold text-primary icon-2rem">{{ $stats['total_students'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                     <div class="fs-075 text-muted-600">Đã phân công</div>
                     <div class="fw-semibold text-success icon-2rem">{{ $stats['assigned'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                     <div class="fs-075 text-muted-600">Chưa phân công</div>
                     <div class="fw-semibold text-warning icon-2rem">{{ $stats['unassigned'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-body-tertiary border-soft rounded-2 p-2 text-center">
                     <div class="fs-075 text-muted-600">Trung bình / GV</div>
                     <div class="fw-semibold text-info icon-2rem">{{ $stats['avg_load'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@if(!$batch)
    <div class="alert alert-info text-center">
        <i class="bi bi-info-circle me-2"></i>Vui lòng chọn đợt đồ án để xem bảng phân công.
    </div>
@else

    <!-- Info / Actions -->
    @if(isset($canAllocate) && !$canAllocate)
        <div class="alert alert-warning d-flex align-items-center mb-3">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>
                <strong>Chưa đến thời gian phân công hoặc thời gian đã kết thúc!</strong>
                @if(isset($allocationMilestone))
                    <div class="small">Lịch phân công: {{ $allocationMilestone->start_date }} đến {{ $allocationMilestone->end_date }}</div>
                @else
                    <div class="small">Chưa cấu hình lịch phân công cho đợt này.</div>
                @endif
            </div>
        </div>
    @endif

    <div class="card-clean">
        <div class="card-header-clean">
            <div class="section-title">Danh sách sinh viên & Kết quả phân công</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-clean mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Sinh viên</th>
                            <th>Lớp/Ngành</th>
                            <th>NV 1</th>
                            <th>NV 2</th>
                            <th>GVHD 1 (Chính)</th>
                            <th>GVHD 2 (Phụ)</th>
                            <th>Trạng thái</th>
                            <th class="text-end pe-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($students->isEmpty())
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                    Chưa có sinh viên nào trong đợt này.
                                </td>
                            </tr>
                        @else
                            @foreach($students as $student)
                                @php
                                    $aspiration = $student->aspirations ? $student->aspirations->first() : null;
                                    $project = $student->projects;
                                    $assigned = $project ? $project->supervisor1 : null;
                                    $assigned2 = $project ? $project->supervisor2 : null;
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-40 bg-brand-soft rounded-circle text-brand fw-bold d-flex justify-content-center align-items-center me-3">
                                                {{ substr($student->display_name, 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold fs-0875">{{ $student->display_name }}</h6>
                                                <small class="text-muted">{{ $student->username }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fs-0875">{{ $student->class }}</div>
                                        <small class="text-muted">{{ $student->major }}</small>
                                    </td>
                                    <td>
                                        <span class="small text-muted fw-bold">{{ $aspiration->lecturer1?->display_name ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $aspiration->lecturer2?->display_name ?? '-' }}</span>
                                    </td>
                                    <td>
                                        @if($assigned)
                                            <div class="d-flex align-items-center text-success">
                                                <i class="bi bi-person-check-fill me-2"></i>
                                                <span class="fw-bold fs-0875">{{ $assigned->display_name }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted fs-0875">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($assigned2)
                                            <div class="d-flex align-items-center text-primary">
                                                <i class="bi bi-person-plus-fill me-2"></i>
                                                <span class="fw-bold fs-0875">{{ $assigned2->display_name }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted fs-0875 fst-italic">Không có</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($assigned || $assigned2)
                                            <span class="badge badge-verified">Đã phân công</span>
                                        @else 
                                            <span class="badge badge-unverified">Chưa phân công</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-secondary-clean" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#assignModal{{ $student->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <!-- Manual Assign Modal -->
                                        <div class="modal fade" id="assignModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content text-start rounded-12">
                                                    <div class="modal-header border-bottom-soft">
                                                        <h5 class="modal-title fs-0875 fw-bold">Phân công cho: {{ $student->display_name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('admin.allocation.manual-assign', $batch->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                        <div class="modal-body">
                                                            @if($aspiration)
                                                                <div class="mb-3 p-3 bg-brand-soft rounded-2 border border-brand border-opacity-25">
                                                                    <label class="form-label fw-bold text-brand small text-uppercase mb-2">
                                                                        <i class="bi bi-heart me-1"></i>Nguyện vọng sinh viên
                                                                    </label>
                                                                    <div class="d-flex justify-content-between small mb-1">
                                                                        <span class="text-muted-600">Nguyện vọng 1:</span>
                                                                        <span class="fw-bold">{{ $aspiration->lecturer1?->display_name ?? 'Không chọn' }}</span>
                                                                    </div>
                                                                    <div class="d-flex justify-content-between small">
                                                                        <span class="text-muted-600">Nguyện vọng 2:</span>
                                                                        <span class="fw-bold">{{ $aspiration->lecturer2?->display_name ?? 'Không chọn' }}</span>
                                                                    </div>
                                                                    @if($aspiration->note)
                                                                        <div class="mt-2 text-muted small fst-italic border-top-soft pt-2">
                                                                            <i class="bi bi-quote me-1"></i>{{ $aspiration->note }}
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @endif

                                                            <div class="mb-3">
                                                                <label class="form-label">GVHD 1 (Chính)</label>
                                                                <select name="lecturer_id_1" class="form-select">
                                                                    <option value="">-- Chọn Giảng viên --</option>
                                                                    @foreach($lecturers as $lec)
                                                                        <option value="{{ $lec->id }}" 
                                                                            {{ ($assigned && $assigned->id == $lec->id) ? 'selected' : '' }}>
                                                                            {{ $lec->display_name }} (Đang hướng dẫn: {{ $lec->assigned_count }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">GVHD 2 (Phụ)</label>
                                                                <select name="lecturer_id_2" class="form-select">
                                                                    <option value="">-- Không phân công --</option>
                                                                    @foreach($lecturers as $lec)
                                                                        <option value="{{ $lec->id }}" 
                                                                            {{ ($assigned2 && $assigned2->id == $lec->id) ? 'selected' : '' }}>
                                                                            {{ $lec->display_name }} (Đang hướng dẫn: {{ $lec->assigned_count }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-top-soft bg-body-tertiary">
                                                            <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Hủy</button>
                                                            <button type="submit" class="btn btn-primary-clean">Lưu phân công</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

</div>
@endsection
