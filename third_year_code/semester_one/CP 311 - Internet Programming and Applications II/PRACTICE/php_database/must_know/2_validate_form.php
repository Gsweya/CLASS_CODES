<?php
// MUST KNOW 2: validate a form with PHP
//
// 1. Make an empty variable for every field and an error variable for each.
// 2. When the form is submitted, check each field. If it is wrong, set its error.
// 3. If there are no errors, the form is valid.
// 4. Print each error next to its field, and keep what the user typed (value="...").

$name = $regNo = $email = $age = $gender = "";
$nameErr = $regNoErr = $emailErr = $ageErr = $genderErr = "";

// cleans the input
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if (isset($_POST['submit'])) {

    // Name: required, letters and spaces only
    if (empty($_POST["full_name"])) {
        $nameErr = "Name is required";
    } else {
        $name = test_input($_POST["full_name"]);
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $nameErr = "Only letters and spaces allowed";
        }
    }

    // Reg no: required
    if (empty($_POST["reg_no"])) {
        $regNoErr = "Reg no is required";
    } else {
        $regNo = test_input($_POST["reg_no"]);
    }

    // Email: required and must be a valid email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    // Age: required and must be a number from 16 to 60
    if (empty($_POST["age"])) {
        $ageErr = "Age is required";
    } else {
        $age = test_input($_POST["age"]);
        if (!is_numeric($age) || $age < 16 || $age > 60) {
            $ageErr = "Age must be a number from 16 to 60";
        }
    }

    // Gender (radio button): one must be chosen
    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required";
    } else {
        $gender = test_input($_POST["gender"]);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form validation</title>
    <style>
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Student form with PHP validation</h2>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Full name: <input type="text" name="full_name" value="<?php echo $name; ?>">
        <span class="error">* <?php echo $nameErr; ?></span>
        <br><br>

        Reg no: <input type="text" name="reg_no" value="<?php echo $regNo; ?>">
        <span class="error">* <?php echo $regNoErr; ?></span>
        <br><br>

        Email: <input type="text" name="email" value="<?php echo $email; ?>">
        <span class="error">* <?php echo $emailErr; ?></span>
        <br><br>

        Age: <input type="text" name="age" value="<?php echo $age; ?>">
        <span class="error">* <?php echo $ageErr; ?></span>
        <br><br>

        Gender:
        <input type="radio" name="gender" value="Female" <?php if ($gender == "Female") echo "checked"; ?>> Female
        <input type="radio" name="gender" value="Male" <?php if ($gender == "Male") echo "checked"; ?>> Male
        <span class="error">* <?php echo $genderErr; ?></span>
        <br><br>

        <input type="submit" name="submit" value="Submit">
    </form>

    <?php
    // show the data only if the form was submitted and there are no errors
    if (isset($_POST['submit']) && $nameErr == "" && $regNoErr == "" && $emailErr == "" && $ageErr == "" && $genderErr == "") {
        echo "<h3>Your input:</h3>";
        echo "Name: " . $name . "<br>";
        echo "Reg no: " . $regNo . "<br>";
        echo "Email: " . $email . "<br>";
        echo "Age: " . $age . "<br>";
        echo "Gender: " . $gender . "<br>";
    }
    ?>
</body>
</html>
