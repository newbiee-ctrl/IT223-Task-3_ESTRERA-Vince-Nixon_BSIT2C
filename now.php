<?php
include 'db.php';
$result = $conn->query("SELECT NOW() AS current_time_val");
if ($result) {
    $row = $result->fetch_assoc();
    echo "Current Date & Time: " . htmlspecialchars($row['current_time_val']);
} else {
    echo "Query error: " . htmlspecialchars($conn->error);
}
?>