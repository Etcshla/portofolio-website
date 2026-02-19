<?php
session_start();
require_once '../config.php';

// Cek jika belum login, redirect ke login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

// Ambil data about
$about_result = $conn->query("SELECT * FROM about LIMIT 1");
$about = $about_result->fetch_assoc();

// Proses update about
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $description = sanitize($_POST['description']);
    $projects = intval($_POST['projects']);
    $experience = intval($_POST['experience']);
    $awards = intval($_POST['awards']);
    
    // Handle foto upload
    $photo = $about['photo']; // Default foto lama
    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = __DIR__ . "/../uploads/profile/";
        
        // Hapus foto lama jika ada
        if (!empty($about['photo']) && file_exists($target_dir . $about['photo'])) {
            unlink($target_dir . $about['photo']);
        }
        
        $file_name = time() . '_' . basename($_FILES['photo']['name']);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            $photo = $file_name;
        }
    }
    
    // Handle CV upload
    $cv_file = $about['cv_file']; // Default CV lama
    
    if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == 0) {
        $cv_dir = __DIR__ . "/../uploads/cv/";
        
        // Hapus CV lama jika ada
        if (!empty($about['cv_file']) && file_exists($cv_dir . $about['cv_file'])) {
            unlink($cv_dir . $about['cv_file']);
        }
        
        $cv_name = time() . '_' . basename($_FILES['cv_file']['name']);
        $cv_target = $cv_dir . $cv_name;
        
        if (move_uploaded_file($_FILES['cv_file']['tmp_name'], $cv_target)) {
            $cv_file = $cv_name;
        }
    }
    
    // Update database
    $stmt = $conn->prepare("UPDATE about SET photo = ?, description = ?, projects = ?, experience = ?, awards = ?, cv_file = ? WHERE id = ?");
    $stmt->bind_param("ssiiisi", $photo, $description, $projects, $experience, $awards, $cv_file, $about['id']);
    
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">About berhasil diperbarui!</div>';
        // Refresh data
        $about_result = $conn->query("SELECT * FROM about LIMIT 1");
        $about = $about_result->fetch_assoc();
    } else {
        $message = '<div class="alert alert-error">Gagal memperbarui about!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit About - Admin Panel</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #0a0a0a;
            --bg-secondary: #121212;
            --bg-card: #1a1a1a;
            --bg-card-alt: #252525;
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
            --bg-card-alt: #f0f0f0;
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
            transition: background 0.3s, color 0.3s;
        }

        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #6a5cff, #5a4ce0);
            padding: 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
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
            border-radius: 10px;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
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
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        
        .header h1 {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(90deg, var(--text-primary), var(--text-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .header p {
            color: var(--text-muted);
            font-size: 14px;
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

        
        /* Form Styles - Modern Full Width Card */
        .form-card {
            background: var(--bg-card);
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 50px 60px;
            border-radius: 20px;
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


        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: var(--text-primary);
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 16px;
            background: var(--bg-input);
            border: 2px solid var(--border-color);
            border-radius: 14px;
            color: var(--text-primary);
            font-size: 14px;
            transition: all 0.3s;
            height: 56px;
        }


        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #7b4cff;
            box-shadow: 0 0 20px rgba(123, 76, 255, 0.15);
        }
        
        .form-group textarea {
            min-height: 200px;
            resize: vertical;
            line-height: 1.8;
            font-family: 'Poppins', Arial, sans-serif;
            height: auto;
        }

        
        .form-group input[type="file"] {
            padding: 10px;
            cursor: pointer;
            height: 56px;
            display: flex;
            align-items: center;
        }

        
        /* Layout 2 Kolom */
        .form-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: start;
        }
        
        /* Kolom Kiri */
        .left-column {
            display: flex;
            flex-direction: column;
        }

        
        /* 3 Kolom sejajar di kiri */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            align-items: end;
        }
        
        .stats-row .form-group {
            margin-bottom: 0;
        }
        
        .stats-row input {
            text-align: center;
            font-weight: 600;
            font-size: 16px;
        }
        
        .stats-row label {
            font-size: 13px;
            line-height: 1.4;
            white-space: normal;
            word-wrap: break-word;
        }


        
        /* Kolom Kanan */
        .right-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .right-column .form-group {
            margin-bottom: 0;
        }
        
        /* Responsive */
        @media (max-width: 900px) {
            .form-layout {
                grid-template-columns: 1fr;
            }
            
            .stats-row {
                grid-template-columns: 1fr;
            }
        }
        
        .current-file {
            margin-top: 10px;
            padding: 10px;
            background: var(--bg-card-alt);
            border-radius: 8px;
        }
        
        .current-file p {
            color: var(--text-muted);
            font-size: 12px;
        }

        
        .current-file a {
            color: #7b4cff;
            text-decoration: none;
        }
        
        .btn-submit {
            padding: 16px 30px;
            background: linear-gradient(90deg, #7b4cff, #9b6dff);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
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
            padding: 16px 24px;
            border-radius: 14px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            margin-bottom: 30px;
        }
        
        .btn-back:hover {
            color: var(--text-primary);
            border-color: #7b4cff;
            background: rgba(123, 76, 255, 0.1);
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
        
        /* Mobile Responsive */
        @media (max-width: 1200px) {
            .form-card {
                padding: 40px;
                border-radius: 18px;
            }
        }

        @media (max-width: 900px) {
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
            .form-card {
                padding: 25px 20px;
                border-radius: 14px;
            }
        }

        
        @media (max-width: 600px) {
            .sidebar {
                display: none;
            }
            
            .main-content {
                margin-left: 0;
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
                <li><a href="profile.php"><i class="fas fa-user"></i> <span>Profile</span></a></li>
                <li><a href="about.php" class="active"><i class="fas fa-info-circle"></i> <span>About</span></a></li>
                <li><a href="skills.php"><i class="fas fa-code"></i> <span>Skills</span></a></li>
                <li><a href="projects.php"><i class="fas fa-folder-open"></i> <span>Projects</span></a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> <span>Contact</span></a></li>
                <li class="sidebar-logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <div>
                    <h1>Edit About</h1>
                    <p>Kelola informasi about Anda di sini</p>
                </div>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="dashboard.php" class="btn-back" style="margin-bottom: 0;"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button class="theme-toggle" id="themeToggle" title="Toggle Light/Dark Mode">
                        <i class="fas fa-sun"></i>
                    </button>
                </div>
            </div>

            
            <?php echo $message; ?>
            
            <div class="form-card">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-layout">
                        <!-- Kolom Kiri: Deskripsi + 3 Stats -->
                        <div class="left-column">
                            <div class="form-group">
                                <label for="description">Deskripsi untuk About Section</label>
                                <textarea id="description" name="description" required><?php echo $about['description']; ?></textarea>
                            </div>

                            
                            <div class="stats-row">
                                <div class="form-group">
                                    <label for="projects">Jumlah Project</label>
                                    <input type="number" id="projects" name="projects" value="<?php echo $about['projects']; ?>" min="0" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="experience">Tahun Pengalaman</label>
                                    <input type="number" id="experience" name="experience" value="<?php echo $about['experience']; ?>" min="0" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="awards">Jumlah Penghargaan</label>
                                    <input type="number" id="awards" name="awards" value="<?php echo $about['awards']; ?>" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Kolom Kanan: Upload Foto & CV (berderet ke bawah) -->
                        <div class="right-column">
                            <div class="form-group">
                                <label for="photo">Foto untuk About Section</label>
                                <input type="file" id="photo" name="photo" accept="image/*">
                                <div class="current-file">
                                    <p>Foto: <a href="../uploads/profile/<?php echo $about['photo']; ?>" target="_blank"><?php echo $about['photo']; ?></a></p>
                                </div>
                            </div>

                            
                            <div class="form-group">
                                <label for="cv_file">Upload CV (PDF)</label>
                                <input type="file" id="cv_file" name="cv_file" accept="application/pdf">
                                <div class="current-file">
                                    <p>CV: <?php echo !empty($about['cv_file']) ? '<a href="../uploads/cv/'.$about['cv_file'].'" target="_blank">'.$about['cv_file'].'</a>' : 'Belum ada'; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Simpan Perubahan</button>
                </form>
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
    </script>
</body>
</html>
