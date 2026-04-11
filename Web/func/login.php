<?php
$conn = new mysqli("localhost", "root", "", "grab_app");

$email = $_POST['email'];
$password = md5($_POST['password']);

$result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

if ($result->num_rows > 0) {
    echo "Login Successful!";
} else {
    echo "Invalid Login!";
}
?>