<?php

// Đảm bảo bạn đang chạy PHP >= 7.0

$password = 'txnam'; // Thay bằng mật khẩu bạn muốn mã hóa

$hash = password_hash($password, PASSWORD_BCRYPT);

echo "Mật khẩu gốc: " . $password . PHP_EOL;
echo "Hash tạo ra: " . $hash . PHP_EOL;