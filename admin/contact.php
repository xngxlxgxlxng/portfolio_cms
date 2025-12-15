<?php
require_once "../inc/config.php";

$currentPage = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

/* ADD */
if (isset($_POST['add'])) {
    $stmt = $conn->prepare(
        "INSERT INTO contact (type, value) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $_POST['type'], $_POST['value']);
    $stmt->execute();

    header("Location: contact.php");
    exit;
}

/* UPDATE */
if (isset($_POST['update'])) {
    $stmt = $conn->prepare(
        "UPDATE contact SET type=?, value=? WHERE id=?"
    );
    $stmt->bind_param(
        "ssi",
        $_POST['type'],
        $_POST['value'],
        $_POST['id']
    );
    $stmt->execute();

    header("Location: contact.php");
    exit;
}

/* DELETE */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare(
        "DELETE FROM contact WHERE id=?"
    );
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();

    header("Location: contact.php");
    exit;
}

/* FETCH CONTACTS */
$contacts = $conn->query(
    "SELECT * FROM contact ORDER BY id ASC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin • Contact</title>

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

  <!-- ADD CONTACT -->
  <div class="card">
    <h2>Contact Information</h2>
    <p>Add, edit, or remove contact details shown on your portfolio.</p>

    <form method="POST">
      <div class="form-group">
        <label>Type</label>
        <input type="text" name="type"
               placeholder="phone / email / facebook / github"
               required>
      </div>

      <div class="form-group">
        <label>Value</label>
        <input type="text" name="value" required>
      </div>

      <div class="actions-row">
        <button name="add">Add Contact</button>
      </div>
    </form>
  </div>

  <!-- EXISTING CONTACTS -->
  <?php while ($c = $contacts->fetch_assoc()): ?>
  <div class="card">
    <form method="POST">
      <input type="hidden" name="id" value="<?= $c['id'] ?>">

      <div class="form-group">
        <label>Type</label>
        <input type="text" name="type"
               value="<?= htmlspecialchars($c['type']) ?>">
      </div>

      <div class="form-group">
        <label>Value</label>
        <input type="text" name="value"
               value="<?= htmlspecialchars($c['value']) ?>">
      </div>

      <div class="actions-row">
        <button name="update">Save Changes</button>
        <a href="?delete=<?= $c['id'] ?>"
           onclick="return confirm('Delete this contact?')">
          <button type="button" class="delete">Delete</button>
        </a>
      </div>
    </form>
  </div>
  <?php endwhile; ?>

</div>

</body>
</html>
