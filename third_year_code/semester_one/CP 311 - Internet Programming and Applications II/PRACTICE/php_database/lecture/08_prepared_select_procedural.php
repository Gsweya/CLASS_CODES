<?php
// Slide 20-21 - Prepared SELECT: MySQLi Procedural
//
// mysqli_prepare()         - prepares the SQL statement
// mysqli_stmt_bind_param() - binds values  (s = string, i = integer, d = double, b = blob)
// mysqli_stmt_execute()    - executes the statement

$conn = mysqli_connect("localhost", "root", "", "college_db");

$regNo = "T24-001";

$sql = "SELECT * FROM student WHERE reg_no = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $regNo);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['full_name'];
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
