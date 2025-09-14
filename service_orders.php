<?php
include 'db.php';
$sql = "SELECT so.order_id, b.booking_id, s.service_name, so.quantity 
        FROM service_orders so
        JOIN bookings b ON so.booking_id=b.booking_id
        JOIN services s ON so.service_id=s.service_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Service Orders</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
  <h2>Service Orders</h2>
  <a href="add_service_order.php" class="btn btn-success mb-3">+ Add Service Order</a>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Order ID</th><th>Booking ID</th><th>Service</th><th>Quantity</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['order_id'] ?></td>
        <td><?= $row['booking_id'] ?></td>
        <td><?= $row['service_name'] ?></td>
        <td><?= $row['quantity'] ?></td>
        <td>
          <a href="edit_service_order.php?id=<?= $row['order_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="delete_service_order.php?id=<?= $row['order_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete order?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
