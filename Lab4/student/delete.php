<?php
include("../config/db.php");

if(isset($_GET['roll'])){
    $roll = $_GET['roll'];

    echo "Deleting roll: " . $roll; // DEBUG LINE

    $sql = "DELETE FROM students WHERE roll_no = '$roll'";

    if(mysqli_query($conn, $sql)){
        echo "<br>Deleted successfully";
        header("Location: view.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "No roll received";
}
?>