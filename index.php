<?php
session_start();
include 'conn.php';
$result = mysqli_query($conn, "SELECT * FROM cars");
while ($row = mysqli_fetch_assoc($result)) {
  echo "
  <div class='car-card'>
    <img src='{$row['image']}' alt='{$row['name']}'>
    <h3>{$row['name']}</h3>
    <p>Model: {$row['model']}</p>
    <p>Price/Day: \${$row['price_per_day']}</p>
    <p>Status: {$row['status']}</p>
  </div>";
}
?>