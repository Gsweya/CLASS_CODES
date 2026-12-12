<?php
// Slide 28 - PDO: SELECT, UPDATE and DELETE
// Change $id to the id of a student you want to work with.

$conn = new PDO("mysql:host=localhost;dbname=college_db", "root", "");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id = 1;

// SELECT
$stmt = $conn->prepare("SELECT * FROM student WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Slide 27: always check whether the record exists
if (!$student) {
    die("Student with id $id does not exist.");
}

echo "Found: " . $student['full_name'] . " - " . $student['email'] . "<br>";

// UPDATE
$stmt = $conn->prepare(
    "UPDATE student SET email = ? WHERE id = ?"
);
$stmt->execute(["new@gmail.com", $id]);
echo "Email updated.<br>";

// DELETE  (remove the two slashes below to really delete the student)
// $stmt = $conn->prepare("DELETE FROM student WHERE id = ?");
// $stmt->execute([$id]);
// echo "Student deleted.<br>";
?>
