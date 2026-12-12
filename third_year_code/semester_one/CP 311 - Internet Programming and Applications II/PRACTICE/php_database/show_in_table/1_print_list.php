<?php
// SHOW 1: retrieve students and print them (no table yet)

$conn = mysqli_connect("localhost", "root", "", "college_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);

// ---------- A. One line per student ----------
echo "<h2>A. Print each student on a line</h2>";

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . ". ";
    echo $row['full_name'] . " - ";
    echo $row['reg_no'] . "<br>";
}

// ---------- B. The same students as a numbered list ----------
echo "<h2>B. Print them as a list</h2>";

$result = mysqli_query($conn, $sql);   // run the query again to start from the first row

echo "<ol>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<li>" . $row['full_name'] . " (" . $row['email'] . ")</li>";
}

echo "</ol>";

mysqli_close($conn);
?>
