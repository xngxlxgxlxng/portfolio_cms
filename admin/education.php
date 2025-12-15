<?php
require_once "../inc/config.php";

$currentPage = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

/* ================= ADD EDUCATION ================= */
if (isset($_POST['add'])) {
    $school = $_POST['school'];
    $year   = $_POST['year'];

    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    $filename = time() . "_" . $image;
    move_uploaded_file($tmp, "../images/" . $filename);

    $stmt = $conn->prepare(
        "INSERT INTO education (school, year, image) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $school, $year, $filename);
    $stmt->execute();

    header("Location: education.php");
    exit;
}

/* ================= UPDATE EDUCATION ================= */
if (isset($_POST['update'])) {
    $id     = $_POST['id'];
    $school = $_POST['school'];
    $year   = $_POST['year'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmp   = $_FILES['image']['tmp_name'];

        $filename = time() . "_" . $image;
        move_uploaded_file($tmp, "../images/" . $filename);

        $stmt = $conn->prepare(
            "UPDATE education SET school=?, year=?, image=? WHERE id=?"
        );
        $stmt->bind_param("sssi", $school, $year, $filename, $id);
    } else {
        $stmt = $conn->prepare(
            "UPDATE education SET school=?, year=? WHERE id=?"
        );
        $stmt->bind_param("ssi", $school, $year, $id);
    }

    $stmt->execute();
    header("Location: education.php");
    exit;
}

/* ================= DELETE EDUCATION ================= */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM education WHERE id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();

    header("Location: education.php");
    exit;
}

/* ================= FETCH EDUCATION ================= */
$education = $conn->query(
    "SELECT * FROM education ORDER BY id ASC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin • Education</title>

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

  <!-- ADD EDUCATION -->
  <div class="card">
    <h2>Education</h2>
    <p>Add, edit, or delete education entries shown on your portfolio.</p>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>School</label>
        <input type="text" name="school" required>
      </div>

      <div class="form-group">
        <label>Year</label>
        <input type="text" name="year" required>
      </div>

      <div class="form-group">
        <label>Logo Image</label>
        <input type="file" name="image" class="file-input" required>
      </div>

      <div class="actions-row">
        <button name="add">Add Education</button>
      </div>
    </form>
  </div>

  <!-- EXISTING EDUCATION -->
  <?php while ($e = $education->fetch_assoc()): ?>
  <div class="card">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $e['id'] ?>">

      <!-- LOGO PREVIEW -->
      <div class="image-preview">
        <img src="../images/<?= htmlspecialchars($e['image']) ?>" alt="Logo">
      </div>

      <div class="form-group">
        <label>School</label>
        <input type="text" name="school"
               value="<?= htmlspecialchars($e['school']) ?>">
      </div>

      <div class="form-group">
        <label>Year</label>
        <input type="text" name="year"
               value="<?= htmlspecialchars($e['year']) ?>">
      </div>

      <div class="form-group">
        <label>Change Logo (optional)</label>
        <input type="file" name="image" class="file-input">
      </div>

      <div class="actions-row">
        <button name="update">Save Changes</button>
        <a href="?delete=<?= $e['id'] ?>"
           onclick="return confirm('Delete this education entry?')">
          <button type="button" class="delete">Delete</button>
        </a>
      </div>
    </form>
  </div>
  <?php endwhile; ?>

</div>

</body>
</html>
