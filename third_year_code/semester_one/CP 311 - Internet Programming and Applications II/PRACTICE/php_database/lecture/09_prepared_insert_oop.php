<?php
// Slide 22-23 - Prepared INSERT: MySQLi OOP
// "sss" = three strings, one letter for each ?

$conn = new mysqli("localhost", "root", "", "college_db");

$name = "Peter John";
$regNo = "T24-004";
$email = "peter@gmail.com";

$sql = "INSERT INTO student
        (full_name, reg_no, email)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $regNo, $email);
$stmt->execute();

echo "Student registered successfully.";

$stmt->close();
$conn->close();
?>
