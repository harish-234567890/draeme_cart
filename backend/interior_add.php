<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $style = $_POST['style'];
    $price = $_POST['price'];
    $desc  = $_POST['description'];

    $sql = "INSERT INTO interiors (style, price, description) 
            VALUES ('$style','$price','$desc')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Interior Design Added!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
