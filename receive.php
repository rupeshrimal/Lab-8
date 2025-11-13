<?php 
  $title = "Data Received";
  require_once './includes/header.php';
  require_once './db/conn.php';
?>

<div class="container mt-5">
  <h1 class="text-center mb-4">Form Data Received</h1>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      // Get form data from index.php
      $email = $_POST['email'];
      $address = $_POST['address'];
      $city = $_POST['city'];
      $province = $_POST['province'];
      $postal_code = $_POST['postal_code']; // name from form input

      // Escape special characters to prevent SQL injection
      $email = mysqli_real_escape_string($conn, $email);
      $address = mysqli_real_escape_string($conn, $address);
      $city = mysqli_real_escape_string($conn, $city);
      $province = mysqli_real_escape_string($conn, $province);
      $postal_code = mysqli_real_escape_string($conn, $postal_code);

      // INSERT data into database
      $sql = "INSERT INTO client_info (email, address, city, province, `postal code`)
              VALUES ('$email', '$address', '$city', '$province', '$postal_code')";

      if (mysqli_query($conn, $sql)) {
          echo "<div class='alert alert-success'>Record added successfully!</div>";
      } else {
          echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
      }

      mysqli_close($conn);

      // Display submitted data on the same page
      echo "<div class='mt-4 p-3 border rounded'>";
      echo "<p><strong>Email:</strong> $email</p>";
      echo "<p><strong>Address:</strong> $address</p>";
      echo "<p><strong>City:</strong> $city</p>";
      echo "<p><strong>Province:</strong> $province</p>";
      echo "<p><strong>Area Code:</strong> $postal_code</p>";
      echo "</div>";
  } else {
      echo "<div class='alert alert-danger'>Form not submitted properly.</div>";
  }
  ?>
</div>

<?php 
  require_once './includes/footer.php'; 
?>
