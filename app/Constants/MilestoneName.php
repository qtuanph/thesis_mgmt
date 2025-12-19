<?php

namespace App\Constants;

class MilestoneName
{
    const REGISTRATION = 'Đăng ký nguyện vọng làm đồ án';

    const SUPERVISOR_ASSIGNMENT = 'Phân công giảng viên hướng dẫn';

    const PROPOSAL_SUBMISSION = 'Nộp đề cương';

    const THESIS_SUBMISSION = 'Nộp đồ án';

    const DEFENSE_REVIEW = 'Phản biện';

    const THESIS_DEFENSE = 'Bảo vệ đồ án';

    const COUNCIL_GRADE_UPDATE = 'Cập nhật điểm từ hội đồng';

    /**
     * Get all standard milestones in order
     */
    public static function all()
    {
        return [
            self::REGISTRATION,
            self::SUPERVISOR_ASSIGNMENT,
            self::PROPOSAL_SUBMISSION,
            self::THESIS_SUBMISSION,
            self::DEFENSE_REVIEW,
            self::THESIS_DEFENSE,
            self::COUNCIL_GRADE_UPDATE,
        ];
    }
}
