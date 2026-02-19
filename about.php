<?php
require_once 'config.php';

// Ambil data profile
$profile_result = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $profile_result->fetch_assoc();

// Ambil data about
$about_result = $conn->query("SELECT * FROM about LIMIT 1");
$about = $about_result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About - <?php echo $profile['nama']; ?></title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  
  <!-- Navbar -->
  <nav class="navbar">
    <div class="nav-container">
      <a href="index.php" class="logo"><?php echo $profile['nama']; ?></a>
      <ul class="nav-menu">
        <li><a href="index.php" class="nav-link">Home</a></li>
        <li><a href="about.php" class="nav-link active">About</a></li>
        <li><a href="skills.php" class="nav-link">Skills</a></li>
        <li><a href="projects.php" class="nav-link">Projects</a></li>
        <li><a href="contact.php" class="nav-link">Contact</a></li>
        <li>
          <button class="theme-toggle" id="themeToggle">
            <i class="fas fa-moon"></i>
          </button>
        </li>
      </ul>
      <div class="hamburger">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </nav>

  <!-- About Section -->
  <section class="about-page">
    <div class="container">
      <h2 class="section-title">TENTANG SAYA</h2>
      <div class="about-cards-container">
        <!-- Photo Card -->
        <div class="about-card photo-card">
          <div class="card-inner">
            <img src="uploads/profile/<?php echo !empty($about['photo']) ? $about['photo'] : 'default.jpg'; ?>" alt="Foto Profil">
          </div>
        </div>
        
        <!-- Description Card -->
        <div class="about-card description-card">
          <div class="card-inner">
            <h3 class="card-title">Tentang Saya</h3>
            <p class="card-description"><?php echo nl2br(htmlspecialchars($about['description'])); ?></p>
          </div>
        </div>
        
        <!-- Stats Card -->
        <div class="about-card stats-card">
          <div class="card-inner">
            <h3 class="card-title">Statistik</h3>
            <div class="about-stats">
              <div class="stat-box">
                <span class="stat-number"><?php echo $about['projects']; ?></span>
                <span class="stat-label">Projects</span>
              </div>
              <div class="stat-box">
                <span class="stat-number"><?php echo $about['experience']; ?></span>
                <span class="stat-label">Tahun Pengalaman</span>
              </div>
              <div class="stat-box">
                <span class="stat-number"><?php echo $about['awards']; ?></span>
                <span class="stat-label">Penghargaan</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; <?php echo date('Y'); ?> <?php echo $profile['nama']; ?>. All rights reserved.</p>
  </footer>

  <script src="script.js"></script>
</body>
</html>
