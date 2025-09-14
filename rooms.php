<?php
// rooms.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "hotel_booking";

// Connect to database
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Add Room
if (isset($_POST['add_room'])) {
    $room_number = $_POST['room_number'];
    $type_id     = $_POST['type_id'];
    $status      = $_POST['status'];

    $sql = "INSERT INTO rooms (room_number, type_id, status) VALUES ('$room_number', '$type_id', '$status')";
    if ($conn->query($sql)) {
        echo "<script>alert('Room added successfully!'); window.location='rooms.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Handle Delete Room
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM rooms WHERE room_id=$id";
    if ($conn->query($sql)) {
        echo "<script>alert('Room deleted successfully!'); window.location='rooms.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch Rooms with Room Type
$sql = "SELECT r.room_id, r.room_number, r.status, t.type_name, t.price_per_night
        FROM rooms r
        JOIN room_types t ON r.type_id = t.type_id";
$result = $conn->query($sql);

// Fetch Room Types for dropdown
$type_sql = "SELECT * FROM room_types";
$type_result = $conn->query($type_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hotel Rooms</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center mb-4">Hotel Room Management</h2>

  <!-- Add Room Form -->
  <div class="card mb-4">
    <div class="card-header bg-primary text-white">Add New Room</div>
    <div class="card-body">
      <form method="POST" class="row g-3">
        <div class="col-md-3">
          <input type="text" name="room_number" class="form-control" placeholder="Room Number" required>
        </div>
        <div class="col-md-3">
          <select name="type_id" class="form-select" required>
            <option value="">Select Type</option>
            <?php while ($row = $type_result->fetch_assoc()) { ?>
              <option value="<?= $row['type_id']; ?>">
                <?= $row['type_name']; ?> (Rs.<?= $row['price_per_night']; ?>)
              </option>
            <?php } ?>
          </select>
        </div>
        <div class="col-md-3">
          <select name="status" class="form-select" required>
            <option value="available">Available</option>
            <option value="booked">Booked</option>
          </select>
        </div>
        <div class="col-md-3">
          <button type="submit" name="add_room" class="btn btn-success w-100">Add Room</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Rooms Table -->
  <div class="card">
    <div class="card-header bg-dark text-white">All Rooms</div>
    <div class="card-body">
      <table class="table table-bordered table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Room Number</th>
            <th>Type</th>
            <th>Price/Night</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0) { 
              while ($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= $row['room_id']; ?></td>
              <td><?= $row['room_number']; ?></td>
              <td><?= $row['type_name']; ?></td>
              <td>Rs.<?= $row['price_per_night']; ?></td>
              <td>
                <?php if ($row['status'] == 'available') { ?>
                  <span class="badge bg-success">Available</span>
                <?php } else { ?>
                  <span class="badge bg-danger">Booked</span>
                <?php } ?>
              </td>
              <td>
                <a href="rooms.php?delete=<?= $row['room_id']; ?>" class="btn btn-sm btn-danger" 
                   onclick="return confirm('Are you sure?')">Delete</a>
              </td>
            </tr>
          <?php } } else { ?>
            <tr><td colspan="6" class="text-center">No rooms found</td></tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
