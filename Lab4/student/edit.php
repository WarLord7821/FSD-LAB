<?php
include("../config/db.php");

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $contact = $_POST['contact'];

    $sql = "UPDATE students 
            SET first_name='$fname', last_name='$lname', contact='$contact' 
            WHERE id=$id";

    if(mysqli_query($conn, $sql)){
        header("Location: view.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="POST">
    First Name: <input type="text" name="fname" value="<?php echo $row['first_name']; ?>"><br><br>
    Last Name: <input type="text" name="lname" value="<?php echo $row['last_name']; ?>"><br><br>
    Contact: <input type="text" name="contact" value="<?php echo $row['contact']; ?>"><br><br>

    <input type="submit" name="update" value="Update">
</form>

</body>
</html>