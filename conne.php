<?php
include 'conn.php';
if(isset($_POST['submit'])){
    $Username=$_POST['username'];
    $Pass=$_POST['password'];
    $Password=password_hash($Pass, PASSWORD_DEFAULT);
    $query="INSERT INTO admin(username, password) VALUES ('$Username', '$Password')";
    if(mysqli_query($conn,$query)){
        header("location: login.php");

        }    
        
     }
?>