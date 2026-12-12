<?php
// MUST KNOW 5: insert and store data from a form into the database (complete version)
// form -> validate -> prepared INSERT (PDO) -> show the students

try {
    $conn = new PDO("mysql:host=localhost;dbname=college_db", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed.");
}

$name = $regNo = $email = "";
$nameErr = $regNoErr = $emailErr = "";
$message = "";

if (isset($_POST['submit'])) {
    $name = trim($_POST['full_name']);
    $regNo = trim($_POST['reg_no']);
    $email = trim($_POST['email']);

    // ---------- validate ----------
    if ($name == "") {
        $nameErr = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $nameErr = "Only letters and spaces allowed";
    }

    if ($regNo == "") {
        $regNoErr = "Reg no is required";
    }

    if ($email == "") {
        $emailErr = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    }

    // ---------- save if there are no errors ----------
    if ($nameErr == "" && $regNoErr == "" && $emailErr == "") {
        $sql = "INSERT INTO student (full_name, reg_no, email)
                VALUES (:name, :regNo, :email)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':regNo' => $regNo,
            ':email' => $email
        ]);

        $message = "Student registered successfully.";

        // empty the form for the next student
        $name = $regNo = $email = "";
    }
}

// ---------- get all students to show below the form ----------
$stmt = $conn->query("SELECT * FROM student");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register student</title>
    <style>
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Register student</h2>

    <p><?php echo $message; ?></p>

    <form method="post">
        Full name: <input type="text" name="full_name" value="<?php echo htmlspecialchars($name); ?>">
        <span class="error"><?php echo $nameErr; ?></span>
        <br><br>

        Reg no: <input type="text" name="reg_no" value="<?php echo htmlspecialchars($regNo); ?>">
        <span class="error"><?php echo $regNoErr; ?></span>
        <br><br>

        Email: <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?php echo $emailErr; ?></span>
        <br><br>

        <input type="submit" name="submit" value="Register">
    </form>

    <h2>Students</h2>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Full name</th>
            <th>Reg no</th>
            <th>Email</th>
        </tr>
        <?php foreach ($students as $student) { ?>
        <tr>
            <td><?php echo $student['id']; ?></td>
            <td><?php echo $student['full_name']; ?></td>
            <td><?php echo $student['reg_no']; ?></td>
            <td><?php echo $student['email']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
