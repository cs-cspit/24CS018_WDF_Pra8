<?php
$servername = "localhost";
$username = "root"; // XAMPP default
$password = ""; // XAMPP default
$dbname = "event_portal"; // From our SQL file

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
