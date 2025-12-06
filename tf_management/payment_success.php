<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['amount'];
    $tea_snacks = $_POST['tea_snacks'];

    // Optional: update tea_snacks and amount
    $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'Paid', tea_snacks = ?, amount = ? WHERE id = ?");
    $stmt->bind_param("sii", $tea_snacks, $amount, $booking_id);

    if ($stmt->execute()) {
        echo "<script>alert('Payment successful! Amount paid: ₹$amount'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Payment failed.'); window.location='dashboard.php';</script>";
    }

    $stmt->close();
}
?>
