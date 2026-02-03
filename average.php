<?php
include 'db.php';
$result = $conn->query("SELECT AVG(grade) AS avg_grade FROM students");
if ($result) {
    $row = $result->fetch_assoc();
    $avg = isset($row['avg_grade']) ? $row['avg_grade'] : 'N/A';
    echo "Average Grade: " . htmlspecialchars($avg);
} else {
    echo "Query error: " . htmlspecialchars($conn->error);
}
?>