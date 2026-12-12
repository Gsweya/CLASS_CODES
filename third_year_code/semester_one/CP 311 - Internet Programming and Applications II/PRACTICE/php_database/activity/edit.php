<?php
// UPDATE: change a student's details with a prepared UPDATE
// Opened from index.php like this: edit.php?id=3

require_once "../Database.php";

$database = new Database();
$conn = $database->connect();

$id = $_GET['id'];
$message = "";

// save the changes when the form is submitted
if (isset($_POST['submit'])) {
    $name = trim($_POST['full_name']);
    $regNo = trim($_POST['reg_no']);
    $email = trim($_POST['email']);

    if ($name == "" || $regNo == "") {
        $message = "Full name and reg no are required.";
    } else {
        $stmt = $conn->prepare("UPDATE student SET full_name = ?, reg_no = ?, email = ? WHERE id = ?");
        $stmt->execute([$name, $regNo, $email, $id]);
        $message = "Student updated successfully.";
    }
}

// get the student to fill the form
$stmt = $conn->prepare("SELECT * FROM student WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// slide 27: check that the record exists
if (!$student) {
    die("Student not found. <a href='index.php'>Back</a>");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit student</title>
</head>
<body>
    <h2>Edit student</h2>

    <p><?php echo $message; ?></p>

    <form method="post">
        Full name: <input type="text" name="full_name" value="<?php echo $student['full_name']; ?>"><br><br>
        Reg no: <input type="text" name="reg_no" value="<?php echo $student['reg_no']; ?>"><br><br>
        Email: <input type="text" name="email" value="<?php echo $student['email']; ?>"><br><br>
        <input type="submit" name="submit" value="Update">
    </form>

    <br><a href="index.php">Back</a>
</body>
</html>
