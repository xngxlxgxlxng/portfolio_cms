<?php
require_once "../inc/config.php";

$currentPage = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

/* ===== SAVE ABOUT ===== */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $conn->prepare("
        UPDATE about 
        SET content = ?, location = ?, language = ?
        WHERE id = 1
    ");
    $stmt->bind_param(
        "sss",
        $_POST['content'],
        $_POST['location'],
        $_POST['language']
    );
    $stmt->execute();
}

/* ===== FETCH ABOUT ===== */
$about = $conn->query("SELECT * FROM about WHERE id = 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin • About</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- ADMIN STYLE -->
<link rel="stylesheet" href="/portfolio_cms/admin/admin.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="topbar">
  <div class="brand">Angela G.</div>

  <nav>
    <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-house"></i> Home
    </a>

    <a href="about.php" class="<?= $currentPage == 'about.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-user"></i> About
    </a>

    <a href="skills.php" class="<?= $currentPage == 'skills.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-brain"></i> Skills
    </a>

    <a href="projects.php" class="<?= $currentPage == 'projects.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-diagram-project"></i> Projects
    </a>

    <a href="certificates.php" class="<?= $currentPage == 'certificates.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-certificate"></i> Certificates
    </a>

    <a href="education.php" class="<?= $currentPage == 'education.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-graduation-cap"></i> Education
    </a>

    <a href="contact.php" class="<?= $currentPage == 'contact.php' ? 'active' : '' ?>">
      <i class="fa-solid fa-envelope"></i> Contact
    </a>
  </nav>

  <div class="actions">
    <a href="../index.php" target="_blank" class="view">
      <i class="fa-solid fa-eye"></i> View Site
    </a>

    <a href="logout.php" class="logout">
      <i class="fa-solid fa-right-from-bracket"></i> Logout
    </a>
  </div>
</div>

<!-- MAIN -->
<div class="main">
  <div class="card">
    <h2>About Me</h2>
    <p>Edit your personal description and location / language details.</p>

    <form method="POST">
      <div class="form-group full">
        <label>About Description</label>
        <textarea name="content" required><?= htmlspecialchars($about['content']) ?></textarea>
      </div>

      <div class="form-group">
        <label>Location</label>
        <input type="text" name="location"
               value="<?= htmlspecialchars($about['location']) ?>" required>
      </div>

      <div class="form-group">
        <label>Language</label>
        <input type="text" name="language"
               value="<?= htmlspecialchars($about['language']) ?>" required>
      </div>

      <div class="actions-row">
        <button type="submit">Save Changes</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
