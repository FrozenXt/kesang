<?php
include 'db.php';

if ($_POST) {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO guests (first_name, last_name, email, phone) 
            VALUES ('$fname', '$lname', '$email', '$phone')";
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
  <title>Add Guest</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <h2>Add Guest</h2>
  <form method="POST">
    <input type="text" name="first_name" class="form-control mb-2" placeholder="First Name" required>
    <input type="text" name="last_name" class="form-control mb-2" placeholder="Last Name" required>
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="text" name="phone" class="form-control mb-2" placeholder="Phone" required>
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="guests.php" class="btn btn-secondary">Cancel</a>
  </form>
</body>
</html>
