<?php
$mysqli = new mysqli("localhost", "root", "", "hotel_booking");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Payment ID not provided.");
}

$sql = "DELETE FROM payments WHERE payment_id = $id";

if ($mysqli->query($sql)) {
    header("Location: payments.php");
    exit;
} else {
    echo "Error deleting payment: " . $mysqli->error;
}
?>
