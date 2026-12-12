<?php
// Slide 25 - PDO: prepared INSERT with named placeholders (:name)
// PDO does not need a type string like "sss".

$conn = new PDO("mysql:host=localhost;dbname=college_db", "root", "");

$sql = "INSERT INTO student
        (full_name, reg_no, email)
        VALUES (:name, :regNo, :email)";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ':name' => 'Peter John',
    ':regNo' => 'T24-005',
    ':email' => 'peter@gmail.com'
]);

echo "Student registered successfully.";
?>
