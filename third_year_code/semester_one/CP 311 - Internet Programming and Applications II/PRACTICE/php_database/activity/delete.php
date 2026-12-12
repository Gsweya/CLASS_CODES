<?php
// DELETE: remove a student with a prepared DELETE
// Opened from index.php like this: delete.php?id=3

require_once "../Database.php";

$database = new Database();
$conn = $database->connect();

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM student WHERE id = ?");
$stmt->execute([$id]);

echo "Student deleted successfully.<br>";
echo "<a href='index.php'>Back</a>";
?>
