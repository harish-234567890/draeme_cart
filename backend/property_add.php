<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = $_POST['title'];
    $location    = $_POST['location'];
    $price       = $_POST['price'];
    $description = $_POST['description'];

    $sql = "INSERT INTO properties (title, location, price, description) 
            VALUES ('$title','$location','$price','$description')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Property Added Successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
