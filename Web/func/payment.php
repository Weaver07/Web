<?php
$conn = new mysqli("localhost", "root", "", "noname_app");

$ride_id = $_POST['ride_id'];
$amount = $_POST['amount'];

$conn->query("INSERT INTO payments (ride_id, amount, payment_method, payment_status)
VALUES ('$ride_id','$amount','cash','paid')");

echo "Payment Successful!";
?>