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
    $licenseno = $_POST['licenseno'];
    $vehicle_type = $_POST['vehicle_type'];
    $vehicle_color = $_POST['vehicle_color'];
    $vehicle_brand = $_POST['vehicle_brand'];
    $plate_number = $_POST['plate_number'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO drivers
    (firstname, lastname, email, birthday, gender, contactno, address, licenseno, vehicle_type, vehicle_color, vehicle_brand, plate_number, password)
    VALUES
    ('$firstname','$lastname','$email','$birthday','$gender','$contactno','$address','$licenseno','$vehicle_type','$vehicle_color','$vehicle_brand','$plate_number','$password')";

    if ($conn->query($sql)) {
        header("Location: driver_login.html");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>