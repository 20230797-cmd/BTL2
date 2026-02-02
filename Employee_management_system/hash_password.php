<?php
// hash_password.php
// Chạy file này bằng browser 1 lần để lấy hashed password

$plain_password = '123456';  // <-- Đổi thành mật khẩu bạn muốn hash

// Tạo hash (mặc định dùng bcrypt, rất an toàn)
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

echo "<h2>Hash Password</h2>";
echo "<p>Password gốc (plain text): <strong>" . htmlspecialchars($plain_password) . "</strong></p>";
echo "<p>Hashed password (copy cái này):<br><code style='font-size:1.1em; word-break:break-all; background:#f0f0f0; padding:12px; display:block; margin:15px 0;'>"
     . htmlspecialchars($hashed_password) 
     . "</code></p>";

echo "<p><strong>Lưu ý:</strong></p>";
echo "<ul>";
echo "<li>Dùng hashed này trong câu INSERT SQL cho bảng users (cột password).</li>";
echo "<li>Mỗi lần chạy sẽ ra hash khác nhau (đó là bình thường, vì có salt ngẫu nhiên).</li>";
echo "<li>Không lưu plain password trong database!</li>";
echo "</ul>";
?>