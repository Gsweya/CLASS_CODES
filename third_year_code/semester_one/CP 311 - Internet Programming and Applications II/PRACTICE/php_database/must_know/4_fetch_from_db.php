<?php
// MUST KNOW 4: extract (fetch) data from the SQL database

$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---------- A. All students in a table ----------
echo "<h2>All students</h2>";

$result = $conn->query("SELECT * FROM student");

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
} else {
    echo "No students found.";
}

// ---------- B. One student by id (prepared statement) ----------
echo "<h2>Student with id 1</h2>";

$id = 1;

$stmt = $conn->prepare("SELECT * FROM student WHERE id = ?");
$stmt->bind_param("i", $id);      // "i" because id is an integer
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row) {
    echo $row['full_name'] . " - " . $row['reg_no'];
} else {
    echo "Student not found.";
}

$stmt->close();

// ---------- C. Count the students ----------
echo "<h2>Number of students</h2>";

$result = $conn->query("SELECT COUNT(*) AS total FROM student");
$row = $result->fetch_assoc();

echo "Total students: " . $row['total'];

$conn->close();
?>
