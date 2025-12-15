<?php
require_once "../inc/config.php";

$currentPage = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

/* ===== SAVE HOME CONTENT ===== */
if (isset($_POST['save'])) {

    $headline = $_POST['headline'];
    $tagline  = $_POST['tagline'];

    if (!empty($_FILES['profile_image']['name'])) {
        $filename = time() . '_' . $_FILES['profile_image']['name'];
        $target   = "../images/" . $filename;
        move_uploaded_file($_FILES['profile_image']['tmp_name'], $target);

        $stmt = $conn->prepare(
            "UPDATE home SET headline=?, tagline=?, profile_image=? WHERE id=1"
        );
        $stmt->bind_param("sss", $headline, $tagline, $filename);
    } else {
        $stmt = $conn->prepare(
            "UPDATE home SET headline=?, tagline=? WHERE id=1"
        );
        $stmt->bind_param("ss", $headline, $tagline);
    }

    $stmt->execute();
}

/* ===== GET HOME CONTENT ===== */
$home = $conn->query("SELECT * FROM home WHERE id=1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin • Home</title>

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

<!-- MAIN CONTENT -->
<div class="main">
  <div class="card">
    <h2>Home Section</h2>

    <form method="POST" enctype="multipart/form-data">

      <div class="form-group">
        <label>Profile Image</label>
        <input type="file" name="profile_image">
      </div>

      <div class="form-group">
        <label>Headline</label>
        <input type="text" name="headline"
               value="<?= htmlspecialchars($home['headline']) ?>">
      </div>

      <div class="form-group full">
        <label>Tagline</label>
        <textarea name="tagline"><?= htmlspecialchars($home['tagline']) ?></textarea>
      </div>

      <div class="actions-row">
        <button name="save">Save Changes</button>
      </div>

    </form>
  </div>
</div>

</body>
</html>
