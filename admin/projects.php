<?php
require_once "../inc/config.php";

$currentPage = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

/* ===== ADD PROJECT ===== */
if (isset($_POST['add'])) {

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $image);

    $stmt = $conn->prepare(
        "INSERT INTO projects (title, description, link, image) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "ssss",
        $_POST['title'],
        $_POST['description'],
        $_POST['link'],
        $image
    );
    $stmt->execute();

    header("Location: projects.php");
    exit;
}

/* ===== UPDATE PROJECT ===== */
if (isset($_POST['update'])) {

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../images/" . $image);

        $stmt = $conn->prepare(
            "UPDATE projects SET title=?, description=?, link=?, image=? WHERE id=?"
        );
        $stmt->bind_param(
            "ssssi",
            $_POST['title'],
            $_POST['description'],
            $_POST['link'],
            $image,
            $_POST['id']
        );
    } else {
        $stmt = $conn->prepare(
            "UPDATE projects SET title=?, description=?, link=? WHERE id=?"
        );
        $stmt->bind_param(
            "sssi",
            $_POST['title'],
            $_POST['description'],
            $_POST['link'],
            $_POST['id']
        );
    }

    $stmt->execute();
    header("Location: projects.php");
    exit;
}

/* ===== DELETE PROJECT ===== */
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM projects WHERE id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: projects.php");
    exit;
}

/* ===== FETCH PROJECTS ===== */
$projects = $conn->query("SELECT * FROM projects ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin • Projects</title>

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

  <!-- ADD PROJECT -->
  <div class="card">
    <h2>Projects</h2>
    <p>Add, edit, or delete projects shown on your portfolio.</p>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>Project Title</label>
        <input type="text" name="title" required>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" required></textarea>
      </div>

      <div class="form-group">
        <label>Project Link</label>
        <input type="text" name="link" required>
      </div>

      <div class="form-group">
        <label>Image</label>
        <input type="file" name="image" required>
      </div>

      <div class="actions-row">
        <button name="add">Add Project</button>
      </div>
    </form>
  </div>

  <!-- EXISTING PROJECTS -->
  <?php while ($row = $projects->fetch_assoc()): ?>
  <div class="card">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">

      <div class="form-group">
        <label>Project Title</label>
        <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>">
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($row['description']) ?></textarea>
      </div>

      <div class="form-group">
        <label>Project Link</label>
        <input type="text" name="link" value="<?= htmlspecialchars($row['link']) ?>">
      </div>

      <div class="form-group">
        <label>Change Image (optional)</label>
        <input type="file" name="image">
      </div>

      <div class="actions-row">
        <button name="update">Save Changes</button>
        <a href="?delete=<?= $row['id'] ?>"
           onclick="return confirm('Delete this project?')">
          <button type="button" class="delete">Delete</button>
        </a>
      </div>
    </form>
  </div>
  <?php endwhile; ?>

</div>

</body>
</html>
