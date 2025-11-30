{{-- Timeline Alert Component --}}
{{-- Usage: @include('student.registration._timeline_alert', ['milestoneAccess' => $milestoneAccess, 'actionType' => 'đăng ký GVHD']) --}}

@if(isset($milestoneAccess) && !$milestoneAccess['canAccess'])
    @if($milestoneAccess['status'] === 'not_started')
        <div class="alert alert-warning">
            <div class="d-flex align-items-start">
                <i class="bi bi-clock-history me-3" style="font-size: 2rem;"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-2">
                        <i class="bi bi-hourglass-split me-1"></i>Chưa đến thời gian {{ $actionType ?? 'thực hiện' }}
                    </h5>
                    <p class="mb-2">
                        {{ ucfirst($actionType ?? 'Thao tác') }} sẽ mở từ 
                        <strong>{{ \Carbon\Carbon::parse($milestoneAccess['start_date'])->format('d/m/Y') }}</strong>
                        đến 
                        <strong>{{ \Carbon\Carbon::parse($milestoneAccess['end_date'])->format('d/m/Y') }}</strong>
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning">
                            Còn <strong>{{ abs($milestoneAccess['days_until']) }}</strong> ngày nữa
                        </span>
                        <small class="text-muted">
                            (từ {{ \Carbon\Carbon::today()->format('d/m/Y') }})
                        </small>
                    </div>
                </div>
            </div>
        </div>
    @elseif($milestoneAccess['status'] === 'ended')
        <div class="alert alert-danger">
            <div class="d-flex align-items-start">
                <i class="bi bi-x-circle-fill me-3" style="font-size: 2rem;"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-2">Đã hết thời gian {{ $actionType ?? 'thực hiện' }}</h5>
                    <p class="mb-2">
                        Thời gian đã kết thúc vào 
                        <strong>{{ \Carbon\Carbon::parse($milestoneAccess['end_date'])->format('d/m/Y H:i') }}</strong>
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Vui lòng liên hệ phòng đào tạo hoặc giảng viên hướng dẫn để được hỗ trợ.
                    </p>
                </div>
            </div>
        </div>
    @elseif($milestoneAccess['status'] === 'not_configured')
        <div class="alert alert-danger">
            <div class="d-flex align-items-start">
                <i class="bi bi-exclamation-triangle-fill me-3" style="font-size: 2rem;"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-2">Lỗi cấu hình</h5>
                    <p class="mb-0">{{ $milestoneAccess['message'] }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="text-center mt-4">
        <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean btn-lg">
            <i class="bi bi-house-door me-2"></i>Quay lại Dashboard
        </a>
    </div>
@endif
