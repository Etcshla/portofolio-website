<?php
require_once 'config.php';

// Ambil data profile
$profile_result = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $profile_result->fetch_assoc();

// Ambil data contact
$contact_result = $conn->query("SELECT * FROM contact LIMIT 1");
$contact = $contact_result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact - <?php echo $profile['nama']; ?></title>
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
        <li><a href="contact.php" class="nav-link active">Contact</a></li>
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

  <!-- Contact Section -->
  <section class="contact-page">
    <div class="container">
      <h2 class="section-title">CONTACT</h2>
      <div class="contact-grid">
        <a href="mailto:<?php echo $contact['email']; ?>" class="contact-card">
          <i class="fas fa-envelope"></i>
          <span>Email</span>
          <p><?php echo $contact['email']; ?></p>
        </a>
        <a href="https://wa.me/<?php echo $contact['whatsapp']; ?>" target="_blank" class="contact-card">
          <i class="fab fa-whatsapp"></i>
          <span>WhatsApp</span>
          <p><?php echo $contact['whatsapp']; ?></p>
        </a>
        <a href="<?php echo $contact['instagram']; ?>" target="_blank" class="contact-card">
          <i class="fab fa-instagram"></i>
          <span>Instagram</span>
          <p>@<?php echo str_replace('https://instagram.com/', '', $contact['instagram']); ?></p>
        </a>
        <a href="<?php echo $contact['linkedin']; ?>" target="_blank" class="contact-card">
          <i class="fab fa-linkedin"></i>
          <span>LinkedIn</span>
          <p>LinkedIn Profile</p>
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
