<?php
include 'db.php';

if (isset($_POST['sport'], $_POST['date'], $_POST['time_slot'])) {
    $sport = $_POST['sport'];
    $date = $_POST['date'];
    $time_slot = $_POST['time_slot'];

    $stmt = $conn->prepare("SELECT id FROM bookings WHERE sport = ? AND date = ? AND time_slot = ? AND booking_status != 'Rejected'");
    $stmt->bind_param("sss", $sport, $date, $time_slot);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "Not Available";
    } else {
        echo "Available";
    }
}
?>
