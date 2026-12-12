<?php
// Slide 16 - Retrieve records: PDO

$conn = new PDO(
    "mysql:host=localhost;dbname=college_db",
    "root",
    ""
);

$sql = "SELECT * FROM student";
$stmt = $conn->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['full_name'] . " - ";
    echo $row['reg_no'] . "<br>";
}
?>
