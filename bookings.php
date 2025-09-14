<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "hotel_booking";

// Database connection
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch bookings with total_amount dynamically calculated
$sql = "SELECT b.booking_id, g.first_name, g.last_name, r.room_number,
               b.check_in, b.check_out,
               (DATEDIFF(b.check_out, b.check_in) * rt.price_per_night) AS total_amount
        FROM bookings b
        JOIN guests g ON b.guest_id = g.guest_id
        JOIN booking_rooms br ON b.booking_id = br.booking_id
        JOIN rooms r ON br.room_id = r.room_id
        JOIN room_types rt ON r.type_id = rt.type_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f7fa;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .btn {
            padding: 5px 10px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <h2>Bookings List</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Guest Name</th>
            <th>Room</th>
            <th>Check-In</th>
            <th>Check-Out</th>
            <th>Total Amount</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['booking_id']}</td>
                        <td>{$row['first_name']} {$row['last_name']}</td>
                        <td>{$row['room_number']}</td>
                        <td>{$row['check_in']}</td>
                        <td>{$row['check_out']}</td>
                        <td>₹ " . number_format($row['total_amount'], 2) . "</td>
                        <td>
                            <a class='btn' href='edit_booking.php?id={$row['booking_id']}'>Edit</a>
                            <a class='btn' style='background:red;' href='delete_booking.php?id={$row['booking_id']}'>Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No bookings found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
<?php $conn->close(); ?>
