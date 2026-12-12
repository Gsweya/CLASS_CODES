<?php
// SHOW 6: search students by name and show the results in a table

$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = "";   // what the user typed (empty = show everyone)

if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// % means "any text", so %ma% finds every name that contains "ma"
$like = "%" . $search . "%";

$stmt = $conn->prepare("SELECT * FROM student WHERE full_name LIKE ?");
$stmt->bind_param("s", $like);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search students</title>
</head>
<body>
    <h2>Search students</h2>

    <form method="get" action="">
        Name: <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>">
        <input type="submit" value="Search">
    </form>

    <p>Found <?php echo $result->num_rows; ?> student(s)</p>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Full name</th>
            <th>Reg no</th>
            <th>Email</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['reg_no']; ?></td>
                <td><?php echo $row['email']; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
