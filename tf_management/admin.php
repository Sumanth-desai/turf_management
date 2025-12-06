<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo "<script>alert('Access denied! Admins only.'); window.location='login.php';</script>";
    exit();
}

// Handle Accept/Reject actions
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];

    if (in_array($action, ['Accepted', 'Rejected'])) {
        $stmt = $conn->prepare("UPDATE bookings SET booking_status = ? WHERE id = ?");
        $stmt->bind_param("si", $action, $booking_id);
        $stmt->execute();
    }
}

// Get filter values
$selected_sport = $_GET['sport'] ?? '';
$order_by = $_GET['order_by'] ?? 'DESC';

// Get distinct sports
$sport_result = $conn->query("SELECT DISTINCT sport FROM bookings");
$sports = [];
while ($row = $sport_result->fetch_assoc()) {
    $sports[] = $row['sport'];
}

// Query bookings
$query = "SELECT b.id, u.name, b.sport, b.date, b.time_slot, b.location, b.payment_status, 
          b.booking_status, b.tea_snacks, b.num_players
          FROM bookings b
          JOIN users u ON b.user_id = u.id";

if (!empty($selected_sport)) {
    $query .= " WHERE b.sport = '" . $conn->real_escape_string($selected_sport) . "'";
}
$query .= " ORDER BY b.date $order_by";

$result = $conn->query($query);

// Data for charts
$sport_data = [];
$status_data = [];

$sport_q = $conn->query("SELECT sport, COUNT(*) as total FROM bookings GROUP BY sport");
while ($row = $sport_q->fetch_assoc()) {
    $sport_data[] = $row;
}

$status_q = $conn->query("SELECT booking_status, COUNT(*) as total FROM bookings GROUP BY booking_status");
while ($row = $status_q->fetch_assoc()) {
    $status_data[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Manage Bookings</title>
    <link rel="stylesheet" href="css/admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .charts { display: none; margin: 30px auto; width: 80%; }
        canvas { margin-top: 20px; background: white; border-radius: 10px; padding: 10px; }
        .chart-btn {
            background-color:rgb(0, 119, 205);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Admin Panel – Manage Bookings</h2>
        <a href="logout.php" style="background-color: #e74c3c; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">Logout</a>
    </div>

    <button class="chart-btn" onclick="toggleCharts()">📊 Show/Hide Visual Charts</button>

    <!-- Chart Area -->
    <div class="charts" id="charts">
        <canvas id="sportChart" height="100"></canvas>
        <canvas id="statusChart" height="100"></canvas>
    </div>

    <!-- Filter Form -->
    <form method="GET" style="margin: 20px 0; display: flex; gap: 20px;">
        <label>
            Filter by Sport:
            <select name="sport">
                <option value="">All</option>
                <?php foreach ($sports as $sport): ?>
                    <option value="<?= htmlspecialchars($sport) ?>" <?= $selected_sport === $sport ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sport) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Sort by Date:
            <select name="order_by">
                <option value="DESC" <?= $order_by === 'DESC' ? 'selected' : '' ?>>Newest First</option>
                <option value="ASC" <?= $order_by === 'ASC' ? 'selected' : '' ?>>Oldest First</option>
            </select>
        </label>

        <button type="submit">Apply</button>
    </form>

    <!-- Bookings Table -->
    <table>
        <thead>
        <tr>
            <th>User</th>
            <th>Sport</th>
            <th>Date</th>
            <th>Time</th>
            <th>Location</th>
            <th>Players</th>
            <th>Tea/Snacks</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars((string)($row['name'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($row['sport'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($row['date'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($row['time_slot'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($row['location'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($row['num_players'] ?? '0')) ?></td>
                <td><?= htmlspecialchars((string)($row['tea_snacks'] ?? 'No')) ?></td>
                <td><?= htmlspecialchars((string)($row['payment_status'] ?? '')) ?></td>
                <td><?= htmlspecialchars((string)($row['booking_status'] ?? '')) ?></td>
                <td>
                    <?php if ($row['booking_status'] == 'Pending'): ?>
                        <form method="post" class="admin-action">
                            <input type="hidden" name="booking_id" value="<?= (int)$row['id'] ?>">
                            <button name="action" value="Accepted" class="accept">Accept</button>
                            <button name="action" value="Rejected" class="reject">Reject</button>
                        </form>
                    <?php else: ?>
                        <strong><?= htmlspecialchars((string)$row['booking_status']) ?></strong>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
function toggleCharts() {
    const chartDiv = document.getElementById("charts");
    chartDiv.style.display = chartDiv.style.display === "none" ? "block" : "none";
}

// Chart Data from PHP
const sportLabels = <?= json_encode(array_column($sport_data, 'sport')) ?>;
const sportCounts = <?= json_encode(array_column($sport_data, 'total')) ?>;

const statusLabels = <?= json_encode(array_column($status_data, 'booking_status')) ?>;
const statusCounts = <?= json_encode(array_column($status_data, 'total')) ?>;

// Sport Chart
new Chart(document.getElementById('sportChart'), {
    type: 'bar',
    data: {
        labels: sportLabels,
        datasets: [{
            label: 'Bookings per Sport',
            data: sportCounts,
            backgroundColor: ['#3498db', '#1abc9c', '#9b59b6', '#e67e22']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                stepSize: 1
            }
        }
    }
});

// Status Pie Chart
new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: statusLabels,
        datasets: [{
            label: 'Booking Status',
            data: statusCounts,
            backgroundColor: ['#2ecc71', '#e74c3c', '#f1c40f']
        }]
    },
    options: {
        responsive: true
    }
});
</script>
</body>
</html>
