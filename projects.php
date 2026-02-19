<?php
require_once 'config.php';

// Ambil data profile
$profile_result = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $profile_result->fetch_assoc();

// Ambil data projects
$projects_result = $conn->query("SELECT * FROM projects ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects - <?php echo $profile['nama']; ?></title>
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
        <li><a href="skills.php" class="nav-link">Skills</a></li>
        <li><a href="projects.php" class="nav-link active">Projects</a></li>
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

  <!-- Projects Section -->
  <section class="projects-page">
    <div class="container">
      <h2 class="section-title">PROJECTS</h2>
      <div class="projects-grid">
        <?php while($project = $projects_result->fetch_assoc()): ?>
        <div class="project-card">
          <div class="project-image">
            <img src="uploads/projects/<?php echo !empty($project['gambar']) ? $project['gambar'] : 'default.jpg'; ?>" alt="<?php echo $project['nama_project']; ?>">
          </div>
          <div class="project-content">
            <h3><?php echo $project['nama_project']; ?></h3>
            <p><?php echo $project['deskripsi']; ?></p>
            <a href="<?php echo $project['link']; ?>" target="_blank" class="btn btn-secondary">View Project</a>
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
