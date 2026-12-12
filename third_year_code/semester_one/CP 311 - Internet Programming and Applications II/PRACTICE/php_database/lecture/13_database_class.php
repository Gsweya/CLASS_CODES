<?php
// Slide 32 - Using the Database class (the class is in ../Database.php)

require_once "../Database.php";

$database = new Database();
$conn = $database->connect();

$sql = "SELECT * FROM student";
$stmt = $conn->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($students as $student) {
    echo $student['full_name'] . "<br>";
}
?>
