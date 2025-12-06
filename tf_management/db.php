<?php
$host = "localhost";       // Hostname (default for local server)
$user = "root";            // Default MySQL user in WAMP
$pass = "";                // Default password is blank in WAMP
$db   = "turf_management"; // Your database name

// Create MySQLi connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
