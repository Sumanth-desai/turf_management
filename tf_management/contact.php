<?php
session_start();
include 'db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO contact(name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        $success = "Message sent successfully!";
    } else {
        $error = "Failed to send message. Try again.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Turf Management</title>
    <link rel="stylesheet" href="css/contact.css">
    <script>
        function validateForm() {
            const name = document.forms["contactForm"]["name"].value.trim();
            const email = document.forms["contactForm"]["email"].value.trim();
            const message = document.forms["contactForm"]["message"].value.trim();

            if (name === "" || email === "" || message === "") {
                alert("All fields are required!");
                return false;
            }

            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if (!emailPattern.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }

            return true;
        }

        window.onload = function () {
            <?php if (!empty($success)) { ?>
                alert("<?= $success ?>");
            <?php } elseif (!empty($error)) { ?>
                alert("<?= $error ?>");
            <?php } ?>
        }
    </script>
</head>
<body>
<div class="form-container">
    <h2>Contact Us</h2>
    <form name="contactForm" method="post" onsubmit="return validateForm();">
        <input type="text" name="name" placeholder="Your Name" required><br>
        <input type="email" name="email" placeholder="Your Email" required><br>
        <textarea name="message" placeholder="Your Message" required></textarea><br>
        <input type="submit" value="Send">
    </form>

    <!-- Back to Dashboard Button -->
    <button onclick="window.location.href='dashboard.php'" type="button" style="margin-top: 15px; padding: 10px 20px; background-color: #636e72; color: white; border: none; border-radius: 8px; cursor: pointer;">
        ⬅️ Back to Dashboard
    </button>
</div>
</body>
</html>
