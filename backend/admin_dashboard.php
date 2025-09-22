<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 80%; margin: auto; padding: 20px; }
        a { display: block; margin: 10px 0; color: blue; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo $_SESSION['user']; ?></h1>
        <a href="property_add.php">Add Property</a>
        <a href="property_list.php">View Properties</a>
        <a href="vendor_add.php">Add Vendor</a>
        <a href="vendor_list.php">View Vendors</a>
        <a href="interior_add.php">Add Interior Design</a>
        <a href="../logout.php">Logout</a>
    </div>
</body>
</html>
