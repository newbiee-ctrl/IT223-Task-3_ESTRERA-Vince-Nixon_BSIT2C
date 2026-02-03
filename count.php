<?php
include 'db.php';
$result = $conn->query("SELECT COUNT(*) AS total FROM students");
if ($result) {
    $row = $result->fetch_assoc();
    $total = isset($row['total']) ? $row['total'] : 0;
    echo "Total Students: " . htmlspecialchars($total);
} else {
    echo "Query error: " . htmlspecialchars($conn->error);
}
?>