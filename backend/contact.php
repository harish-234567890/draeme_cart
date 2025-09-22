<?php
// Database connection
$servername = "localhost";
$username = "root";    // XAMPP default
$password = "";        // XAMPP default
$dbname = "dreame_cart"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contacts (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>✅ Your message has been sent successfully!</h2>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>
