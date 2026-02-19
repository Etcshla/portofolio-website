<?php
require_once 'config.php';

// Ambil data profile
$profile_result = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $profile_result->fetch_assoc();

// Ambil data skills
$skills_result = $conn->query("SELECT * FROM skills ORDER BY level DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Skills - <?php echo $profile['nama']; ?></title>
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
        <li><a href="about.php" class="nav-link">About</a></li>
        <li><a href="skills.php" class="nav-link active">Skills</a></li>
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

  <!-- Skills Section -->
  <section class="skills-page">
    <div class="container">
      <h2 class="section-title">SKILLS</h2>
      <div class="skills-grid">
        <?php while($skill = $skills_result->fetch_assoc()): ?>
        <div class="skill-card">
          <div class="skill-info">
            <span class="skill-name"><?php echo $skill['nama_skill']; ?></span>
            <span class="skill-level"><?php echo $skill['level']; ?>%</span>
          </div>
          <div class="skill-progress">
            <div class="skill-progress-bar" style="width: <?php echo $skill['level']; ?>%"></div>
          </div>
        </div>
        <?php endwhile; ?>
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
