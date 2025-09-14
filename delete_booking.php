<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "hotel_booking";

// DB connection
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$booking_id = $_GET['id'] ?? null;
if ($booking_id) {
    // Delete related records first
    $conn->query("DELETE FROM booking_rooms WHERE booking_id=$booking_id");
    $conn->query("DELETE FROM service_orders WHERE booking_id=$booking_id");
    $conn->query("DELETE FROM payments WHERE booking_id=$booking_id");

    // Delete booking
    $conn->query("DELETE FROM bookings WHERE booking_id=$booking_id");
}

header("Location: bookings.php?deleted=1");
exit();
