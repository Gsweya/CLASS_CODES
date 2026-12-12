<?php
// READ ONE: find a student by reg no with a prepared SELECT

require_once "../Database.php";

$database = new Database();
$conn = $database->connect();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search student</title>
</head>
<body>
    <h2>Search student</h2>

    <form method="post">
        Reg no: <input type="text" name="reg_no">
        <input type="submit" name="submit" value="Search">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $regNo = $_POST['reg_no'];

        $stmt = $conn->prepare("SELECT * FROM student WHERE reg_no = ?");
        $stmt->execute([$regNo]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($student) {
            echo "Name: " . $student['full_name'] . "<br>";
            echo "Reg no: " . $student['reg_no'] . "<br>";
            echo "Email: " . $student['email'] . "<br>";
        } else {
            echo "No student found.";
        }
    }
    ?>

    <br><a href="index.php">Back</a>
</body>
</html>
