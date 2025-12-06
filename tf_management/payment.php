<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get the latest unpaid booking
$stmt = $conn->prepare("SELECT id, sport, date, time_slot, tea_snacks FROM bookings WHERE user_id = ? AND payment_status = 'Pending' ORDER BY id DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($booking_id, $sport, $date, $time_slot, $tea_snacks);
$stmt->fetch();
$stmt->close();

if (empty($booking_id)) {
    echo "<script>alert('No pending booking found.'); window.location='dashboard.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="css/payment.css">
    <script>
        function showFields(method) {
            document.getElementById("upi-fields").style.display = "none";
            document.getElementById("card-fields").style.display = "none";

            if (method === "UPI") {
                document.getElementById("upi-fields").style.display = "block";
            } else if (method === "Card") {
                document.getElementById("card-fields").style.display = "block";
            }
        }

        function updateAmount() {
            const baseAmount = 300;
            const teaSnacks = document.getElementById("tea_snacks").value;
            const total = teaSnacks === "Yes" ? baseAmount + 50 : baseAmount;
            document.getElementById("amount").innerText = "₹" + total;
            document.getElementById("hidden_amount").value = total;
        }

        function validatePayment() {
            const method = document.querySelector('input[name="payment_method"]:checked');
            if (!method) {
                alert("Please select a payment method.");
                return false;
            }

            if (method.value === "UPI") {
                const upi = document.getElementById("upi_id").value.trim();
                if (upi === "") {
                    alert("Please enter UPI ID.");
                    return false;
                }
            } else if (method.value === "Card") {
                const number = document.getElementById("card_number").value.trim();
                const cvv = document.getElementById("cvv").value.trim();
                const expiry = document.getElementById("expiry").value.trim();
                if (number === "" || cvv === "" || expiry === "") {
                    alert("Please fill all card details.");
                    return false;
                }
            }

            return true;
        }
    </script>
</head>
<body onload="updateAmount();">
    <div class="container">
        <h2>Payment Page</h2>
        <p><strong>Sport:</strong> <?= htmlspecialchars($sport) ?></p>
        <p><strong>Date:</strong> <?= htmlspecialchars($date) ?></p>
        <p><strong>Time Slot:</strong> <?= htmlspecialchars($time_slot) ?></p>

        <form action="payment_success.php" method="post" onsubmit="return validatePayment();">
            <input type="hidden" name="booking_id" value="<?= $booking_id ?>">
            <input type="hidden" name="amount" id="hidden_amount" value="300">

            <label for="tea_snacks"><strong>Tea & Snacks:</strong></label>
            <select name="tea_snacks" id="tea_snacks" onchange="updateAmount();">
                <option value="Yes" <?= $tea_snacks == 'Yes' ? 'selected' : '' ?>>Yes (+₹50)</option>
                <option value="No" <?= $tea_snacks == 'No' ? 'selected' : '' ?>>No</option>
            </select>

            <p><strong>Total Amount to Pay:</strong> <span id="amount">₹300</span></p>

            <h3>Select Payment Method:</h3>
            <label><input type="radio" name="payment_method" value="UPI" onclick="showFields('UPI')" required> UPI</label><br>
            <label><input type="radio" name="payment_method" value="Card" onclick="showFields('Card')"> Debit/Credit Card</label>

            <div id="upi-fields" style="display:none;">
                <input type="text" name="upi_id" id="upi_id" placeholder="Enter UPI ID">
            </div>

            <div id="card-fields" style="display:none;">
                <input type="text" name="card_number" id="card_number" placeholder="Card Number">
                <input type="text" name="cvv" id="cvv" placeholder="CVV">
                <input type="month" name="expiry" id="expiry" placeholder="Expiry Date">
            </div>

            <button type="submit" class="pay-btn">Pay Now</button>
        </form>

        <a href="dashboard.php" class="back-link">Cancel / Back</a>
    </div>
</body>
</html>