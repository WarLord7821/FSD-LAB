<?php
include("../config/db.php");

$result = mysqli_query($conn, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
</head>
<body>

<h2>Student Records</h2>
<a href="create.php">Add New Student</a><br><br>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Roll No</th>
        <th>Contact</th>
        <th>Action</th>
    </tr>

    <?php
    while($row = mysqli_fetch_assoc($result)){
      echo "<tr>
<td>".$row['id']."</td>
<td>".$row['first_name']."</td>
<td>".$row['last_name']."</td>
<td>".$row['roll_no']."</td>
<td>".$row['contact']."</td>
<td>
    <a href='edit.php?id=".$row['id']."'>Edit</a> | 
    <a href='delete.php?roll=".$row['roll_no']."' onclick=\"return confirm('Are you sure?')\">Delete</a>
</td>
</tr>";
    }
    ?>

</table>

</body>
</html>