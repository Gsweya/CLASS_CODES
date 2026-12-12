<?php
// Slide 13 - Retrieve records: MySQLi OOP

$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed");
}

$result = $conn->query("SELECT * FROM student");

while ($row = $result->fetch_assoc()) {
    echo $row['full_name'] . " - ";
    echo $row['reg_no'] . "<br>";
}

$conn->close();
?>
