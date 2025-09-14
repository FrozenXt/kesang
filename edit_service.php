<?php
$mysqli = new mysqli("localhost", "root", "", "hotel_booking");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$id = $_GET['id'] ?? null;
if (!$id) die("Service ID not provided.");

// Fetch current service data
$result = $mysqli->query("SELECT * FROM services WHERE service_id = $id");
$service = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['service_name'];
    $price = $_POST['price'];

    $sql = "UPDATE services SET service_name='$name', price='$price' WHERE service_id=$id";
    if ($mysqli->query($sql)) {
        header("Location: services.php");
        exit;
    } else {
        echo "Error: " . $mysqli->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Service</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { max-width: 400px; margin: auto; }
        input { width: 100%; padding: 10px; margin: 8px 0; }
        button { background: orange; color: white; padding: 10px; border: none; }
    </style>
</head>
<body>
    <h2>Edit Service</h2>
    <form method="POST">
        <input type="text" name="service_name" value="<?= $service['service_name'] ?>" required>
        <input type="number" step="0.01" name="price" value="<?= $service['price'] ?>" required>
        <button type="submit">Update Service</button>
    </form>
</body>
</html>
