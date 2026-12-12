<?php
// SHOW 4: students in an HTML table - PDO

try {
    $conn = new PDO("mysql:host=localhost;dbname=college_db", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->query("SELECT * FROM student");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);   // all rows in one array

    echo "<h2>Students (PDO)</h2>";

    if (count($students) > 0) {
        echo "<table border='1' cellpadding='6'>";
        echo "<tr><th>ID</th><th>Full name</th><th>Reg no</th><th>Email</th></tr>";

        foreach ($students as $row) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['full_name'] . "</td>";
            echo "<td>" . $row['reg_no'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
        echo "<p>Total: " . count($students) . " students</p>";
    } else {
        echo "No students found.";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
