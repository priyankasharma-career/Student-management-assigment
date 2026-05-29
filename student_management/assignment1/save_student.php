<?php

include 'db.php';

// GET FORM DATA

$name = $_POST['name'];
$gender = $_POST['gender'];
$standard = $_POST['standard'];
$dob = $_POST['dob'];
$age = $_POST['age'];
$father_name = $_POST['father_name'];
$father_mobile = $_POST['father_mobile'];
$email = $_POST['email'];

// INSERT QUERY

$sql = "INSERT INTO students(name, gender, standard, dob, age, father_name, father_mobile, email) 
        VALUES('$name', '$gender', '$standard', '$dob', '$age', '$father_name', '$father_mobile','$email')";

// EXECUTE QUERY

if(mysqli_query($conn, $sql)){
    echo "Student Added Successfully";
}else{
    echo "Error";
}

?>