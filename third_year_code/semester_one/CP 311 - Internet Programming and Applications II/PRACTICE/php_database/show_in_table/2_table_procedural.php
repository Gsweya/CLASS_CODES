<?php
// SHOW 2: students in an HTML table - MySQLi Procedural

$conn = mysqli_connect("localhost", "root", "", "college_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);

echo "<h2>Students (MySQLi Procedural)</h2>";

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='6'>";

    // heading row: written once, before the loop
    echo "<tr>";
    echo "<th>ID</th><th>Full name</th><th>Reg no</th><th>Email</th>";
    echo "</tr>";

    // one <tr> for every student
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['full_name'] . "</td>";
        echo "<td>" . $row['reg_no'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
    echo "<p>Total: " . mysqli_num_rows($result) . " students</p>";
} else {
    echo "No students found.";
}

mysqli_close($conn);
?>
