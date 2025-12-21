<div class="card-clean mb-4">
    <div class="card-header-clean d-flex justify-content-between align-items-center">
        <div class="section-title">Bước 3: Thông tin đề tài đồ án</div>
        @if(isset($milestoneAccess) && $milestoneAccess['canAccess'])
            <span class="badge bg-primary">Đang mở</span>
        @else
            <span class="badge bg-warning">Chưa khả dụng</span>
        @endif
    </div>
    <div class="card-body">
        @if(isset($milestoneAccess) && !$milestoneAccess['canAccess'])
            {{-- Milestone Alert Logic --}}
            <div class="alert alert-warning">
                <i class="bi bi-clock-history me-2"></i><strong>Chưa đến thời gian hoặc đã hết hạn đăng ký đề tài.</strong>
            </div>
            <div class="text-center mt-3">
                <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean">Quay lại Dashboard</a>
            </div>
        @else
            <div class="alert alert-info mb-4">
                <i class="bi bi-info-circle-fill me-2"></i>
                <strong>Quan trọng:</strong> Sau khi hoàn tất bước này, hồ sơ đồ án sẽ được tạo và bạn không thể tự thay đổi
                thông tin quan trọng.
            </div>

            <form action="{{ route('student.register.topic.submit', $project->id) }}" method="POST" id="topicForm">
                @csrf
                <div class="row">
                    <div class="col-lg-10 mx-auto">
                        {{-- Title --}}
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold fs-5">Tên đề tài <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror"
                                id="title" name="title"
                                value="{{ old('title', in_array($project->title, ['Đang cập nhật đề tài', 'Chưa đặt tên đề tài']) ? '' : $project->title) }}"
                                placeholder="Nhập tên đề tài đồ án..." required maxlength="500" minlength="10">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="character-counter text-end small mt-1 text-muted" id="titleCounter">0/500</div>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold fs-5">Mô tả chi tiết <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                                name="description" rows="8" placeholder="Mô tả mục tiêu, phạm vi và công nghệ sử dụng..."
                                required
                                minlength="20">{{ old('description', in_array($project->description, ['Đề tài sẽ được cập nhật sau khi sinh viên điền thông tin', 'Chưa có mô tả']) ? '' : $project->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="character-counter text-end small mt-1 text-muted" id="descCounter">0/1000</div>
                        </div>

                        {{-- Privacy --}}
                        <div class="card-clean border border-primary mb-4 bg-soft-primary">
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_public" name="is_public"
                                        value="1" {{ old('is_public', $project->is_public) ? 'checked' : '' }}
                                        style="width: 20px; height: 20px;">
                                    <label class="form-check-label ms-2 fw-semibold" for="is_public">
                                        Cho phép công khai đồ án (nếu đạt kết quả tốt)
                                    </label>
                                </div>
                                <div class="ms-5 mt-1 text-muted small">
                                    Admin có thể đưa đồ án vào thư viện tham khảo nếu điểm số đạt mức quy định (B+).
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="status" value="in_progress">

                        <div class="d-flex justify-content-between align-items-center border-top pt-4">
                            <a href="{{ route('student.register.index', ['step' => 2]) }}"
                                class="btn btn-secondary-clean btn-lg">
                                <i class="bi bi-arrow-left me-2"></i>Quay lại Bước 2
                            </a>
                            <button type="submit" class="btn btn-primary-clean btn-lg" id="submitBtn">
                                <i class="bi bi-check-circle me-2"></i>Hoàn tất đăng ký
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const titleInput = document.getElementById('title');
                    const descInput = document.getElementById('description');
                    const titleCounter = document.getElementById('titleCounter');
                    const descCounter = document.getElementById('descCounter');

                    function updateCounter(input, counter, max) {
                        counter.textContent = `${input.value.length}/${max}`;
                    }

                    if (titleInput) titleInput.addEventListener('input', () => updateCounter(titleInput, titleCounter, 500));
                    if (descInput) descInput.addEventListener('input', () => updateCounter(descInput, descCounter, 1000));

                    // Init
                    if (titleInput) updateCounter(titleInput, titleCounter, 500);
                    if (descInput) updateCounter(descInput, descCounter, 1000);
                });
            </script>
        @endif
    </div>
</div>