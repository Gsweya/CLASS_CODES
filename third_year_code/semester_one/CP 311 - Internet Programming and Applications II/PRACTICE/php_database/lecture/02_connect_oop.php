<?php
// Slide 11 - Method 2: MySQLi Object-Oriented (uses an object and methods)

$conn = new mysqli(
    "localhost", "root", "", "college_db"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Database connected successfully.";

$conn->close();
?>
