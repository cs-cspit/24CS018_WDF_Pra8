<?php
include 'db_connect.php';

$sql = "SELECT * FROM events ORDER BY event_date DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>All Events:</h2><ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li><b>" . $row["event_name"] . "</b> on " . $row["event_date"] . "<br>" . $row["description"] . "</li><hr>";
    }
    echo "</ul>";
} else {
    echo "No events found.";
}
$conn->close();
?>
