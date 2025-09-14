<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hotel_booking";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['amount'];
    $method = $_POST['method'];
    $payment_date = $_POST['payment_date'];

    $sql = "INSERT INTO payments (booking_id, amount, payment_date, method) 
            VALUES ('$booking_id', '$amount', '$payment_date', '$method')";

    if ($conn->query($sql) === TRUE) {
        $success = "Payment added successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Fetch bookings with guest names
$booking_sql = "SELECT b.booking_id, 
                       CONCAT(g.first_name, ' ', g.last_name) AS guest_name, 
                       r.room_number 
                FROM bookings b
                JOIN guests g ON b.guest_id = g.guest_id
                JOIN booking_rooms br ON b.booking_id = br.booking_id
                JOIN rooms r ON br.room_id = r.room_id";
$booking_result = $conn->query($booking_sql);

// Fetch all payments
$payment_sql = "SELECT p.payment_id, p.amount, p.payment_date, p.method,
                       CONCAT(g.first_name, ' ', g.last_name) AS guest_name, 
                       r.room_number, b.booking_id
                FROM payments p
                JOIN bookings b ON p.booking_id = b.booking_id
                JOIN guests g ON b.guest_id = g.guest_id
                JOIN booking_rooms br ON b.booking_id = br.booking_id
                JOIN rooms r ON br.room_id = r.room_id
                ORDER BY p.payment_date DESC";
$payment_result = $conn->query($payment_sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Payment - Hotel Booking</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

  <h2 class="text-center mb-4">💳 Manage Payments</h2>

  <!-- Success / Error Messages -->
  <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= $success ?></div>
  <?php elseif (!empty($error)): ?>
      <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <div class="row">
    <!-- Payment Form -->
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">Add New Payment</div>
        <div class="card-body">
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Booking</label>
              <select name="booking_id" class="form-select" required>
                <option value="">-- Select Booking --</option>
                <?php while ($row = $booking_result->fetch_assoc()): ?>
                  <option value="<?= $row['booking_id'] ?>">
                    Booking #<?= $row['booking_id'] ?> - <?= $row['guest_name'] ?> (Room <?= $row['room_number'] ?>)
                  </option>
                <?php endwhile; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Amount (Rs.)</label>
              <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Payment Method</label>
              <select name="method" class="form-select" required>
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="upi">UPI</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Payment Date</label>
              <input type="date" name="payment_date" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100">💾 Add Payment</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Payments List -->
    <div class="col-md-7">
      <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">All Payments</div>
        <div class="card-body">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Guest</th>
                <th>Room</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($payment_result->num_rows > 0): ?>
                <?php while ($row = $payment_result->fetch_assoc()): ?>
                  <tr>
                    <td><?= $row['payment_id'] ?></td>
                    <td><?= $row['guest_name'] ?></td>
                    <td><?= $row['room_number'] ?></td>
                    <td>₹<?= number_format($row['amount'], 2) ?></td>
                    <td><?= ucfirst($row['method']) ?></td>
                    <td><?= $row['payment_date'] ?></td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="6" class="text-center text-muted">No payments found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>

</body>
</html>
