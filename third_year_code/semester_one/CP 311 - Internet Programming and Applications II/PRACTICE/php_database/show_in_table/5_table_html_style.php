<?php
// SHOW 5: the same table, written as HTML with small PHP parts inside
// (PHP code first, then a normal HTML page)

$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM student");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student list</title>
</head>
<body>
    <h2>Student list</h2>

    <table border="1" cellpadding="6">
        <tr>
            <th>#</th>
            <th>Full name</th>
            <th>Reg no</th>
            <th>Email</th>
        </tr>

        <?php if ($result->num_rows > 0) { ?>

            <?php $number = 1; ?>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $number; ?></td>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['reg_no']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                </tr>
                <?php $number++; ?>
            <?php } ?>

        <?php } else { ?>
            <tr>
                <td colspan="4">No students found.</td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
<?php $conn->close(); ?>
