<?php
session_start();
require_once '../config.php';

// Cek jika belum login, redirect ke login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

// Proses tambah project
if (isset($_POST['add_project'])) {
    $nama_project = sanitize($_POST['nama_project']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $link = sanitize($_POST['link']);
    
    // Handle gambar upload
    $gambar = 'default.jpg';
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = __DIR__ . "/../uploads/projects/";
        $file_name = time() . '_' . basename($_FILES['gambar']['name']);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            $gambar = $file_name;
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO projects (nama_project, deskripsi, link, gambar) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama_project, $deskripsi, $link, $gambar);
    
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Project berhasil ditambahkan!</div>';
    } else {
        $message = '<div class="alert alert-error">Gagal menambahkan project!</div>';
    }
}

// Proses hapus project
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Ambil nama file gambar dulu
    $result = $conn->query("SELECT gambar FROM projects WHERE id = $id");
    if ($row = $result->fetch_assoc()) {
        $gambar_file = __DIR__ . "/../uploads/projects/" . $row['gambar'];
        if (file_exists($gambar_file) && $row['gambar'] != 'default.jpg') {
            unlink($gambar_file);
        }
    }
    
    $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Project berhasil dihapus!</div>';
    }
    header("Location: projects.php");
    exit;
}

// Proses update project
if (isset($_POST['update_project'])) {
    $id = intval($_POST['project_id']);
    $nama_project = sanitize($_POST['nama_project']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $link = sanitize($_POST['link']);
    
    // Handle gambar upload jika ada gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = __DIR__ . "/../uploads/projects/";
        $file_name = time() . '_' . basename($_FILES['gambar']['name']);
        $target_file = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            // Hapus gambar lama jika bukan default
            $result = $conn->query("SELECT gambar FROM projects WHERE id = $id");
            if ($row = $result->fetch_assoc()) {
                $old_gambar_file = $target_dir . $row['gambar'];
                if (file_exists($old_gambar_file) && $row['gambar'] != 'default.jpg') {
                    unlink($old_gambar_file);
                }
            }
            
            $stmt = $conn->prepare("UPDATE projects SET nama_project = ?, deskripsi = ?, link = ?, gambar = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $nama_project, $deskripsi, $link, $file_name, $id);
        }
    } else {
        // Update tanpa mengubah gambar
        $stmt = $conn->prepare("UPDATE projects SET nama_project = ?, deskripsi = ?, link = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nama_project, $deskripsi, $link, $id);
    }
    
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Project berhasil diupdate!</div>';
    } else {
        $message = '<div class="alert alert-error">Gagal mengupdate project!</div>';
    }
    header("Location: projects.php");
    exit;
}

// Ambil data project untuk edit
$edit_project = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_project = $result->fetch_assoc();
}

// Ambil semua projects
$projects_result = $conn->query("SELECT * FROM projects ORDER BY id DESC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Projects - Admin Panel</title>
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

        
        /* Split Layout Container - Full Width */
        .content-container {
            display: flex;
            gap: 30px;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .left-card {
            width: 380px;
            flex-shrink: 0;
        }
        
        .right-card {
            flex: 1;
            min-width: 0;
        }
        
        /* Form Styles - Modern Card */
        .form-card {
            background: var(--bg-card);
            width: 100%;
            padding: 40px 45px;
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


        
        .form-card h2 {
            font-size: 20px;
            margin-bottom: 25px;
            color: #fff;
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 20px;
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
        }

        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #7b4cff;
            box-shadow: 0 0 20px rgba(123, 76, 255, 0.15);
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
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

        
        /* Table Styles - Modern Card */
        .table-card {
            background: var(--bg-card);
            width: 100%;
            padding: 40px 45px;
            border-radius: 20px;
            border: 1px solid var(--border-accent);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            min-height: 100%;
            transition: all 0.3s ease;
        }

        [data-theme="light"] .table-card {
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }

        .table-card:hover {
            box-shadow: 0 8px 32px rgba(123, 76, 255, 0.12);
        }


        
        .table-card h2 {
            font-size: 20px;
            margin-bottom: 25px;
            color: #fff;
            font-weight: 600;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px 12px;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }
        
        th {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 14px;
        }
        
        td {
            color: var(--text-primary);
            font-size: 14px;
        }

        
        .project-thumb {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .project-desc {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: var(--text-secondary);
        }

        
        .link-cell {
            white-space: nowrap;
        }
        
        .link-cell a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #7b4cff;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            background: rgba(123, 76, 255, 0.1);
            border: 1px solid rgba(123, 76, 255, 0.2);
            font-size: 13px;
            transition: all 0.3s;
        }
        
        .link-cell a:hover {
            background: rgba(123, 76, 255, 0.2);
            border-color: rgba(123, 76, 255, 0.4);
            transform: translateY(-1px);
        }
        
        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            font-weight: 500;
        }
        
        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.4);
            transform: translateY(-1px);
        }
        
        .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 8px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            font-weight: 500;
            margin-right: 8px;
        }
        
        .btn-edit:hover {
            background: rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.4);
            transform: translateY(-1px);
        }
        
        .action-header {
            text-align: center;
        }
        
        .action-cell {
            text-align: center;
            vertical-align: top;
        }
        
        .action-title {
            font-size: 12px;
            color: rgba(255,255,255,0.7);
            font-weight: 500;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: center;
        }
        
        .action-buttons .btn-edit,
        .action-buttons .btn-delete {
            margin-right: 0;
            width: 100%;
            max-width: 100px;
            justify-content: center;
        }
        
        .btn-cancel {
            padding: 16px 30px;
            background: #6b7280;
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
            text-decoration: none;
        }

        [data-theme="light"] .btn-cancel {
            background: #9ca3af;
            color: #1a1a1a;
        }
        
        .btn-cancel:hover {
            background: #374151;
            transform: translateY(-2px);
        }

        
        .form-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        
        .current-image {
            margin-bottom: 15px;
        }
        
        .current-image img {
            width: 100%;
            max-width: 200px;
            border-radius: 10px;
            border: 2px solid var(--border-color);
        }
        
        .current-image p {
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 8px;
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
            .form-card,
            .table-card {
                padding: 35px;
                border-radius: 18px;
            }
        }

        @media (max-width: 1024px) {
            .content-container {
                flex-direction: column;
            }
            
            .left-card,
            .right-card {
                width: 100%;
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
            
            .form-card,
            .table-card {
                padding: 30px;
                border-radius: 16px;
            }
        }

        @media (max-width: 600px) {
            .form-card,
            .table-card {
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
                padding: 20px;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 10px 5px;
            }
            
            .project-desc {
                max-width: 150px;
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
                <li><a href="about.php"><i class="fas fa-info-circle"></i> <span>About</span></a></li>
                <li><a href="skills.php"><i class="fas fa-code"></i> <span>Skills</span></a></li>
                <li><a href="projects.php" class="active"><i class="fas fa-folder-open"></i> <span>Projects</span></a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> <span>Contact</span></a></li>
                <li class="sidebar-logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <div>
                    <h1>Kelola Projects</h1>
                    <p>Tambah dan kelola project Anda</p>
                </div>
                <div style="display: flex; align-items: center; gap: 15px;">
                    <a href="dashboard.php" class="btn-back" style="margin-bottom: 0;"><i class="fas fa-arrow-left"></i> Kembali</a>
                    <button class="theme-toggle" id="themeToggle" title="Toggle Light/Dark Mode">
                        <i class="fas fa-sun"></i>
                    </button>
                </div>
            </div>

            
            <?php echo $message; ?>
            
            <!-- Split Layout Container -->
            <div class="content-container">
                <!-- Left Card: Form Tambah/Edit Project -->
                <div class="left-card">
                    <div class="form-card">
                        <?php if ($edit_project): ?>
                            <h2><i class="fas fa-edit"></i> Edit Project</h2>
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="project_id" value="<?php echo $edit_project['id']; ?>">
                                <div class="form-group">
                                    <label for="nama_project">Nama Project</label>
                                    <input type="text" id="nama_project" name="nama_project" value="<?php echo $edit_project['nama_project']; ?>" placeholder="Contoh: Portofolio Pribadi" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="deskripsi">Deskripsi</label>
                                    <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsi project..." required><?php echo $edit_project['deskripsi']; ?></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label for="link">Link Project</label>
                                    <input type="url" id="link" name="link" value="<?php echo $edit_project['link']; ?>" placeholder="https://example.com" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Gambar Saat Ini</label>
                                    <div class="current-image">
                                        <img src="../uploads/projects/<?php echo $edit_project['gambar']; ?>" alt="<?php echo $edit_project['nama_project']; ?>">
                                        <p>Upload gambar baru untuk mengganti (opsional)</p>
                                    </div>
                                    <input type="file" id="gambar" name="gambar" accept="image/*">
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" name="update_project" class="btn-submit"><i class="fas fa-save"></i> Update Project</button>
                                    <a href="projects.php" class="btn-cancel"><i class="fas fa-times"></i> Batal</a>
                                </div>
                            </form>
                        <?php else: ?>
                            <h2><i class="fas fa-plus"></i> Tambah Project Baru</h2>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="nama_project">Nama Project</label>
                                    <input type="text" id="nama_project" name="nama_project" placeholder="Contoh: Portofolio Pribadi" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="deskripsi">Deskripsi</label>
                                    <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsi project..." required></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label for="link">Link Project</label>
                                    <input type="url" id="link" name="link" placeholder="https://example.com" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="gambar">Gambar Project</label>
                                    <input type="file" id="gambar" name="gambar" accept="image/*">
                                </div>
                                
                                <button type="submit" name="add_project" class="btn-submit"><i class="fas fa-save"></i> Tambah Project</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Right Card: Tabel Projects -->
                <div class="right-card">
                    <div class="table-card">
                        <h2><i class="fas fa-list"></i> Daftar Projects</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Nama Project</th>
                                    <th>Deskripsi</th>
                                    <th>Link</th>
                                    <th class="action-header">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while($project = $projects_result->fetch_assoc()): 
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <img src="../uploads/projects/<?php echo $project['gambar']; ?>" alt="<?php echo $project['nama_project']; ?>" class="project-thumb">
                                    </td>
                                    <td><?php echo $project['nama_project']; ?></td>
                                    <td class="project-desc"><?php echo $project['deskripsi']; ?></td>
                                    <td class="link-cell">
                                        <a href="<?php echo $project['link']; ?>" target="_blank"><i class="fas fa-external-link-alt"></i> Buka</a>
                                    </td>
                                    <td class="action-cell">
                                        <div class="action-title">Aksi</div>
                                        <div class="action-buttons">
                                            <a href="?edit=<?php echo $project['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                            <a href="?delete=<?php echo $project['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus project ini?')"><i class="fas fa-trash"></i> Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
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
    </script>
</body>
</html>
