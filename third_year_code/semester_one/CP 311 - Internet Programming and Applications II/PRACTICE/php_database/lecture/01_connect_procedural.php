<?php
// Slide 8 - Method 1: MySQLi Procedural (uses functions)

$conn = mysqli_connect(
    "localhost", "root", "", "college_db"
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Database connected successfully.";

mysqli_close($conn);
?>
