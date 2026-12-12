<?php
// MUST KNOW 3: receive data from XML
//
// simplexml_load_file("students.xml")  -> reads the XML file
// $xml->student                        -> all the <student> elements
// $student->full_name                  -> the text inside <full_name>
// $student['id']                       -> the attribute id="..."

$xml = simplexml_load_file("students.xml");

if ($xml === false) {
    die("Error: cannot read students.xml");
}

// ---------- A. Show the XML data in a table ----------
echo "<h2>Students from students.xml</h2>";

echo "<table border='1' cellpadding='6'>";
echo "<tr><th>ID</th><th>Full name</th><th>Reg no</th><th>Email</th><th>Course</th></tr>";

foreach ($xml->student as $student) {
    echo "<tr>";
    echo "<td>" . $student['id'] . "</td>";
    echo "<td>" . $student->full_name . "</td>";
    echo "<td>" . $student->reg_no . "</td>";
    echo "<td>" . $student->email . "</td>";
    echo "<td>" . $student->course . "</td>";
    echo "</tr>";
}

echo "</table>";

// ---------- B. Save the XML data into the database ----------
// Press the button to insert every student from the XML into the student table.
?>

<form method="post">
    <input type="submit" name="save" value="Save these students to the database">
</form>

<?php
if (isset($_POST['save'])) {
    $conn = new mysqli("localhost", "root", "", "college_db");

    $sql = "INSERT INTO student (full_name, reg_no, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    foreach ($xml->student as $student) {
        // (string) turns the XML element into normal text
        $name = (string) $student->full_name;
        $regNo = (string) $student->reg_no;
        $email = (string) $student->email;

        $stmt->bind_param("sss", $name, $regNo, $email);
        $stmt->execute();
    }

    echo "Students saved to the database.";

    $stmt->close();
    $conn->close();
}
?>
