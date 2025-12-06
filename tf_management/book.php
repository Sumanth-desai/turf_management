<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sport = isset($_GET['sport']) ? $_GET['sport'] : '';

$message = ''; // Store availability or error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sport = $_POST['sport'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $num_players = (int)$_POST['num_players'];
    $tea_snacks = isset($_POST['tea_snacks']) ? 'Yes' : 'No';

    if ($num_players > 15) {
        $message = "<span style='color:red;'>Maximum 15 players allowed.</span>";
    } else {
        $check = $conn->prepare("SELECT id FROM bookings WHERE sport = ? AND location = ? AND date = ? AND time_slot = ? AND booking_status = 'Accepted'");
        $check->bind_param("ssss", $sport, $location, $date, $time);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<span style='color:red;'>❌ Slot is <strong>Not Available</strong> at this location and time.</span>";
        } else {
            $message = "<span style='color:green;'>✅ Slot is <strong>Available</strong>. Booking in progress...</span>";

            $insert = $conn->prepare("INSERT INTO bookings (user_id, sport, location, date, time_slot, num_players, tea_snacks, payment_status, booking_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', 'Pending')");
            $insert->bind_param("issssis", $user_id, $sport, $location, $date, $time, $num_players, $tea_snacks);

            if ($insert->execute()) {
                // Redirect after short delay to payment
                echo "<script>
                    setTimeout(function() {
                        window.location = 'payment.php';
                    }, 2000);
                </script>";
            } else {
                $message = "<span style='color:red;'>Error booking slot. Please try again.</span>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Slot</title>
    <link rel="stylesheet" href="css/book.css">
</head>
<body>
    <div class="container">
        <h2>Book Your Slot for <?php echo htmlspecialchars($sport); ?></h2>

        <form method="post">
            <input type="hidden" name="sport" value="<?php echo htmlspecialchars($sport); ?>">

            <label>Select Location:</label>
            <select name="location" required>
                <option value="">-- Select Location --</option>
                <option value="ATR Colony">ATR Colony</option>
                <option value="BTM Layout">BTM Layout</option>
                <option value="HSR Layout">HSR Layout</option>
                <option value="RR Nagar">RR Nagar</option>
            </select><br><br>

            <label>Select Date:</label>
            <input type="date" name="date" required><br><br>

            <label>Select Time Slot:</label>
            <select name="time" required>
                <option value="">-- Select Time Slot --</option>
                <option value="6 AM - 7 AM">6 AM - 7 AM</option>
                <option value="7 AM - 8 AM">7 AM - 8 AM</option>
                <option value="5 PM - 6 PM">5 PM - 6 PM</option>
                <option value="6 PM - 7 PM">6 PM - 7 PM</option>
                <option value="7 PM - 8 PM">7 PM - 8 PM</option>
            </select><br><br>

            <label>Number of Players (max 15):</label>
            <input type="number" name="num_players" min="1" max="15" required><br><br>

            <label><input type="checkbox" name="tea_snacks"> Add Tea & Snacks (Extra Charges Apply)</label><br><br>

            <input type="submit" value="Check Availability & Book">
        </form>

        <br>
        <div style="font-weight:bold;"><?php echo $message; ?></div>

        <br><br>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </div>
</body>
</html>
