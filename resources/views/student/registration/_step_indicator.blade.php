{{-- Step Indicator Component --}}
{{-- Usage: @include('student.registration._step_indicator', ['currentStep' => 1|2|3|'completed']) --}}

<div class="card-clean mb-4">
    <div class="card-body">
        <div class="row text-center">
            {{-- Step 1 --}}
            <div class="col-md-4">
                <div class="p-3">
                    @if($currentStep == 1)
                        <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                    @else
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                    @endif
                    <div class="mt-2 fw-semibold">Bước 1: Chọn đợt đồ án</div>
                    <span class="badge {{ $currentStep == 1 ? 'bg-primary' : 'bg-success' }} mt-1">
                        {{ $currentStep == 1 ? 'Đang chọn' : 'Hoàn thành' }}
                    </span>
                </div>
            </div>

            {{-- Step 2 --}}
            <div class="col-md-4">
                <div class="p-3">
                    @if($currentStep == 1)
                        <i class="bi bi-circle text-secondary" style="font-size: 2rem;"></i>
                    @elseif($currentStep == 2)
                        <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                    @else
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                    @endif
                    <div class="mt-2 fw-semibold">Bước 2: Chọn giảng viên</div>
                    <span class="badge {{ $currentStep == 2 ? 'bg-primary' : ($currentStep > 2 ? 'bg-success' : 'bg-secondary') }} mt-1">
                        {{ $currentStep == 2 ? 'Đang chọn' : ($currentStep > 2 ? 'Hoàn thành' : 'Chờ') }}
                    </span>
                </div>
            </div>

            {{-- Step 3 --}}
            <div class="col-md-4">
                <div class="p-3">
                    @if($currentStep <= 2)
                        <i class="bi bi-circle text-secondary" style="font-size: 2rem;"></i>
                    @elseif($currentStep == 3)
                        <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                    @else
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                    @endif
                    <div class="mt-2 fw-semibold">Bước 3: Đăng ký đề tài</div>
                    <span class="badge {{ $currentStep == 3 ? 'bg-primary' : ($currentStep == 'completed' ? 'bg-success' : 'bg-secondary') }} mt-1">
                        {{ $currentStep == 3 ? 'Đang điền' : ($currentStep == 'completed' ? 'Hoàn thành' : 'Chờ') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
