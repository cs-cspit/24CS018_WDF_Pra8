<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $event_name = $conn->real_escape_string($_POST['event_name']);
    $event_date = $conn->real_escape_string($_POST['event_date']);
    $description = $conn->real_escape_string($_POST['description']);

    $sql = "INSERT INTO events (event_name, event_date, description) VALUES ('$event_name', '$event_date', '$description')";

    if ($conn->query($sql) === TRUE) {
        echo "New event inserted successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
