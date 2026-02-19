<?php
session_start();
require_once '../config.php';

// Cek jika belum login, redirect ke login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data statistik
$profile_result = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $profile_result->fetch_assoc();

$about_result = $conn->query("SELECT * FROM about LIMIT 1");
$about = $about_result->fetch_assoc();

$skills_count = $conn->query("SELECT COUNT(*) as total FROM skills")->fetch_assoc()['total'];
$projects_count = $conn->query("SELECT COUNT(*) as total FROM projects")->fetch_assoc()['total'];
$recent_projects = $conn->query("SELECT * FROM projects ORDER BY id DESC LIMIT 3");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #0a0a0a;
            --bg-secondary: #1a1a1a;
            --bg-card: #1a1a1a;
            --bg-card-alt: #252525;
            --bg-input: #0a0a0a;
            --text-primary: #fff;
            --text-secondary: rgba(255,255,255,0.7);
            --text-muted: rgba(255,255,255,0.5);
            --border-color: #2a2a2a;
            --border-accent: rgba(123, 76, 255, 0.1);
            --shadow-color: rgba(0, 0, 0, 0.3);
        }

        [data-theme="light"] {
            --bg-primary: #f5f5f5;
            --bg-secondary: #ffffff;
            --bg-card: #ffffff;
            --bg-card-alt: #f0f0f0;
            --bg-input: #f8f8f8;
            --text-primary: #1a1a1a;
            --text-secondary: #4a4a4a;
            --text-muted: #6a6a6a;
            --border-color: #e0e0e0;
            --border-accent: rgba(123, 76, 255, 0.2);
            --shadow-color: rgba(0, 0, 0, 0.1);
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
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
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
            margin-left: 10px;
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

        
        /* Content Container */
        .content-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Stats Cards - Modern Style */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: var(--bg-card);
            padding: 30px 35px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
            border: 1px solid var(--border-accent);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        }
        
        [data-theme="light"] .stat-card {
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 32px rgba(123, 76, 255, 0.15);
        }

        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #6a5cff, #8b7fff);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
        }
        
        .stat-info h3 {
            font-size: 28px;
            color: var(--text-primary);
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: var(--text-muted);
            font-size: 14px;
        }

        
        /* Quick Actions - Modern Card */
        .quick-actions {
            background: var(--bg-card);
            padding: 35px 40px;
            border-radius: 20px;
            margin-bottom: 40px;
            border: 1px solid var(--border-accent);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        [data-theme="light"] .quick-actions {
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }
        
        .quick-actions:hover {
            box-shadow: 0 8px 32px rgba(123, 76, 255, 0.12);
        }
        
        .quick-actions h2 {
            font-size: 20px;
            margin-bottom: 25px;
            color: var(--text-primary);
            font-weight: 600;
        }
        
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 24px;
            background: var(--bg-card-alt);
            color: var(--text-primary);
            text-decoration: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
        }
        
        .action-btn:hover {
            background: linear-gradient(90deg, #7b4cff, #9b6dff);
            color: #fff;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(123, 76, 255, 0.3);
        }


        
        /* Recent Projects - Modern Card */
        .recent-projects {
            background: var(--bg-card);
            padding: 35px 40px;
            border-radius: 20px;
            border: 1px solid var(--border-accent);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }
        
        [data-theme="light"] .recent-projects {
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }
        
        .recent-projects:hover {
            box-shadow: 0 8px 32px rgba(123, 76, 255, 0.12);
        }
        
        .recent-projects h2 {
            font-size: 20px;
            margin-bottom: 25px;
            color: var(--text-primary);
            font-weight: 600;
        }
        
        .project-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .project-item {
            background: var(--bg-card-alt);
            padding: 20px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }
        
        .project-item:hover {
            border-color: rgba(123, 76, 255, 0.3);
            transform: translateY(-2px);
        }
        
        .project-item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .project-info h4 {
            color: var(--text-primary);
            font-size: 15px;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .project-info p {
            color: var(--text-muted);
            font-size: 13px;
        }


        
        /* Mobile Responsive */
        @media (max-width: 1200px) {
            .stat-card,
            .quick-actions,
            .recent-projects {
                padding: 30px;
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
            
            .stat-card,
            .quick-actions,
            .recent-projects {
                padding: 25px;
                border-radius: 16px;
            }
            
            .header h1 {
                font-size: 26px;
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
            
            .stat-card,
            .quick-actions,
            .recent-projects {
                padding: 20px;
                border-radius: 14px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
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
                <li><a href="dashboard.php" class="active"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> <span>Profile</span></a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i> <span>About</span></a></li>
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
                    <h1>Dashboard</h1>
                    <p>Selamat datang kembali, <?php echo $_SESSION['admin_username']; ?>!</p>
                </div>
                <div class="header-actions">
                    <button class="theme-toggle" id="themeToggle" title="Toggle Light/Dark Mode">
                        <i class="fas fa-sun"></i>
                    </button>
                </div>
            </div>

            <div class="content-container">
            <!-- Stats Cards -->

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $profile['nama']; ?></h3>
                        <p>Nama Lengkap</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $skills_count; ?></h3>
                        <p>Total Skills</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $projects_count; ?></h3>
                        <p>Total Projects</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $about['experience']; ?> Tahun</h3>
                        <p>Pengalaman Kerja</p>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>Aksi Cepat</h2>
                <div class="action-buttons">
                    <a href="profile.php" class="action-btn"><i class="fas fa-edit"></i> Edit Profile</a>
                    <a href="about.php" class="action-btn"><i class="fas fa-info"></i> Edit About</a>
                    <a href="skills.php" class="action-btn"><i class="fas fa-plus"></i> Tambah Skill</a>
                    <a href="projects.php" class="action-btn"><i class="fas fa-plus"></i> Tambah Project</a>
                    <a href="contact.php" class="action-btn"><i class="fas fa-phone"></i> Edit Contact</a>
                    <a href="../index.php" class="action-btn" target="_blank"><i class="fas fa-eye"></i> Lihat Website</a>
                </div>
            </div>
            
            <!-- Recent Projects -->
            <div class="recent-projects">
                <h2>Project Terbaru</h2>
                <div class="project-list">
                    <?php while($project = $recent_projects->fetch_assoc()): ?>
                    <div class="project-item">
                        <img src="../uploads/projects/<?php echo !empty($project['gambar']) ? $project['gambar'] : 'default.jpg'; ?>" alt="<?php echo $project['nama_project']; ?>">
                        <div class="project-info">
                            <h4><?php echo $project['nama_project']; ?></h4>
                            <p><?php echo substr($project['deskripsi'], 0, 50); ?>...</p>
                        </div>
                    </div>
                    <?php endwhile; ?>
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
