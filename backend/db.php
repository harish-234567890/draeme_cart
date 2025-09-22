<?php
$host = "localhost";
$user = "root";   // default user
$pass = "";       // default password is empty
$dbname = "realestate";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
