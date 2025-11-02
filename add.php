<?php 
include 'conn.php';
if(isset($_POST['submit'])){
    $carName=$_POST['carName'];
    $carModel=$_POST['carModel'];
    $carPrice=$_POST['carPrice'];
    $carImage=$_POST['carImage'];
    $carStatus=$_POST['carStatus'];
    $query = "INSERT INTO cars (nme, model, price_per_day, image, status) VALUES ('$carName', '$carModel', '$carPrice', '$carImage', '$carStatus')";
    if(mysqli_query($conn,$query)){
        header("location: admin.php");
        echo "  <a href='delete_car.php?id=" . $row['id'] . " ' >
            <button onclick='return confirm(\"Are you sure?\")'>delete</button>
            </a>";
             echo "<a href='edit_car.php?id=" . $row['id'] . "'>
            <button>Edit</button>
            </a>";

        }    
        
     }
?>