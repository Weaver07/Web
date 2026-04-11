<?php
$conn = mysqli_connect("localhost", "root", "", "grab_app"); // Connect
$result = mysqli_query($conn, "SELECT * FROM products"); // Query

while($row = mysqli_fetch_assoc($result)) {
    echo "<h1>" . $row['name'] . "</h1>"; // Display in HTML
}
?>
