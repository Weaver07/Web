<?php
$conn = new mysqli("localhost", "root", "", "noname_app");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $birthday = $_POST['birthday'];
    $gender = $_POST['gender'];
    $contactno = $_POST['contactno'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // PASSWORD CHECK
    if ($password !== $cpassword) {
        header("Location: register.html?error=Passwords do not match!");
        exit();
    }

    $password = md5($password);

    $sql = "INSERT INTO users_pass 
    (firstname, lastname, email, birthday, gender, contactno, address, password)
    VALUES 
    ('$firstname','$lastname','$email','$birthday','$gender','$contactno','$address','$password')";

    if ($conn->query($sql)) {
        header("Location: login.html");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>