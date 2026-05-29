<?php

include 'db.php';

$result = mysqli_query($conn,
"SELECT * FROM students ORDER BY id DESC");

?>

<table class="table table-bordered">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Gender</th>
        <th>Standard</th>
        <th>DOB</th>
        <th>Age</th>
        <th>Father Name</th>
        <th>Mobile</th>
        <th>Email</th>
    </tr>

<?php
$i = 1;
while($row = mysqli_fetch_assoc($result)){

?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['gender']; ?></td>
    <td><?php echo $row['standard']; ?></td>
    <td><?php echo $row['dob']; ?></td>
    <td><?php echo $row['age']; ?></td>
    <td><?php echo $row['father_name']; ?></td>
    <td><?php echo $row['father_mobile']; ?></td>
    <td><?php echo $row['email']; ?></td>
</tr>

<?php } ?>

</table>