<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "hotel_booking";

// DB Connection
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$booking_id = $_GET['id'] ?? null;
if (!$booking_id) {
    die("Booking ID not provided.");
}

// Update booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $room_id = $_POST['room_id'];

    // Update bookings
    $conn->query("UPDATE bookings SET check_in='$check_in', check_out='$check_out' WHERE booking_id=$booking_id");

    // Update booking_rooms
    $conn->query("UPDATE booking_rooms SET room_id='$room_id' WHERE booking_id=$booking_id");

    header("Location: bookings.php?updated=1");
    exit();
}

// Fetch booking data
$sql = "SELECT b.booking_id, g.first_name, g.last_name, r.room_id, r.room_number, b.check_in, b.check_out
        FROM bookings b
        JOIN guests g ON b.guest_id = g.guest_id
        JOIN booking_rooms br ON b.booking_id = br.booking_id
        JOIN rooms r ON br.room_id = r.room_id
        WHERE b.booking_id = $booking_id";

$booking = $conn->query($sql)->fetch_assoc();

// Fetch available rooms
$rooms = $conn->query("SELECT room_id, room_number FROM rooms");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f7fa; margin:20px; }
        form {
            width: 400px; margin: auto; background: #fff; padding: 20px;
            border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        h2 { text-align:center; color:#333; }
        label { display:block; margin:10px 0 5px; }
        input, select { width:100%; padding:8px; margin-bottom:15px; }
        button {
            background:#4CAF50; color:white; padding:10px;
            border:none; border-radius:5px; cursor:pointer;
        }
        button:hover { background:#45a049; }
        a { display:block; text-align:center; margin-top:10px; text-decoration:none; }
    </style>
</head>
<body>
    <h2>Edit Booking</h2>
    <form method="POST">
        <label>Guest</label>
        <input type="text" value="<?= $booking['first_name'].' '.$booking['last_name'] ?>" disabled>

        <label>Room</label>
        <select name="room_id" required>
            <?php while($r = $rooms->fetch_assoc()) { ?>
                <option value="<?= $r['room_id'] ?>" <?= $booking['room_id']==$r['room_id'] ? 'selected' : '' ?>>
                    <?= $r['room_number'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Check-In</label>
        <input type="date" name="check_in" value="<?= $booking['check_in'] ?>" required>

        <label>Check-Out</label>
        <input type="date" name="check_out" value="<?= $booking['check_out'] ?>" required>

        <button type="submit">Update Booking</button>
    </form>
    <a href="bookings.php">← Back to Bookings</a>
</body>
</html>
