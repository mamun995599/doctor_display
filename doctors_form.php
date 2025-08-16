l<?php
require_once 'db.php'; // Using shared PDO connection from db.php

$message = "";

// Handle Add or Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $name = $_POST['name'];
    $specialty = $_POST['specialty'];
    $degrees = $_POST['degrees'];
    $position = $_POST['position'];
    $hospital = $_POST['hospital'];
    $visiting_time = $_POST['visiting_time'];
    $photo_url = $_POST['photo_url'];

    if ($id > 0) {
        // Update
        $stmt = $pdo->prepare("UPDATE doctors SET name=?, specialty=?, degrees=?, position=?, hospital=?, visiting_time=?, photo_url=? WHERE id=?");
        $stmt->execute([$name, $specialty, $degrees, $position, $hospital, $visiting_time, $photo_url, $id]);
        $message = "Doctor updated.";
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO doctors (name, specialty, degrees, position, hospital, visiting_time, photo_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $specialty, $degrees, $position, $hospital, $visiting_time, $photo_url]);
        $message = "Doctor added.";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM doctors WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Doctor deleted.";
}

// Fetch doctor for editing
$editDoctor = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
    $stmt->execute([$id]);
    $editDoctor = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <title>Doctor Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3 class="mb-4 text-center">🩺 Doctor Management</h3>

  <?php if ($message): ?>
    <div class="alert alert-info"><?= $message ?></div>
  <?php endif; ?>

  <!-- Doctor Form -->
  <div class="card mb-4">
    <div class="card-body">
      <form method="POST">
        <input type="hidden" name="id" value="<?= $editDoctor['id'] ?? 0 ?>">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Doctor Name</label>
            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($editDoctor['name'] ?? '') ?>">
          </div>
          <div class="form-group col-md-6">
            <label>Specialty</label>
            <input type="text" name="specialty" class="form-control" value="<?= htmlspecialchars($editDoctor['specialty'] ?? '') ?>">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Degrees</label>
            <input type="text" name="degrees" class="form-control" value="<?= htmlspecialchars($editDoctor['degrees'] ?? '') ?>">
          </div>
          <div class="form-group col-md-6">
            <label>Position</label>
            <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($editDoctor['position'] ?? '') ?>">
          </div>
        </div>

        <div class="form-group">
          <label>Hospital</label>
          <input type="text" name="hospital" class="form-control" value="<?= htmlspecialchars($editDoctor['hospital'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label>Visiting Time</label>
          <input type="text" name="visiting_time" class="form-control" value="<?= htmlspecialchars($editDoctor['visiting_time'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label>Photo URL</label>
          <input type="text" name="photo_url" class="form-control" value="<?= htmlspecialchars($editDoctor['photo_url'] ?? '') ?>">
        </div>

        <button class="btn btn-success" type="submit"><?= $editDoctor ? 'Update' : 'Add Doctor' ?></button>
        <?php if ($editDoctor): ?>
          <a href="doctors_form.php" class="btn btn-secondary ml-2">Cancel</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <!-- Doctors List -->
  <h5>Doctors List</h5>
  <table class="table table-bordered table-striped">
    <thead class="thead-dark">
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Specialty</th>
        <th>Degrees</th>
        <th>Position</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $stmt = $pdo->query("SELECT * FROM doctors ORDER BY id DESC");
      while ($d = $stmt->fetch(PDO::FETCH_ASSOC)):
      ?>
      <tr>
        <td><?= $d['id'] ?></td>
        <td><?= htmlspecialchars($d['name']) ?></td>
        <td><?= htmlspecialchars($d['specialty']) ?></td>
        <td><?= htmlspecialchars($d['degrees']) ?></td>
        <td><?= htmlspecialchars($d['position']) ?></td>
        <td>
          <a href="?edit=<?= $d['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
          <a href="?delete=<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete doctor?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>