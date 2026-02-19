<?php
require_once 'config.php';

// Ambil data about untuk mendapatkan nama file CV
$about_result = $conn->query("SELECT cv_file FROM about LIMIT 1");
$about = $about_result->fetch_assoc();

$cv_file = $about['cv_file'];
$cv_path = __DIR__ . '/uploads/cv/' . $cv_file;

// Cek apakah file ada
if (empty($cv_file) || !file_exists($cv_path)) {
    echo "<script>
        alert('CV belum tersedia');
        window.location.href = 'index.php';
    </script>";
    exit;
}

// Download file
$file_name = basename($cv_path);
$file_size = filesize($cv_path);

header('Content-Description: File Transfer');
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $file_name . '"');
header('Content-Length: ' . $file_size);
header('Pragma: public');

readfile($cv_path);
exit;
?>
