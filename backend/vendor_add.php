<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $service = $_POST['service'];
    $phone   = $_POST['phone'];

    $sql = "INSERT INTO vendors (name, service, phone) 
            VALUES ('$name','$service','$phone')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Vendor Added Successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
