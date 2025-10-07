<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $event_name = $conn->real_escape_string($_POST['event_name']);
    $event_date = $conn->real_escape_string($_POST['event_date']);
    $description = $conn->real_escape_string($_POST['description']);

    $sql = "UPDATE events SET event_name='$event_name', event_date='$event_date', description='$description' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Event updated successfully.";
    } else {
        echo "Error updating event: " . $conn->error;
    }
}
$conn->close();
?>
