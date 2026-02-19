<?php
session_start();
require_once '../config.php';

// Cek jika belum login, redirect ke login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

// Ambil data contact
$contact_result = $conn->query("SELECT * FROM contact LIMIT 1");
$contact = $contact_result->fetch_assoc();

// Proses update contact
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $whatsapp = sanitize($_POST['whatsapp']);
    $instagram = sanitize($_POST['instagram']);
    $linkedin = sanitize($_POST['linkedin']);
    
    // Update database
    $stmt = $conn->prepare("UPDATE contact SET email = ?, whatsapp = ?, instagram = ?, linkedin = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $email, $whatsapp, $instagram, $linkedin, $contact['id']);
    
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Contact berhasil diperbarui!</div>';
        // Refresh data
        $contact_result = $conn->query("SELECT * FROM contact LIMIT 1");
        $contact = $contact_result->fetch_assoc();
    } else {
        $message = '<div class="alert alert-error">Gagal memperbarui contact!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact - Admin Panel</title>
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
        
        /* Preview Card - Modern Style */
        .preview-card {
            background: var(--bg-card);
            width: 100%;
            padding: 40px 45px;
            border-radius: 20px;
            border: 1px solid var(--border-accent);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        [data-theme="light"] .preview-card {
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }

        .preview-card:hover {
            box-shadow: 0 8px 32px rgba(123, 76, 255, 0.12);
        }

        
        .preview-card h2 {
            font-size: 18px;
            margin-bottom: 20px;
            color: var(--text-primary);
            font-weight: 600;
        }
        
        .contact-preview-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            background: var(--bg-card-alt);
            border-radius: 12px;
            margin-bottom: 12px;
            border: 1px solid var(--border-color);
        }

        
        .contact-preview-item:last-child {
            margin-bottom: 0;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(123, 76, 255, 0.1);
            color: #7b4cff;
            font-size: 16px;
            flex-shrink: 0;
        }
        
        .contact-info {
            flex: 1;
            min-width: 0;
        }
        
        .contact-label {
            font-size: 11px;
            color: var(--text-muted);
            margin-bottom: 2px;
        }
        
        .contact-value {
            font-size: 13px;
            color: var(--text-primary);
            word-break: break-all;
            line-height: 1.4;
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
            font-size: 18px;
            margin-bottom: 20px;
            color: var(--text-primary);
            font-weight: 600;
        }

        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: var(--text-primary);
            font-weight: 500;
        }
        
        .form-group label i {
            margin-right: 8px;
            color: #7b4cff;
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
        
        .form-hint {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 5px;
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
            .preview-card,
            .form-card {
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
            
            .preview-card,
            .form-card {
                padding: 30px;
                border-radius: 16px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .preview-card,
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
                <li><a href="about.php"><i class="fas fa-info-circle"></i> <span>About</span></a></li>
                <li><a href="skills.php"><i class="fas fa-code"></i> <span>Skills</span></a></li>
                <li><a href="projects.php"><i class="fas fa-folder-open"></i> <span>Projects</span></a></li>
                <li><a href="contact.php" class="active"><i class="fas fa-envelope"></i> <span>Contact</span></a></li>
                <li class="sidebar-logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <div>
                    <h1>Edit Contact</h1>
                    <p>Kelola informasi kontak Anda di sini</p>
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
                <!-- Left Card: Preview -->
                <div class="left-card">
                    <div class="preview-card">
                        <h2><i class="fas fa-address-card"></i> Kontak Saat Ini</h2>
                        
                        <div class="contact-preview-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-info">
                                <div class="contact-label">Email</div>
                                <div class="contact-value"><?php echo $contact['email']; ?></div>
                            </div>
                        </div>
                        
                        <div class="contact-preview-item">
                            <div class="contact-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="contact-info">
                                <div class="contact-label">WhatsApp</div>
                                <div class="contact-value"><?php echo $contact['whatsapp']; ?></div>
                            </div>
                        </div>
                        
                        <div class="contact-preview-item">
                            <div class="contact-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                            <div class="contact-info">
                                <div class="contact-label">Instagram</div>
                                <div class="contact-value"><?php echo $contact['instagram']; ?></div>
                            </div>
                        </div>
                        
                        <div class="contact-preview-item">
                            <div class="contact-icon">
                                <i class="fab fa-linkedin"></i>
                            </div>
                            <div class="contact-info">
                                <div class="contact-label">LinkedIn</div>
                                <div class="contact-value"><?php echo $contact['linkedin']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Card: Form -->
                <div class="right-card">
                    <div class="form-card">
                        <h2><i class="fas fa-edit"></i> Edit Kontak</h2>
                        <form method="POST">
                            <div class="form-grid">
                                <div class="form-group full-width">
                                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                                    <input type="email" id="email" name="email" value="<?php echo $contact['email']; ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="whatsapp"><i class="fab fa-whatsapp"></i> WhatsApp</label>
                                    <input type="text" id="whatsapp" name="whatsapp" value="<?php echo $contact['whatsapp']; ?>" placeholder="6281234567890" required>
                                    <p class="form-hint">Contoh: 6281234567890 (tanpa +)</p>
                                </div>
                                
                                <div class="form-group">
                                    <label for="instagram"><i class="fab fa-instagram"></i> Instagram</label>
                                    <input type="url" id="instagram" name="instagram" value="<?php echo $contact['instagram']; ?>" placeholder="https://instagram.com/username" required>
                                </div>
                                
                                <div class="form-group full-width">
                                    <label for="linkedin"><i class="fab fa-linkedin"></i> LinkedIn</label>
                                    <input type="url" id="linkedin" name="linkedin" value="<?php echo $contact['linkedin']; ?>" placeholder="https://linkedin.com/in/username" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn-submit" style="margin-top: 10px;"><i class="fas fa-save"></i> Simpan Perubahan</button>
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
    </script>
</body>
</html>
