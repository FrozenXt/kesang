<?php
$mysqli = new mysqli("localhost", "root", "", "hotel_booking");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$sql = "SELECT p.payment_id, b.booking_id, g.first_name, g.last_name, 
               p.amount, p.payment_date, p.method as payment_method
        FROM payments p
        JOIN bookings b ON p.booking_id = b.booking_id
        JOIN guests g ON b.guest_id = g.guest_id
        ORDER BY p.payment_date DESC";
$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 20px; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #2c3e50; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .button { padding: 6px 10px; border-radius: 5px; text-decoration: none; }
        .edit-btn { background: #3498db; color: white; }
        .delete-btn { background: #e74c3c; color: white; }
        .add-btn { background: #2ecc71; color: white; margin-bottom: 10px; display: inline-block; }
    </style>
</head>
<body>
    <h2>Payments</h2>
    <a href="add_payment.php" class="button add-btn">+ Add Payment</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Booking</th>
            <th>Guest</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Method</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['payment_id'] ?></td>
                <td><?= $row['booking_id'] ?></td>
                <td><?= $row['first_name']." ".$row['last_name'] ?></td>
                <td><?= number_format($row['amount'], 2) ?></td>
                <td><?= $row['payment_date'] ?></td>
                <td><?= ucfirst($row['payment_method']) ?></td>
                <td>
                    <a href="edit_payment.php?id=<?= $row['payment_id'] ?>" class="button edit-btn">Edit</a>
                    <a href="delete_payment.php?id=<?= $row['payment_id'] ?>" class="button delete-btn" onclick="return confirm('Are you sure you want to delete this payment?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
