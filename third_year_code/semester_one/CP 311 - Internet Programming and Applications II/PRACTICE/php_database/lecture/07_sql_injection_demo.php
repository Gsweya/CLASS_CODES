<?php
// Slide 19 - Why avoid direct SQL concatenation?
// Search for T24-001, then try typing:   ' OR '1'='1
// The UNSAFE query shows EVERY student. The SAFE one shows nobody.

$conn = new mysqli("localhost", "root", "", "college_db");
?>

<form method="post">
    Reg no: <input type="text" name="reg_no">
    <input type="submit" name="submit" value="Search">
</form>

<?php
if (isset($_POST['submit'])) {
    $regNo = $_POST['reg_no'];

    // UNSAFE: user input is inserted into SQL
    $sql = "SELECT * FROM student WHERE reg_no = '$regNo'";
    echo "<h3>UNSAFE</h3>";
    echo "SQL that ran: " . htmlspecialchars($sql) . "<br>";

    $result = $conn->query($sql);
    while ($row = $result->fetch_assoc()) {
        echo $row['full_name'] . " - " . $row['reg_no'] . "<br>";
    }

    // SAFER: use a placeholder
    $sql = "SELECT * FROM student WHERE reg_no = ?";
    echo "<h3>SAFE</h3>";
    echo "SQL that ran: " . $sql . "<br>";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $regNo);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        echo $row['full_name'] . " - " . $row['reg_no'] . "<br>";
    }
    $stmt->close();
}

$conn->close();
?>
