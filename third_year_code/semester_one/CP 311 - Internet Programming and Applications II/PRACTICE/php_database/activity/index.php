<?php
// Slide 34 - Practical classroom activity: Student Manager
// READ: show all students. Uses PDO and the Database class everywhere.

require_once "../Database.php";

$database = new Database();
$conn = $database->connect();

$stmt = $conn->query("SELECT * FROM student");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Manager</title>
</head>
<body>
    <h2>Students</h2>
    <a href="add.php">Register new student</a> |
    <a href="search.php">Search</a>
    <br><br>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Full name</th>
            <th>Reg no</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php foreach ($students as $student) { ?>
        <tr>
            <td><?php echo $student['id']; ?></td>
            <td><?php echo $student['full_name']; ?></td>
            <td><?php echo $student['reg_no']; ?></td>
            <td><?php echo $student['email']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $student['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?php echo $student['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
