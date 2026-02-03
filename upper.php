<?php
include 'db.php';

$result = $conn->query("SELECT UPPER(CONCAT(fname, ' ', lname)) AS upper_name FROM students");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo htmlspecialchars($row['upper_name']) . "<br>";
    }
} else {
    echo "Query error: " . htmlspecialchars($conn->error);
}
?>