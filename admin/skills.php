<?php
session_start();
require_once '../config.php';

// Cek jika belum login, redirect ke login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

// Proses tambah skill
if (isset($_POST['add_skill'])) {
    $nama_skill = sanitize($_POST['nama_skill']);
    $level = intval($_POST['level']);
    
    $stmt = $conn->prepare("INSERT INTO skills (nama_skill, level) VALUES (?, ?)");
    $stmt->bind_param("si", $nama_skill, $level);
    
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Skill berhasil ditambahkan!</div>';
    } else {
        $message = '<div class="alert alert-error">Gagal menambahkan skill!</div>';
    }
}

// Proses hapus skill
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM skills WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Skill berhasil dihapus!</div>';
    }
    header("Location: skills.php");
    exit;
}

// Proses update skill
if (isset($_POST['update_skill'])) {
    $id = intval($_POST['skill_id']);
    $nama_skill = sanitize($_POST['nama_skill']);
    $level = intval($_POST['level']);
    
    $stmt = $conn->prepare("UPDATE skills SET nama_skill = ?, level = ? WHERE id = ?");
    $stmt->bind_param("sii", $nama_skill, $level, $id);
    
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Skill berhasil diupdate!</div>';
    } else {
        $message = '<div class="alert alert-error">Gagal mengupdate skill!</div>';
    }
    header("Location: skills.php");
    exit;
}

// Ambil data skill untuk edit
$edit_skill = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_skill = $result->fetch_assoc();
}

// Ambil semua skills
$skills_result = $conn->query("SELECT * FROM skills ORDER BY level DESC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Skills - Admin Panel</title>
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
        
        .form-group input {
            width: 100%;
            padding: 16px;
            background: var(--bg-input);
            border: 2px solid var(--border-color);
            border-radius: 14px;
            color: var(--text-primary);
            font-size: 14px;
            transition: all 0.3s;
        }

        
        .form-group input:focus {
            outline: none;
            border-color: #7b4cff;
            box-shadow: 0 0 20px rgba(123, 76, 255, 0.15);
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
            padding: 15px;
            text-align: left;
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

        
        .progress-cell {
            width: 200px;
        }
        
        .progress-bar {
            height: 8px;
            background: var(--border-color);
            border-radius: 4px;
            overflow: hidden;
        }

        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #7b4cff, #9b6dff);
            border-radius: 4px;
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
                <li><a href="skills.php" class="active"><i class="fas fa-code"></i> <span>Skills</span></a></li>
                <li><a href="projects.php"><i class="fas fa-folder-open"></i> <span>Projects</span></a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> <span>Contact</span></a></li>
                <li class="sidebar-logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <div>
                    <h1>Kelola Skills</h1>
                    <p>Tambah dan kelola skill Anda</p>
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
                <!-- Left Card: Form Tambah/Edit Skill -->
                <div class="left-card">
                    <div class="form-card">
                        <?php if ($edit_skill): ?>
                            <h2><i class="fas fa-edit"></i> Edit Skill</h2>
                            <form method="POST">
                                <input type="hidden" name="skill_id" value="<?php echo $edit_skill['id']; ?>">
                                <div class="form-group">
                                    <label for="nama_skill">Nama Skill</label>
                                    <input type="text" id="nama_skill" name="nama_skill" value="<?php echo $edit_skill['nama_skill']; ?>" placeholder="Contoh: HTML & CSS" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="level">Level (%)</label>
                                    <input type="number" id="level" name="level" value="<?php echo $edit_skill['level']; ?>" placeholder="0-100" min="0" max="100" required>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" name="update_skill" class="btn-submit"><i class="fas fa-save"></i> Update Skill</button>
                                    <a href="skills.php" class="btn-cancel"><i class="fas fa-times"></i> Batal</a>
                                </div>
                            </form>
                        <?php else: ?>
                            <h2><i class="fas fa-plus"></i> Tambah Skill Baru</h2>
                            <form method="POST">
                                <div class="form-group">
                                    <label for="nama_skill">Nama Skill</label>
                                    <input type="text" id="nama_skill" name="nama_skill" placeholder="Contoh: HTML & CSS" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="level">Level (%)</label>
                                    <input type="number" id="level" name="level" placeholder="0-100" min="0" max="100" required>
                                </div>
                                
                                <button type="submit" name="add_skill" class="btn-submit"><i class="fas fa-save"></i> Tambah Skill</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Right Card: Tabel Skills -->
                <div class="right-card">

                    <div class="table-card">
                        <h2><i class="fas fa-list"></i> Daftar Skills</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Skill</th>
                                    <th>Level</th>
                                    <th>Progress</th>
                                    <th class="action-header">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while($skill = $skills_result->fetch_assoc()): 
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $skill['nama_skill']; ?></td>
                                    <td><?php echo $skill['level']; ?>%</td>
                                    <td class="progress-cell">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: <?php echo $skill['level']; ?>%"></div>
                                        </div>
                                    </td>
                                    <td class="action-cell">
                                        <div class="action-title">Aksi</div>
                                        <div class="action-buttons">
                                            <a href="?edit=<?php echo $skill['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                                            <a href="?delete=<?php echo $skill['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus skill ini?')"><i class="fas fa-trash"></i> Hapus</a>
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
