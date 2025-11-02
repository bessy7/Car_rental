<?php
session_start();
if(!isset($_SESSION['username'])) {
  header("Location: login.php");
  echo "You are not authorized to access this page";
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard - DriveNow</title>
    <link rel="stylesheet" href="admin.css" />
  </head>
  <body>
    <div class="admin-container">
      <aside class="sidebar">
        <div class="sidebar-header">
          <h2>🚗 DriveNow</h2>
          <p>Admin Panel</p>
        </div>
        <nav class="sidebar-nav">
          <a href="#" class="nav-item active">
            <span class="nav-icon">📊</span>
            <span>Dashboard</span>
          </a>
          <a href="#" class="nav-item">
            <span class="nav-icon">🚙</span>
            <span>Manage Cars</span>
          </a>
          <a href="#" class="nav-item">
            <span class="nav-icon">📝</span>
            <span>Bookings</span>
          </a>
          <a href="#" class="nav-item">
            <span class="nav-icon">👥</span>
            <span>Customers</span>
          </a>
          <a href="#" class="nav-item">
            <span class="nav-icon">⚙️</span>
            <span>Settings</span>
          </a>
          <a href="logout.php" class="nav-item logout">
            <span class="nav-icon">🚪</span>
            <span>Logout</span>
          </a>
        </nav>
      </aside>

      <main class="main-content">
        <header class="admin-header">
          <h1>Car Management</h1>
          <div class="admin-user">
            <span>Welcome, Admin</span>
            <div class="user-avatar">A</div>
          </div>
        </header>

        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-icon blue">🚗</div>
            <div class="stat-details">
              <h3>Total Cars</h3>
              <p class="stat-number">24</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon green">✓</div>
            <div class="stat-details">
              <h3>Available</h3>
              <p class="stat-number">18</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon orange">📋</div>
            <div class="stat-details">
              <h3>Rented</h3>
              <p class="stat-number">6</p>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon purple">💰</div>
            <div class="stat-details">
              <h3>Revenue</h3>
              <p class="stat-number">$4,520</p>
            </div>
          </div>
        </div>

        <div class="content-section">
          <div class="section-header">
            <h2>Add New Car</h2>
            <button class="btn-toggle" onclick="toggleForm()">+ Add Car</button>
          </div>

          <div class="add-car-form" id="addCarForm">
            <form action="add.php" method="POST">
              <div class="form-grid">
                <div class="form-group">
                  <label for="carName">Car Name</label>
                  <input
                    type="text"
                    id="carName"
                    name="carName"
                    placeholder="e.g., Toyota Camry"
                    required
                  />
                </div>
                <div class="form-group">
                  <label for="carModel">Model</label>
                  <input
                    type="text"
                    id="carModel"
                    name="carModel"
                    placeholder="e.g., 2024"
                    required
                  />
                </div>
                <div class="form-group">
                  <label for="carPrice">Price per Day ($)</label>
                  <input
                    type="number"
                    id="carPrice"
                    name="carPrice"
                    placeholder="e.g., 45"
                    required
                  />
                </div>
                <div class="form-group">
                  <label for="carStatus">Status</label>
                  <select name="carStatus" id="carStatus" required>
                    <option value="available">Available</option>
                    <option value="rented">Rented</option>
                    <option value="maintenance">Maintenance</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label for="carImage">Image URL</label>
                <input
                  type="text"
                  id="carImage"
                  name="carImage"
                  placeholder="https://example.com/car-image.jpg"
                  required
                />
              </div>
              <div class="form-actions">
                <button type="submit" name="submit" class="btn-primary">
                  Add Car
                </button>
                <button type="reset" class="btn-secondary">Reset</button>
              </div>
            </form>
          </div>
        </div>

        <div class="content-section">
          <div class="section-header">
            <h2>All Cars</h2>
            <input
              type="text"
              class="search-input"
              placeholder="Search cars..."
            />
          </div>

          <div class="cars-table">
            <table>
              <thead>
                <tr>
                  <th>Image</th>
                  <th>Car Name</th>
                  <th>Model</th>
                  <th>Price/Day</th>
                  <th>Status</th>
                  <th>Action</th>
                  <!-- <th>Actions</th> -->
                </tr>
              </thead>
              <tbody>
                <?php 
                // session_start();
                include "conn.php";

                  $sql = "SELECT * FROM cars";
                  $result = mysqli_query($conn, $sql);
                  if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)) {
                      echo "<tr>";
                      echo "<td><img src='" . $row['image'] . "' alt='Image' class=\"table-car-img\"/></td>";
                      echo "<td>" . $row['nme'] . "</td>";
                      echo "<td>" . $row['model'] . "</td>";
                      echo "<td>" . $row['price_per_day'] . "</td>";
                      echo "<td class=\"status-badge available\">" . $row['status'] . "</td>";
                      // echo "<td>" . $row[''] . "</td>";
                      echo "<td class=\"status-badge available\">  <a href='delete_car.php?id=" . $row['id'] . " ' >
                      <button onclick='return confirm(\"Are you sure?\")'>delete</button>
                      </a></td>";
                    echo "<td class=\"status-badge available\"><a href='edit_car.php?id=" . $row['id'] . "'>
                    <button>Edit</button>
                    </a></td>";
                echo "</tr>";
                    
                    }
                  }

                ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <script>
      function toggleForm() {
        const form = document.getElementById("addCarForm");
        const btn = document.querySelector(".btn-toggle");
        if (form.style.display === "none" || form.style.display === "") {
          form.style.display = "block";
          btn.textContent = "- Hide Form";
        } else {
          form.style.display = "none";
          btn.textContent = "+ Add Car";
        }
      }
    </script>
  </body>
</html>
