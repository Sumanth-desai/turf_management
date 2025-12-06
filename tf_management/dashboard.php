<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($name); ?> 👋</h2>
        <h3>Select a sport to book a slot:</h3>

        <div class="sports-grid">
            <div class="sport-card">
                <img src="images/cricket.jpg" alt="Cricket">
                <h4>Cricket</h4>
                <a href="book.php?sport=Cricket">Book Now</a>
            </div>

            <div class="sport-card">
                <img src="images/football.jpg" alt="Football">
                <h4>Football</h4>
                <a href="book.php?sport=Football">Book Now</a>
            </div>

            <div class="sport-card">
                <img src="images/basketball.jpg" alt="Basketball">
                <h4>Basketball</h4>
                <a href="book.php?sport=Basketball">Book Now</a>
            </div>

            <div class="sport-card">
                <img src="images/badminton.jpg" alt="Badminton">
                <h4>Badminton</h4>
                <a href="book.php?sport=Badminton">Book Now</a>
            </div>
        </div>

        <a href="booking_history.php" class="btn">View Booking History</a>
        <a href="logout.php" class="btn logout">Logout</a>
    </div>
</body>
</html>
