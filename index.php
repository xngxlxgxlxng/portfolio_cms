<?php
require_once "inc/config.php";

/* FETCH CONTENT FROM DATABASE */
$home      = $conn->query("SELECT * FROM home WHERE id=1")->fetch_assoc();
$about     = $conn->query("SELECT * FROM about WHERE id=1")->fetch_assoc();
$skills    = $conn->query("SELECT * FROM skills ORDER BY id ASC");
$projects  = $conn->query("SELECT * FROM projects ORDER BY id ASC");
$certs     = $conn->query("SELECT * FROM certificates ORDER BY id ASC");
$edu       = $conn->query("SELECT * FROM education ORDER BY id ASC");
$contacts  = $conn->query("SELECT * FROM contact ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>IT Student Portfolio</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>
  <!-- Navbar -->
  <header>
    <nav class="navbar">
      <h1 class="logo">Angela G.</h1>
      <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#certificates">Certificates</a></li>
        <li><a href="#education">Education</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- Home -->
<section id="home" class="hero">
  <div class="hero-text">

    <?php if (!empty($home['profile_image'])): ?>
      <img 
        src="images/<?= htmlspecialchars($home['profile_image']) ?>" 
        alt="Profile Picture"
        class="profile-pic"
      >
    <?php endif; ?>

    <h2>
      <?= htmlspecialchars($home['headline'] ?? '') ?>
    </h2>

    <p>
      <?php
        /**
         * Tagline format from admin:
         * Aspiring | Angela Mae Galang | IT Professional, Front-End & Game Developer, IT Technician
         */
        if (!empty($home['tagline'])) {

          $parts = array_map('trim', explode('|', $home['tagline']));

          foreach ($parts as $index => $part) {

            // Aspiring = WHITE
            if ($index === 0) {
              echo htmlspecialchars($part);
            } 
            // Name + Roles = HIGHLIGHT
            else {
              echo '<span class="highlight">' . htmlspecialchars($part) . '</span>';
            }

            // Separator
            if ($index < count($parts) - 1) {
              echo ' | ';
            }
          }
        }
      ?>
    </p>

  </div>
</section>

  <!-- ABOUT -->
<section id="about" class="section about-section">

  <h2 class="section-title">About Me</h2>

  <?php if (!empty($about['content'])): ?>
    <p class="about-text">
      <?= nl2br(htmlspecialchars($about['content'])) ?>
    </p>
  <?php endif; ?>

  <p class="about-meta">
    <?php if (!empty($about['location'])): ?>
      <span>
        <i class="fas fa-map-marker-alt"></i>
        <?= htmlspecialchars($about['location']) ?>
      </span>
    <?php endif; ?>

    <?php if (!empty($about['language'])): ?>
      <span class="separator">|</span>
      <span>
        <i class="fas fa-language"></i>
        <?= htmlspecialchars($about['language']) ?>
      </span>
    <?php endif; ?>
  </p>

</section>

  <!-- Skills -->
<section id="skills" class="section">
  <h2>Skills</h2>

  <div class="skills-grid">
    <?php while ($row = $skills->fetch_assoc()): ?>
      <div class="skill">
        <h3><?= htmlspecialchars($row['title']) ?></h3>
        <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
      </div>
    <?php endwhile; ?>
  </div>
</section>

  <!-- Projects -->
<section id="projects" class="section">
  <h2>Projects</h2>

  <div class="cards">
    <?php while ($p = $projects->fetch_assoc()): ?>
      <div class="card">
        <img
          src="images/<?= htmlspecialchars($p['image']) ?>"
          class="project-img"
          alt="<?= htmlspecialchars($p['title']) ?>"
        >

        <h3><?= htmlspecialchars($p['title']) ?></h3>
        <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>

        <a href="<?= htmlspecialchars($p['link']) ?>" class="btn" target="_blank">
          View Project
        </a>
      </div>
    <?php endwhile; ?>
  </div>
</section>

  <!-- Certificates -->
<section id="certificates" class="section">
  <h2>Certificates</h2>

  <div class="certificates-grid">
    <?php while ($c = $certs->fetch_assoc()): ?>
      <div class="certificate-card">
        <p>
          <?= htmlspecialchars($c['title']) ?>
          <?php if (!empty($c['date'])): ?>
            – <span><?= htmlspecialchars($c['date']) ?></span>
          <?php endif; ?>
        </p>
      </div>
    <?php endwhile; ?>
  </div>
</section>

  <!-- Education -->
<section id="education" class="section">
  <h2>Education</h2>

  <div class="education-grid">
    <?php while ($e = $edu->fetch_assoc()): ?>
      <div class="edu-wrapper">
        <?php if (!empty($e['image'])): ?>
          <img
            src="images/<?= htmlspecialchars($e['image']) ?>"
            class="edu-logo-top"
            alt="<?= htmlspecialchars($e['school']) ?>"
          >
        <?php endif; ?>

        <p>
          <strong><?= htmlspecialchars($e['year']) ?>:</strong>
          <?= htmlspecialchars($e['school']) ?>
        </p>
      </div>
    <?php endwhile; ?>
  </div>
</section>

  <!-- Contact -->
<section id="contact" class="section contact">
  <h2>Contact</h2>

  <?php while ($c = $contacts->fetch_assoc()): ?>
    <p>
      <?php
        $type  = strtolower($c['type']);
        $value = htmlspecialchars($c['value']);

        if ($type === 'phone') {
          echo '<i class="fas fa-phone"></i> ';
          echo '<a href="tel:' . $value . '">' . $value . '</a>';
        }
        elseif ($type === 'email') {
          echo '<i class="fas fa-envelope"></i> ';
          echo '<a href="mailto:' . $value . '">' . $value . '</a>';
        }
        elseif ($type === 'facebook') {
          echo '<i class="fab fa-facebook"></i> ';
          echo '<a href="' . $value . '" target="_blank">Facebook</a>';
        }
        elseif ($type === 'github') {
          echo '<i class="fab fa-github"></i> ';
          echo '<a href="' . $value . '" target="_blank">GitHub</a>';
        }
        else {
          echo '<i class="fas fa-link"></i> ';
          echo '<a href="' . $value . '" target="_blank">' . ucfirst($type) . '</a>';
        }
      ?>
    </p>
  <?php endwhile; ?>

  <!-- EMAIL FORM (HINDI NAWAWALA) -->
  <form method="POST" action="admin/emailjs.php" id="contact-form">

  <input type="text" id="name" name="name" placeholder="Name" required>

  <input type="email" id="email" name="email" placeholder="Email" required>

  <textarea id="message" name="message" placeholder="Message" required></textarea>

  <button type="submit" class="btn">Send</button>

</form>


  <!-- Footer -->
  <footer>
    <p>&copy; 2025 MyPortfolio | Designed by Angela Mae Galang</p>
  </footer>

  <!-- EmailJS library (must be before your script) -->
  <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

  <!-- Your script (controls animations + EmailJS form submit) -->
  <script src="script.js"></script>
</body>
</html>