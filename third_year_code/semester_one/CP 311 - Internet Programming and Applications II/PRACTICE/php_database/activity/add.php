<?php
// CREATE: register a new student with a prepared INSERT

require_once "../Database.php";

$database = new Database();
$conn = $database->connect();

$message = "";

if (isset($_POST['submit'])) {
    $name = trim($_POST['full_name']);
    $regNo = trim($_POST['reg_no']);
    $email = trim($_POST['email']);

    // validate the input
    if ($name == "" || $regNo == "") {
        $message = "Full name and reg no are required.";
    } elseif ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email.";
    } else {
        $sql = "INSERT INTO student (full_name, reg_no, email)
                VALUES (:name, :regNo, :email)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':regNo' => $regNo,
            ':email' => $email
        ]);

        $message = "Student registered successfully.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register student</title>
</head>
<body>
    <h2>Register student</h2>

    <p><?php echo $message; ?></p>

    <form method="post">
        Full name: <input type="text" name="full_name"><br><br>
        Reg no: <input type="text" name="reg_no"><br><br>
        Email: <input type="text" name="email"><br><br>
        <input type="submit" name="submit" value="Register">
    </form>

    <br><a href="index.php">Back</a>
</body>
</html>
