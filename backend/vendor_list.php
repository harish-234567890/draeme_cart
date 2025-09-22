<?php
include("db.php");

$sql = "SELECT * FROM vendors";
$result = $conn->query($sql);

echo "<h2>Vendor List</h2>";
while ($row = $result->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc; margin:10px; padding:10px;'>";
    echo "<h3>" . $row['name'] . "</h3>";
    echo "<p><b>Service:</b> " . $row['service'] . "</p>";
    echo "<p><b>Phone:</b> " . $row['phone'] . "</p>";
    echo "</div>";
}
?>
