<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "school_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database Connection Failed");
}

?>