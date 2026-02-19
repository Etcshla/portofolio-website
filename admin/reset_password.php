<?php
// Script Reset Password Admin
// Akses URL ini di browser untuk reset password

require_once '../config.php';

// Password baru yang diinginkan
$new_password = 'admin123';

// Generate hash baru
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update password di database
$stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = 'admin'");
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "<h2>✅ Password Berhasil Direset!</h2>";
    echo "<p>Password untuk user <strong>admin</strong> telah diubah ke: <strong>admin123</strong></p>";
    echo "<p>Hash baru yang tersimpan di database:</p>";
    echo "<code style='background:#f0f0f0;padding:10px;display:block;margin:10px 0;'>" . $hashed_password . "</code>";
    echo "<hr>";
    echo "<h3>Langkah Selanjutnya:</h3>";
    echo "<ol>";
    echo "<li><a href='login.php' style='color:#6a5cff;font-weight:bold;'>Klik di sini untuk login</a></li>";
    echo "<li>Username: <strong>admin</strong></li>";
    echo "<li>Password: <strong>admin123</strong></li>";
    echo "</ol>";
    echo "<hr>";
    echo "<h3>⚠️ Penting:</h3>";
    echo "<p><strong>Hapus file ini (reset_password.php) setelah berhasil login!</strong> untuk keamanan.</p>";
} else {
    echo "<h2>❌ Gagal Reset Password</h2>";
    echo "<p>Error: " . $conn->error . "</p>";
}
?>
