<?php
include 'db.php';

// Fetch all guests
$result = $conn->query("SELECT * FROM guests");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Guest Management</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <h2>Guests</h2>
  <a href="add_guest.php" class="btn btn-success mb-3">+ Add Guest</a>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Phone</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['guest_id'] ?></td>
        <td><?= $row['first_name'] ?></td>
        <td><?= $row['last_name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['phone'] ?></td>
        <td>
          <a href="edit_guest.php?id=<?= $row['guest_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="delete_guest.php?id=<?= $row['guest_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete guest?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
