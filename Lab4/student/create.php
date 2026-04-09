<?php
include("../config/db.php");

if(isset($_POST['submit'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $roll = $_POST['roll'];
    $pass = $_POST['pass'];
    $contact = $_POST['contact'];

    if(empty($fname) || empty($lname) || empty($roll) || empty($pass) || empty($contact)){
        echo "All fields are required!";
    } else {
        $sql = "INSERT INTO students (first_name, last_name, roll_no, password, contact)
                VALUES ('$fname','$lname','$roll','$pass','$contact')";

        if(mysqli_query($conn, $sql)){
            echo "Student Registered Successfully!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST" onsubmit="return validateForm()">
    First Name: <input type="text" name="fname" id="fname"><br><br>
    Last Name: <input type="text" name="lname" id="lname"><br><br>
    Roll No: <input type="text" name="roll" id="roll"><br><br>
    Password: <input type="password" name="pass" id="pass"><br><br>
    Confirm Password: <input type="password" id="cpass"><br><br>
    Contact: <input type="text" name="contact" id="contact"><br><br>

    <input type="submit" name="submit" value="Register">
</form>

<script>
function validateForm() {
    let pass = document.getElementById("pass").value;
    let cpass = document.getElementById("cpass").value;

    if (pass !== cpass) {
        alert("Passwords do not match!");
        return false;
    }

    return true;
}
</script>

</body>
</html>