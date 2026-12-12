<?php
// SHOW 3: students in an HTML table - MySQLi OOP

$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM student");

echo "<h2>Students (MySQLi OOP)</h2>";

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='6'>";
    echo "<tr><th>ID</th><th>Full name</th><th>Reg no</th><th>Email</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['full_name'] . "</td>";
        echo "<td>" . $row['reg_no'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "</tr>";
    }

    echo "</table>";
    echo "<p>Total: " . $result->num_rows . " students</p>";
} else {
    echo "No students found.";
}

$conn->close();
?>
