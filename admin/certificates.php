<?php
require_once "../inc/config.php";

$currentPage = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

/* ===== ADD CERTIFICATE ===== */
if (isset($_POST['add'])) {
    $stmt = $conn->prepare(
        "INSERT INTO certificates (title, date) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $_POST['title'], $_POST['date']);
    $stmt->execute();
    header("Location: certificates.php");
    exit;
}

/* ===== UPDATE CERTIFICATE ===== */
if (isset($_POST['update'])) {
    $stmt = $conn->prepare(
        "UPDATE certificates SET title=?, date=? WHERE id=?"
    );
    $stmt->bind_param(
        "ssi",
        $_POST['title'],
        $_POST['date'],
        $_POST['id']
    );
    $stmt->execute();
    header("Location: certificates.php");
    exit;
}

/* ===== DELETE CERTIFICATE ===== */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare(
        "DELETE FROM certificates WHERE id=?"
    );
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: certificates.php");
    exit;
}

/* ===== FETCH CERTIFICATES ===== */
$certificates = $conn->query(
    "SELECT * FROM certificates ORDER BY id ASC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin • Certificates</title>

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

  <!-- ADD CERTIFICATE -->
  <div class="card">
    <h2>Certificates</h2>
    <p>Add, edit, or delete certificates shown on your portfolio.</p>

    <form method="POST">
      <div class="form-group">
        <label>Certificate Title</label>
        <input type="text" name="title" required>
      </div>

      <div class="form-group">
        <label>Date (optional)</label>
        <input type="text" name="date">
      </div>

      <div class="actions-row">
        <button name="add">Add Certificate</button>
      </div>
    </form>
  </div>

  <!-- EXISTING CERTIFICATES -->
  <?php while ($c = $certificates->fetch_assoc()): ?>
  <div class="card">
    <form method="POST">
      <input type="hidden" name="id" value="<?= $c['id'] ?>">

      <div class="form-group">
        <label>Certificate Title</label>
        <input type="text" name="title"
               value="<?= htmlspecialchars($c['title']) ?>">
      </div>

      <div class="form-group">
        <label>Date</label>
        <input type="text" name="date"
               value="<?= htmlspecialchars($c['date']) ?>">
      </div>

      <div class="actions-row">
        <button name="update">Save Changes</button>
        <a href="?delete=<?= $c['id'] ?>"
           onclick="return confirm('Delete this certificate?')">
          <button type="button" class="delete">Delete</button>
        </a>
      </div>
    </form>
  </div>
  <?php endwhile; ?>

</div>

</body>
</html>
