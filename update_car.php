<?php
include 'conn.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
}

if (isset($_POST['update'])) {
    $carName   = $_POST['carName'];
    $carModel  = $_POST['carModel'];
    $carPrice  = $_POST['carPrice'];
    $carImage  = $_POST['carImage'];
    $carStatus = $_POST['carStatus'];

    $sql = "UPDATE cars
            SET nme='$carName',
                model='$carModel',
                price_per_day='$carPrice',
                image='$carImage',
                status='$carStatus'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM cars WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Car - DriveNow</title>
  <link rel="stylesheet" href="update.css">
</head>
<body>
  <div class="update-container">
    <h2>Update Car Details</h2>
    <form action="update_car.php?id=<?php echo $id; ?>" method="POST">
      <label for="carName">Car Name</label>
      <input type="text" name="carName" id="carName" value="<?php echo $row['nme']; ?>" required>

      <label for="carModel">Car Model</label>
      <input type="text" name="carModel" id="carModel" value="<?php echo $row['model']; ?>" required>

      <label for="carPrice">Price per Day ($)</label>
      <input type="number" name="carPrice" id="carPrice" value="<?php echo $row['price_per_day']; ?>" required>

      <label for="carImage">Car Image (URL)</label>
      <input type="text" name="carImage" id="carImage" value="<?php echo $row['image']; ?>" required>

      <label for="carStatus">Status</label>
      <select name="carStatus" id="carStatus">
        <option value="available" <?php if($row['status'] == 'available') echo 'selected'; ?>>Available</option>
        <option value="rented" <?php if($row['status'] == 'rented') echo 'selected'; ?>>Rented</option>
        <option value="maintenance" <?php if($row['status'] == 'maintenance') echo 'selected'; ?>>Maintenance</option>
      </select>

      <div class="form-actions">
        <input type="submit" name="update" value="Update">
        <a href="admin.php" class="back-btn">Cancel</a>
      </div>
    </form>
  </div>
</body>
</html>
