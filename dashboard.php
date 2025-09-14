<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: index.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Hotel Booking System</title>
    <style>
        /* Reset */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        /* Navbar */
        nav {
            background: #2c3e50;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        }

        nav .logo {
            color: #ecf0f1;
            font-size: 22px;
            font-weight: bold;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        nav ul li a {
            color: #ecf0f1;
            text-decoration: none;
            font-size: 16px;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        nav ul li a:hover {
            background: #34495e;
        }

        nav ul li a.logout {
            background: #e74c3c;
            font-weight: bold;
        }
        nav ul li a.logout:hover {
            background: #c0392b;
        }

        /* Main content */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            text-align: center;
        }

        h1 {
            margin-bottom: 30px;
            font-size: 28px;
            color: #2c3e50;
        }

        /* Dashboard cards */
        .grid {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            background: #fff;
            width: 220px;
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #007BFF;
        }

        .card p {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav>
        <div class="logo">🏨 Hotel Booking System</div>
        <ul>
            <li><a href="guests.php">Guests</a></li>
            <li><a href="rooms.php">Rooms</a></li>
            <li><a href="bookings.php">Bookings</a></li>
            <li><a href="payments.php">Payments</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="reports.php">Reports</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </nav>

    <!-- Dashboard Content -->
    <div class="container">
        <h1>Welcome, <?= $_SESSION['user']; ?> 👋</h1>
        <div class="grid">
            <div class="card">
                <h3>Manage Guests</h3>
                <p>View, add, and manage guest information.</p>
            </div>
            <div class="card">
                <h3>Manage Rooms</h3>
                <p>Track available and booked rooms.</p>
            </div>
            <div class="card">
                <h3>Manage Bookings</h3>
                <p>Handle reservations and check-ins.</p>
            </div>
            <div class="card">
                <h3>Payments</h3>
                <p>Track and manage all transactions.</p>
            </div>
            <div class="card">
                <h3>Services</h3>
                <p>Manage extra services for guests.</p>
            </div>
            <div class="card">
                <h3>Reports</h3>
                <p>Generate insights and analytics.</p>
            </div>
        </div>
    </div>

</body>
</html>
