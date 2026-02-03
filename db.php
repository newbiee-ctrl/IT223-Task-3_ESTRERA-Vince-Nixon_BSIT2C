<?php
$conn = new mysqli("localhost", "root", "", "sqltbl");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>