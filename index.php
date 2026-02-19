<?php
require_once 'config.php';

// Ambil data profile
$profile_result = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $profile_result->fetch_assoc();

// Ambil data about
$about_result = $conn->query("SELECT * FROM about LIMIT 1");
$about = $about_result->fetch_assoc();

// Ambil foto hero background dari profile
$hero_background = !empty($profile['foto']) ? $profile['foto'] : 'IMG_7010.JPG';

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $profile['nama']; ?> - Portfolio</title>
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

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-background">
      <img src="uploads/profile/<?php echo $hero_background; ?>" alt="Hero Background">
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <p class="hero-greeting">Hi, I'm</p>
      <h1 class="hero-name"><?php echo $profile['nama']; ?></h1>
      <h2 class="hero-headline"><?php echo $profile['headline']; ?></h2>
      <p class="hero-description">
        <?php echo $profile['description']; ?>
      </p>

      <a href="download.php" class="btn btn-primary">Download CV</a>
    </div>


  </section>

  <!-- About Section -->
  <section id="about" class="about">
    <div class="container">
      <div class="about-container">
        <div class="about-image">
          <img src="uploads/profile/<?php echo !empty($about['photo']) ? $about['photo'] : 'default.jpg'; ?>" alt="Foto Profil">
        </div>
        <div class="about-text">
          <h2 class="section-title">TENTANG SAYA</h2>
          <p><?php echo $about['description']; ?></p>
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
  </section>

  <!-- Skills Section -->
  <section id="skills" class="skills">
    <div class="container">
      <h2 class="section-title">SKILLS</h2>
      <div class="skills-grid">
        <?php
        $skills_result = $conn->query("SELECT * FROM skills ORDER BY level DESC");
        while($skill = $skills_result->fetch_assoc()):
        ?>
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

  <!-- Projects Section -->
  <section id="projects" class="projects">
    <div class="container">
      <h2 class="section-title">PROJECTS</h2>
      <div class="projects-grid">
        <?php
        $projects_result = $conn->query("SELECT * FROM projects ORDER BY id DESC");
        while($project = $projects_result->fetch_assoc()):
        ?>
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

  <!-- Contact Section -->
  <section id="contact" class="contact">
    <div class="container">
      <h2 class="section-title">CONTACT</h2>
      <div class="contact-grid">
        <?php
        $contact_result = $conn->query("SELECT * FROM contact LIMIT 1");
        $contact = $contact_result->fetch_assoc();
        ?>
        <a href="mailto:<?php echo $contact['email']; ?>" class="contact-card">
          <i class="fas fa-envelope"></i>
          <span>Email</span>
        </a>
        <a href="https://wa.me/<?php echo $contact['whatsapp']; ?>" target="_blank" class="contact-card">
          <i class="fab fa-whatsapp"></i>
          <span>WhatsApp</span>
        </a>
        <a href="<?php echo $contact['instagram']; ?>" target="_blank" class="contact-card">
          <i class="fab fa-instagram"></i>
          <span>Instagram</span>
        </a>
        <a href="<?php echo $contact['linkedin']; ?>" target="_blank" class="contact-card">
          <i class="fab fa-linkedin"></i>
          <span>LinkedIn</span>
        </a>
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
