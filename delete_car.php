<?php
$conn = mysqli_connect("localhost", "root", "", "db");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM cars WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php"); // Redirect back to list
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>