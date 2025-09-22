<?php
include("db.php");

$sql = "SELECT * FROM properties";
$result = $conn->query($sql);

echo "<h2>Property List</h2>";
while ($row = $result->fetch_assoc()) {
    echo "<div style='border:1px solid #ccc; margin:10px; padding:10px;'>";
    echo "<h3>" . $row['title'] . "</h3>";
    echo "<p><b>Location:</b> " . $row['location'] . "</p>";
    echo "<p><b>Price:</b> $" . $row['price'] . "</p>";
    echo "<p>" . $row['description'] . "</p>";
    echo "</div>";
}
?>
