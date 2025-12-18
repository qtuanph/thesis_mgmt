<!-- Show Semester Modal -->
<div class="modal fade" id="showSemesterModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Chi tiết học kỳ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Mã học kỳ:</strong> <span id="showCode"></span></p>
                        <p><strong>Tên học kỳ:</strong> <span id="showName"></span></p>
                        <p><strong>Loại học kỳ:</strong> <span id="showSemester"></span></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Năm học:</strong> <span id="showAcademicYear"></span></p>
                        <p><strong>Thời gian:</strong> <span id="showDates"></span></p>
                        <p><strong>Số đợt đồ án:</strong> <span id="showBatchCount" class="badge bg-info"></span></p>
                    </div>
                </div>

                <hr>

                <h6 class="fw-bold mb-3"><i class="bi bi-diagram-3 me-2"></i>Danh sách đợt đồ án</h6>
                <div class="table-responsive">
                    @php
                        $currentSemester = $semesters->first();
                    @endphp
                    @if($currentSemester && $currentSemester->batches->count() > 0)
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Mã đợt</th>
                                    <th>Tên đợt</th>
                                    <th>Thời gian</th>
                                    <th>Milestones</th>
                                </tr>
                            </thead>
                            <tbody id="modalBatchesBody">
                                <!-- Will be populated by JavaScript based on clicked semester -->
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted text-center" id="noBatchesMessage">Chưa có đợt đồ án nào</p>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-clean" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden template for batch rows -->
<template id="batchRowTemplate">
    <tr>
        <td class="batch-code"></td>
        <td class="batch-name"></td>
        <td class="batch-dates"></td>
        <td class="batch-milestones"></td>
    </tr>
</template>