<div class="card-clean mb-4">
    <div class="card-body">
        <div class="row text-center">
            {{-- Step 1 --}}
            <div class="col-md-4">
                <a href="{{ route('student.register.index', ['step' => 1]) }}" class="text-decoration-none text-dark">
                    <div class="p-3">
                        @if($currentStep == 1)
                            <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 1: Chọn đợt đồ án</div>
                            <span class="badge bg-primary mt-1">Đang chọn</span>
                        @else
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 1: Chọn đợt đồ án</div>
                            <span class="badge bg-success mt-1">Hoàn thành</span>
                        @endif
                    </div>
                </a>
            </div>

            {{-- Step 2 --}}
            <div class="col-md-4">
                @if($currentStep >= 2 || (isset($maxStep) && $maxStep >= 2))
                    <a href="{{ route('student.register.index', ['step' => 2]) }}" class="text-decoration-none text-dark">
                @else
                        <div class="text-muted">
                    @endif
                        <div class="p-3">
                            @if($currentStep == 2)
                                <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                                <div class="mt-2 fw-semibold">Bước 2: Chọn giảng viên</div>
                                <span class="badge bg-primary mt-1">Đang chọn</span>
                            @elseif($currentStep > 2)
                                <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                                <div class="mt-2 fw-semibold">Bước 2: Chọn giảng viên</div>
                                <span class="badge bg-success mt-1">Hoàn thành</span>
                            @else
                                <i class="bi bi-circle text-secondary" style="font-size: 2rem;"></i>
                                <div class="mt-2 fw-semibold">Bước 2: Chọn giảng viên</div>
                                <span class="badge bg-secondary mt-1">Chờ</span>
                            @endif
                        </div>
                        @if($currentStep >= 2 || (isset($maxStep) && $maxStep >= 2))
                            </a>
                        @else
                    </div>
                @endif
        </div>

        {{-- Step 3 --}}
        <div class="col-md-4">
            @if($currentStep >= 3 || (isset($maxStep) && $maxStep >= 3))
                <a href="{{ route('student.register.index', ['step' => 3]) }}" class="text-decoration-none text-dark">
            @else
                    <div class="text-muted">
                @endif
                    <div class="p-3">
                        @if($currentStep == 3)
                            <i class="bi bi-circle-fill text-primary" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 3: Đăng ký đề tài</div>
                            <span class="badge bg-primary mt-1">Đang điền</span>
                        @elseif($currentStep > 3)
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 3: Đăng ký đề tài</div>
                            <span class="badge bg-success mt-1">Hoàn thành</span>
                        @else
                            <i class="bi bi-circle text-secondary" style="font-size: 2rem;"></i>
                            <div class="mt-2 fw-semibold">Bước 3: Đăng ký đề tài</div>
                            <span class="badge bg-secondary mt-1">Chờ</span>
                        @endif
                    </div>
                    @if($currentStep >= 3 || (isset($maxStep) && $maxStep >= 3))
                        </a>
                    @else
                </div>
            @endif
    </div>
</div>
</div>
</div>