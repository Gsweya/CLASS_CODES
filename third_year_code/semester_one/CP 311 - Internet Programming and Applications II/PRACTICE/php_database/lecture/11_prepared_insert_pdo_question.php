<?php
// Slide 26 - PDO: question-mark placeholders (?)
// The values must be in the SAME ORDER as the ? marks.

$conn = new PDO("mysql:host=localhost;dbname=college_db", "root", "");

$sql = "INSERT INTO student
        (full_name, reg_no, email)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->execute([
    "Peter John",
    "T24-006",
    "peter@gmail.com"
]);

echo "Student registered successfully.";
?>
