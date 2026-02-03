<?php
include 'db.php';
$result = $conn->query("SELECT CONCAT(fname, ' ', lname, ' - ', course) AS info FROM students");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo htmlspecialchars($row['info']) . "<br>";
    }
} else {
    echo "No records found.";
}
?>