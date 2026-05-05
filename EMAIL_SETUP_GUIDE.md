# Hướng dẫn cấu hình Email cho NextTech

## Vấn đề hiện tại
Form liên hệ không gửi được email vì cấu hình Gmail SMTP không đúng.

## Giải pháp tạm thời (đã áp dụng)
Đã chuyển `MAIL_MAILER` từ `smtp` sang `log` để email được ghi vào file log thay vì gửi thực.
- Email sẽ được lưu trong `storage/logs/laravel.log`
- Form liên hệ sẽ hoạt động bình thường
- Bạn có thể xem email trong log file

## Để gửi email thực (Production)

### 1. Cấu hình Gmail App Password

1. Truy cập: https://myaccount.google.com/security
2. Bật 2-Factor Authentication (nếu chưa có)
3. Tạo App Password:
   - Chọn "App passwords"
   - Chọn app: "Mail"
   - Chọn device: "Other (custom name)"
   - Nhập tên: "NextTech Laravel"
   - Copy password được tạo (16 ký tự)

### 2. Cập nhật file .env

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-gmail@gmail.com
MAIL_PASSWORD=your-16-char-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=admin@nexttech.com
MAIL_FROM_NAME="NextTech"
```

### 3. Clear cache

```bash
php artisan config:clear
php artisan config:cache
```

### 4. Test email

Truy cập: `http://localhost/test-email`

## Lưu ý bảo mật

- Không commit file `.env` vào Git
- App password chỉ dùng cho ứng dụng, không phải password Gmail thông thường
- Nếu gặp lỗi, kiểm tra Gmail có block không tại: https://myaccount.google.com/security