<?php
$mysqli = new mysqli("localhost", "root", "", "hotel_booking");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Payment ID not provided.");
}

// Fetch current payment details
$sql = "SELECT * FROM payments WHERE payment_id = $id";
$result = $mysqli->query($sql);
if (!$result || $result->num_rows == 0) {
    die("Payment not found.");
}
$payment = $result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $method = $_POST['method'];

    $update_sql = "UPDATE payments 
                   SET amount='$amount', payment_date='$payment_date', method='$method' 
                   WHERE payment_id=$id";

    if ($mysqli->query($update_sql)) {
        header("Location: payments.php");
        exit;
    } else {
        echo "Error: " . $mysqli->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Payment</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 20px; }
        h2 { color: #333; }
        form { background: #fff; padding: 20px; border-radius: 10px; width: 400px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px; width: 100%; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #2980b9; }
    </style>
</head>
<body>
    <h2>Edit Payment</h2>
    <form method="POST">
        <label>Amount</label>
        <input type="number" name="amount" value="<?= $payment['amount'] ?>" required>

        <label>Payment Date</label>
        <input type="date" name="payment_date" value="<?= $payment['payment_date'] ?>" required>

        <label>Method</label>
        <select name="method" required>
            <option value="cash" <?= ($payment['method'] == 'cash') ? 'selected' : '' ?>>Cash</option>
            <option value="card" <?= ($payment['method'] == 'card') ? 'selected' : '' ?>>Card</option>
            <option value="online" <?= ($payment['method'] == 'online') ? 'selected' : '' ?>>Online</option>
        </select>

        <button type="submit">Update Payment</button>
    </form>
</body>
</html>
