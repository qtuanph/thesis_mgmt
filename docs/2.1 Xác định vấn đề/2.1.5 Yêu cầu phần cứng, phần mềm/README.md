# 2.1.5 Yêu cầu phần cứng, phần mềm

Cập nhật: 2025-11-06

## Môi trường phát triển (đề xuất)
- Hệ điều hành: Windows 10/11 (có thể dùng WSL2) hoặc Ubuntu 22.04+
- PHP: 8.2 trở lên; Composer 2.x
- Node.js: 18 LTS trở lên (Vite/esbuild)
- CSDL: MySQL 8.x hoặc PostgreSQL 14+
- Công cụ: Git, VS Code, trình duyệt Chrome/Edge

## Môi trường triển khai (tối thiểu)
- Máy chủ ứng dụng:
  - CPU: 2 vCPU; RAM: 4 GB (staging) / 8 GB+ (production)
  - Ổ đĩa: 20 GB+ (tùy dung lượng tệp nộp)
  - Hệ điều hành: Ubuntu 22.04 LTS (khuyến nghị) hoặc Windows Server 2019+
  - Web server: Nginx/Apache; PHP-FPM 8.2
- Máy chủ CSDL:
  - MySQL 8.x hoặc PostgreSQL 14+
  - Sao lưu định kỳ, bật chế độ ghi log chậm để tối ưu chỉ mục khi cần
- Thành phần bổ trợ (tuỳ chọn):
  - Redis cho cache/session/queue nếu lưu lượng cao
  - Object Storage (S3/MinIO) nếu cần lưu tệp lớn

## Phụ thuộc hệ thống
- Biến môi trường: APP_ENV, APP_KEY, DB_*, QUEUE_CONNECTION, CACHE_DRIVER, MAIL_* (nếu dùng email)
- Scheduler (bắt buộc cho tự động hóa):
  - Linux (cron): chạy `php artisan schedule:run` mỗi phút.
  - Windows (Task Scheduler): tạo tác vụ chạy lặp `php.exe artisan schedule:run` mỗi phút.
- Phân quyền thư mục: `storage/`, `bootstrap/cache/` có quyền ghi cho tiến trình web.

## Khuyến nghị vận hành
- Giám sát log ứng dụng và log scheduler (tác vụ tự động mỗi sáng) để phát hiện lỗi kịp thời.
- Sao lưu DB và tệp nộp định kỳ; kiểm thử khôi phục (restore) tối thiểu mỗi kỳ.
- Quy trình cập nhật: triển khai theo nhánh; chạy migration; dựng lại tài nguyên tĩnh (Vite) khi cần.
