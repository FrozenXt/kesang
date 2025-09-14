<?php
$mysqli = new mysqli("localhost", "root", "", "hotel_booking");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT * FROM services");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Services Management</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        h2 { text-align: center; color: #333; }
        table { width: 80%; margin: 20px auto; border-collapse: collapse; background: #fff; box-shadow: 0px 2px 5px rgba(0,0,0,0.2); }
        th, td { padding: 12px; text-align: center; border-bottom: 1px solid #ddd; }
        th { background: #007BFF; color: white; }
        tr:hover { background: #f1f1f1; }
        .btn { text-decoration: none; padding: 8px 12px; border-radius: 4px; font-size: 14px; }
        .add-btn { background: #28a745; color: white; }
        .edit-btn { background: #ffc107; color: black; }
        .delete-btn { background: #dc3545; color: white; }
        .top-bar { text-align: right; width: 80%; margin: auto; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Hotel Services</h2>

    <div class="top-bar">
        <a href="add_service.php" class="btn add-btn">+ Add New Service</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Service Name</th>
            <th>Price (₹)</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['service_id'] ?></td>
                <td><?= htmlspecialchars($row['service_name']) ?></td>
                <td><?= number_format($row['price'], 2) ?></td>
                <td>
                    <a href="edit_service.php?id=<?= $row['service_id'] ?>" class="btn edit-btn">Edit</a>
                    <a href="delete_service.php?id=<?= $row['service_id'] ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this service?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
