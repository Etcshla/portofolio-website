<?php
session_start();
require_once '../config.php';

// Cek jika belum login, redirect ke login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

// Ambil data profile
$profile_result = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $profile_result->fetch_assoc();

// Proses update profile
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = sanitize($_POST['nama']);
    $headline = sanitize($_POST['headline']);
    $description = sanitize($_POST['description']);
    
    // Handle foto upload
    $foto = $profile['foto']; // Default foto lama
    
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = __DIR__ . "/../uploads/profile/";
        
        // Hapus foto lama jika ada
        if (!empty($profile['foto']) && file_exists($target_dir . $profile['foto'])) {
            unlink($target_dir . $profile['foto']);
        }
        
        $file_name = time() . '_' . basename($_FILES['foto']['name']);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
            $foto = $file_name;
        }
    }
    
    // Update database
    $stmt = $conn->prepare("UPDATE profile SET nama = ?, headline = ?, foto = ?, description = ? WHERE id = ?");
    
    if ($stmt === false) {
        $message = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Error: Kolom "description" belum ada di database. Silakan jalankan ALTER TABLE untuk menambahkan kolom.</div>';
    } else {
        $stmt->bind_param("ssssi", $nama, $headline, $foto, $description, $profile['id']);
        
        if ($stmt->execute()) {

        $message = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Profile berhasil diperbarui!</div>';
        // Refresh data
        $profile_result = $conn->query("SELECT * FROM profile LIMIT 1");
        $profile = $profile_result->fetch_assoc();
    } else {
        $message = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Gagal memperbarui profile!</div>';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Admin Panel</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #0a0a0a;
            --bg-secondary: #1a1a1a;
            --bg-card: #1a1a1a;
            --bg-card-alt: #1f1f1f;
            --bg-input: #0a0a0a;
            --text-primary: #fff;
            --text-secondary: #a0a0a0;
            --text-muted: #666;
            --border-color: #2a2a2a;
            --border-accent: rgba(123, 76, 255, 0.1);
        }

        [data-theme="light"] {
            --bg-primary: #f5f5f5;
            --bg-secondary: #ffffff;
            --bg-card: #ffffff;
            --bg-card-alt: #f8f8f8;
            --bg-input: #f8f8f8;
            --text-primary: #1a1a1a;
            --text-secondary: #4a4a4a;
            --text-muted: #888;
            --border-color: #e0e0e0;
            --border-accent: rgba(123, 76, 255, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', Arial, sans-serif;
        }
        
        body {
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            transition: background 0.3s, color 0.3s;
        }

        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #7b4cff, #5a35c7);
            padding: 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }
        
        .sidebar-logo {
            text-align: center;
            padding: 20px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-logo h2 {
            color: #fff;
            font-size: 22px;
            font-weight: 600;
        }
        
        .sidebar-logo span {
            color: rgba(255,255,255,0.7);
            font-size: 12px;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 14px;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
            transform: translateX(5px);
        }
        
        .sidebar-menu a i {
            width: 20px;
            text-align: center;
        }
        
        .sidebar-logout {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 40px;
            background: var(--bg-primary);
            min-height: 100vh;
        }
        
        .page-header {
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(90deg, var(--text-primary), var(--text-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }
        
        .page-header p {
            color: var(--text-muted);
            font-size: 14px;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        /* Content Container */
        .content-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }


        /* Theme Toggle Button */
        .theme-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #fff;
            font-size: 18px;
            transition: all 0.3s;
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.1);
        }

        [data-theme="light"] .theme-toggle {
            background: rgba(0, 0, 0, 0.1);
            border-color: rgba(0, 0, 0, 0.2);
            color: #1a1a1a;
        }

        [data-theme="light"] .theme-toggle:hover {
            background: rgba(0, 0, 0, 0.15);
        }

        
        /* Alert */
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        
        /* Form Layout - 2 Columns */
        .form-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: start;
        }
        
        /* Form Card - Modern Style */
        .form-card {
            background: var(--bg-card);
            width: 100%;
            border-radius: 20px;
            padding: 50px 60px;
            border: 1px solid var(--border-accent);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        [data-theme="light"] .form-card {
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }
        
        .form-card:hover {
            box-shadow: 0 8px 32px rgba(123, 76, 255, 0.12);
        }

        
        .form-header {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .form-header h2 {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 5px;
        }
        
        .form-header p {
            font-size: 12px;
            color: var(--text-muted);
        }

        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 13px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px;
            background: var(--bg-input);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #7b4cff;
            box-shadow: 0 0 20px rgba(123, 76, 255, 0.15);
        }
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }
        
        .form-group input[type="file"] {
            padding: 12px;
            cursor: pointer;
        }
        
        .current-file {
            margin-top: 8px;
            padding: 8px 12px;
            background: var(--bg-card-alt);
            border-radius: 8px;
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        .current-file a {
            color: #7b4cff;
        }

        
        /* Buttons */
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        
        .btn-submit {
            flex: 1;
            padding: 14px 24px;
            background: linear-gradient(90deg, #7b4cff, #9b6dff);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-submit:hover {
            background: linear-gradient(90deg, #5a35c7, #7b4cff);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(123, 76, 255, 0.3);
        }
        
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            text-decoration: none;
            padding: 14px 20px;
            border-radius: 12px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            color: var(--text-primary);
            border-color: #7b4cff;
            background: rgba(123, 76, 255, 0.1);
        }

        
        /* Mobile Responsive */
        @media (max-width: 1200px) {
            .form-card {
                padding: 40px;
                border-radius: 18px;
            }
        }
        
        @media (max-width: 900px) {
            .form-layout {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                width: 70px;
                padding: 15px 10px;
            }
            
            .sidebar-logo h2 {
                font-size: 14px;
            }
            
            .sidebar-logo span,
            .sidebar-menu a span {
                display: none;
            }
            
            .sidebar-menu a {
                justify-content: center;
                padding: 12px;
            }
            
            .main-content {
                margin-left: 70px;
                padding: 30px 20px;
            }
            
            .form-card {
                padding: 30px;
                border-radius: 16px;
            }
        }
        
        @media (max-width: 600px) {
            .sidebar {
                display: none;
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            
            .page-header h1 {
                font-size: 26px;
            }
            
            .form-card {
                padding: 25px 20px;
                border-radius: 14px;
            }
            
            .btn-group {
                flex-direction: column;
            }
        }

    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <h2>Admin Panel</h2>
                <span>Portfolio</span>
            </div>
            
            <ul class="sidebar-menu">
                <li><a href="dashboard.php"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
                <li><a href="profile.php" class="active"><i class="fas fa-user"></i> <span>Profile</span></a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i> <span>About</span></a></li>
                <li><a href="skills.php"><i class="fas fa-code"></i> <span>Skills</span></a></li>
                <li><a href="projects.php"><i class="fas fa-folder-open"></i> <span>Projects</span></a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> <span>Contact</span></a></li>
                <li class="sidebar-logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>Edit Profile</h1>
                    <p>Kelola informasi profil untuk halaman utama (Home)</p>
                </div>
                <div class="header-actions">
                    <a href="dashboard.php" class="btn-back" style="margin-bottom: 0;"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button class="theme-toggle" id="themeToggle" title="Toggle Light/Dark Mode">
                        <i class="fas fa-sun"></i>
                    </button>
                </div>
            </div>

            
            <?php echo $message; ?>
            
            <div class="content-container">
            <div class="form-layout">

                <!-- Kolom Kiri: Data Utama -->
                <div class="form-card">
                    <div class="form-header">
                        <h2>Informasi Utama</h2>
                        <p>Nama dan headline untuk halaman home</p>
                    </div>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" value="<?php echo $profile['nama']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="headline">Headline / Profesi</label>
                            <input type="text" id="headline" name="headline" value="<?php echo $profile['headline']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="foto">Foto untuk Home (Hero Background)</label>
                            <input type="file" id="foto" name="foto" accept="image/*">
                            <div class="current-file">
                                Foto saat ini: <a href="../uploads/profile/<?php echo $profile['foto']; ?>" target="_blank"><?php echo $profile['foto']; ?></a>
                            </div>
                        </div>

                </div>
                
                <!-- Kolom Kanan: Deskripsi -->
                <div class="form-card">
                    <div class="form-header">
                        <h2>Deskripsi Home</h2>
                        <p>Deskripsi yang tampil di halaman utama (Hero Section)</p>
                    </div>
                    
                        <div class="form-group">
                            <label for="description">Deskripsi untuk Home <span style="color: var(--text-muted); font-size: 11px;">(Maksimal 200 karakter)</span></label>
                            <textarea id="description" name="description" placeholder="Tulis deskripsi singkat tentang diri Anda..." maxlength="200" style="min-height: 80px;"><?php echo isset($profile['description']) ? $profile['description'] : ''; ?></textarea>

                            <div style="text-align: right; font-size: 11px; color: var(--text-muted); margin-top: 5px;">
                                <span id="charCount">0</span>/200 karakter
                            </div>

                        </div>

                        
                        <div class="btn-group">
                            <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </main>
    </div>


    <script>
        // Theme Toggle Functionality
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        const icon = themeToggle.querySelector('i');

        // Check for saved theme preference
        const currentTheme = localStorage.getItem('admin-theme');
        if (currentTheme === 'light') {
            body.setAttribute('data-theme', 'light');
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
        }

        themeToggle.addEventListener('click', () => {
            const isLight = body.getAttribute('data-theme') === 'light';
            
            if (isLight) {
                body.removeAttribute('data-theme');
                localStorage.setItem('admin-theme', 'dark');
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
            } else {
                body.setAttribute('data-theme', 'light');
                localStorage.setItem('admin-theme', 'light');
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
            }
        });

        // Character counter for description
        const descTextarea = document.getElementById('description');
        const charCount = document.getElementById('charCount');
        
        function updateCharCount() {
            const currentLength = descTextarea.value.length;
            charCount.textContent = currentLength;
            if (currentLength >= 200) {
                charCount.style.color = '#ef4444';
            } else {
                charCount.style.color = 'var(--text-muted)';
            }
        }


        
        descTextarea.addEventListener('input', updateCharCount);
        // Initialize count on page load
        updateCharCount();
    </script>

</body>
</html>
