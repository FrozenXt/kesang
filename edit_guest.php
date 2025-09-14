<?php
include 'db.php';
$id = $_GET['id'];

// Fetch guest
$guest = $conn->query("SELECT * FROM guests WHERE guest_id=$id")->fetch_assoc();

if ($_POST) {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE guests SET first_name='$fname', last_name='$lname', email='$email', phone='$phone' 
            WHERE guest_id=$id";
    if ($conn->query($sql)) {
        header("Location: guests.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Guest</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <h2>Edit Guest</h2>
  <form method="POST">
    <input type="text" name="first_name" value="<?= $guest['first_name'] ?>" class="form-control mb-2" required>
    <input type="text" name="last_name" value="<?= $guest['last_name'] ?>" class="form-control mb-2" required>
    <input type="email" name="email" value="<?= $guest['email'] ?>" class="form-control mb-2" required>
    <input type="text" name="phone" value="<?= $guest['phone'] ?>" class="form-control mb-2" required>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="guests.php" class="btn btn-secondary">Cancel</a>
  </form>
</body>
</html>
