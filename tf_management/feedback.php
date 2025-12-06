<?php
include 'db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);

    $stmt = $conn->prepare("INSERT INTO feedback (user_id, rating, comment) VALUES (NULL, ?, ?)");
    $stmt->bind_param("is", $rating, $comment);

    if ($stmt->execute()) {
        $success = "Thank you for your feedback!";
    } else {
        $error = "Failed to submit feedback. Try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Turf Management</title>
    <link rel="stylesheet" href="css/feedback.css">
    <script>
        function validateFeedback() {
            const rating = document.feedbackForm.rating.value;
            const comment = document.feedbackForm.comment.value.trim();

            if (!rating || rating < 1 || rating > 5) {
                alert("Please give a rating between 1 and 5.");
                return false;
            }

            if (comment === "") {
                alert("Please write a comment.");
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
    <h2>Submit Feedback</h2>
    <form name="feedbackForm" method="post" onsubmit="return validateFeedback();">
        <label for="rating">Rating (1-5):</label>
        <input type="number" name="rating" min="1" max="5" required><br>

        <label for="comment">Your Comment:</label>
        <textarea name="comment" placeholder="Write your feedback here..." required></textarea><br>

        <input type="submit" value="Submit Feedback">
    </form>

    <button onclick="window.location.href='dashboard.php'" type="button" style="margin-top: 15px; padding: 10px 20px; background-color: #636e72; color: white; border: none; border-radius: 8px; cursor: pointer;">
        ⬅️ Back to Dashboard
    </button>
</div>
</body>
</html>
