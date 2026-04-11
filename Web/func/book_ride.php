<?php
$conn = new mysqli("localhost", "root", "", "noname_app");

$pickup_lat = $_POST['pickup_lat'];
$pickup_lng = $_POST['pickup_lng'];
$dropoff_lat = $_POST['dropoff_lat'];
$dropoff_lng = $_POST['dropoff_lng'];

// Haversine distance
$earth = 6371;

$dLat = deg2rad($dropoff_lat - $pickup_lat);
$dLng = deg2rad($dropoff_lng - $pickup_lng);

$a = sin($dLat/2) * sin($dLat/2) +
     cos(deg2rad($pickup_lat)) * cos(deg2rad($dropoff_lat)) *
     sin($dLng/2) * sin($dLng/2);

$c = 2 * atan2(sqrt($a), sqrt(1-$a));

$distance = $earth * $c;

// Fare
$fare = 150 + ($distance * 30);

// Save
$conn->query("INSERT INTO rides 
(pickup_lat, pickup_lng, dropoff_lat, dropoff_lng, fare)
VALUES 
('$pickup_lat','$pickup_lng','$dropoff_lat','$dropoff_lng','$fare')");

echo "Distance: $distance km <br> Fare: ₱$fare";
?>