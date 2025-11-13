<?php
  $title = "View Records";
  require_once './includes/header.php';
  require_once './db/conn.php';
?>

<div class="container mt-5">
  <h1 class="text-center mb-4">All Records</h1>

  <?php
    // Retrieve all records from client_info table
    $sql = "SELECT * FROM client_info";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            echo "<table class='table table-bordered table-striped'>";
            echo "<thead class='table-light'>
                    <tr>
                      <th>Client ID</th>
                      <th>Email</th>
                      <th>Address</th>
                      <th>City</th>
                      <th>Province</th>
                      <th>Area Code</th>
                    </tr>
                  </thead><tbody>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['client_id'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['address'] . "</td>";
                echo "<td>" . $row['city'] . "</td>";
                echo "<td>" . $row['province'] . "</td>";
                echo "<td>" . $row['postal code'] . "</td>"; // ✅ column name with space
                echo "</tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<div class='alert alert-warning'>No records found.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Error executing query: " . mysqli_error($conn) . "</div>";
    }

    mysqli_close($conn);
  ?>

  <!-- Back to Home button -->
  <div class="text-center mt-4">
    <a href="index.php" class="btn btn-secondary">Back to Home</a>
  </div>
</div>

<?php require_once './includes/footer.php'; ?>
