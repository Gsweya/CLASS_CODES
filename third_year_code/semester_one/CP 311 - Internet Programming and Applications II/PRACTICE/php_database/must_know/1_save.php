<?php
// MUST KNOW 1: receive the data from 1_form.html and save it in the database

$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $name = $_POST['full_name'];
    $regNo = $_POST['reg_no'];
    $email = $_POST['email'];

    $sql = "INSERT INTO student (full_name, reg_no, email) VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $regNo, $email);

    if ($stmt->execute()) {
        echo "Student saved successfully.";
    } else {
        echo "Error: student not saved.";
    }

    $stmt->close();
}

$conn->close();
?>
<br><a href="1_form.html">Back to the form</a>
