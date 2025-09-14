<?php
$mysqli = new mysqli("localhost", "root", "", "hotel_booking");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Fetch total counts
$totalGuests   = $mysqli->query("SELECT COUNT(*) as total FROM guests")->fetch_assoc()['total'];
$totalRooms    = $mysqli->query("SELECT COUNT(*) as total FROM rooms")->fetch_assoc()['total'];
$totalBookings = $mysqli->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];
$totalPayments = $mysqli->query("SELECT IFNULL(SUM(amount),0) as total FROM payments")->fetch_assoc()['total'];
$totalServices = $mysqli->query("SELECT COUNT(*) as total FROM service_orders")->fetch_assoc()['total'];

// Fetch monthly revenue (last 6 months)
$revenueQuery = $mysqli->query("
    SELECT DATE_FORMAT(payment_date, '%Y-%m') as month, SUM(amount) as total
    FROM payments
    GROUP BY DATE_FORMAT(payment_date, '%Y-%m')
    ORDER BY month DESC
    LIMIT 6
");

$revenueData = [];
$revenueLabels = [];
while ($row = $revenueQuery->fetch_assoc()) {
    $revenueLabels[] = $row['month'];
    $revenueData[] = $row['total'];
}
$revenueLabels = array_reverse($revenueLabels);
$revenueData   = array_reverse($revenueData);

// Fetch monthly bookings (last 6 months)
$bookingQuery = $mysqli->query("
    SELECT DATE_FORMAT(check_in, '%Y-%m') as month, COUNT(*) as total
    FROM bookings
    GROUP BY DATE_FORMAT(check_in, '%Y-%m')
    ORDER BY month DESC
    LIMIT 6
");

$bookingData = [];
$bookingLabels = [];
while ($row = $bookingQuery->fetch_assoc()) {
    $bookingLabels[] = $row['month'];
    $bookingData[] = $row['total'];
}
$bookingLabels = array_reverse($bookingLabels);
$bookingData   = array_reverse($bookingData);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hotel Reports</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        h2 { text-align: center; margin-bottom: 30px; color: #333; }
        .grid { display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; }
        .card { background: #fff; padding: 20px; border-radius: 10px; width: 200px; text-align: center;
                box-shadow: 0px 3px 6px rgba(0,0,0,0.2); transition: transform 0.2s ease-in-out; }
        .card:hover { transform: translateY(-5px); }
        .card h3 { margin: 10px 0; color: #007BFF; }
        .value { font-size: 22px; font-weight: bold; margin-top: 10px; color: #333; }
        .charts { max-width: 900px; margin: 50px auto; }
        canvas { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0px 3px 6px rgba(0,0,0,0.2); }
    </style>
</head>
<body>
    <h2>Hotel Reports & Analytics</h2>

    <!-- Summary Cards -->
    <div class="grid">
        <div class="card"><h3>Total Guests</h3><div class="value"><?= $totalGuests ?></div></div>
        <div class="card"><h3>Total Rooms</h3><div class="value"><?= $totalRooms ?></div></div>
        <div class="card"><h3>Total Bookings</h3><div class="value"><?= $totalBookings ?></div></div>
        <div class="card"><h3>Total Payments</h3><div class="value">₹ <?= number_format($totalPayments, 2) ?></div></div>
        <div class="card"><h3>Services Used</h3><div class="value"><?= $totalServices ?></div></div>
    </div>

    <!-- Charts Section -->
    <div class="charts">
        <h2 style="text-align:center; margin-bottom:20px;">Trends</h2>
        <canvas id="revenueChart"></canvas>
        <br><br>
        <canvas id="bookingChart"></canvas>
    </div>

    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($revenueLabels) ?>,
                datasets: [{
                    label: 'Monthly Revenue (₹)',
                    data: <?= json_encode($revenueData) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });

        // Booking Chart
        const bookingCtx = document.getElementById('bookingChart').getContext('2d');
        new Chart(bookingCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($bookingLabels) ?>,
                datasets: [{
                    label: 'Monthly Bookings',
                    data: <?= json_encode($bookingData) ?>,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.3)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { responsive: true, scales: { y: { beginAtZero: true } } }
        });
    </script>
</body>
</html>
