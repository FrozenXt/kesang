<?php
$mysqli = new mysqli("localhost", "root", "", "hotel_booking");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['service_name'];
    $price = $_POST['price'];

    $sql = "INSERT INTO services (service_name, price) VALUES ('$name', '$price')";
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
    <title>Add Service</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { max-width: 400px; margin: auto; }
        input { width: 100%; padding: 10px; margin: 8px 0; }
        button { background: green; color: white; padding: 10px; border: none; }
    </style>
</head>
<body>
    <h2>Add New Service</h2>
    <form method="POST">
        <input type="text" name="service_name" placeholder="Service Name" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <button type="submit">Add Service</button>
    </form>
</body>
</html>
