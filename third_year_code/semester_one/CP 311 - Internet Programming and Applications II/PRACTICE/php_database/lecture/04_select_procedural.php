<?php
// Slide 10 - Retrieve records: MySQLi Procedural

$conn = mysqli_connect("localhost", "root", "", "college_db");

$sql = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['full_name'] . " - ";
    echo $row['reg_no'] . "<br>";
}

mysqli_close($conn);
?>
