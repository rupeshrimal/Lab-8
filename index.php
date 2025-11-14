<?php 
  $title = "Client Information Form";
  require_once './includes/header.php';
  require_once './db/conn.php';

  $message = "";

  // ---------- DELETE LOGIC ----------
  if (isset($_POST['delete_btn'])) {
      $delete_id = $_POST['delete_id'];

      if (is_numeric($delete_id)) {
          $sql = "DELETE FROM client_info WHERE client_id = $delete_id";
          mysqli_query($conn, $sql);

          if (mysqli_affected_rows($conn) > 0) {
              $message = "<div class='alert alert-success text-center'>Record with ID $delete_id deleted successfully!</div>";
          } else {
              $message = "<div class='alert alert-warning text-center'>No record found with ID $delete_id.</div>";
          }

      } else {
          $message = "<div class='alert alert-danger text-center'>Invalid ID. Enter a number.</div>";
      }
  }
?>

<div class="container mt-4">

  <h1 class="text-center mb-4">Client Information Form</h1>

  <!-- SHOW DELETE MESSAGE -->
  <?= $message ?>

  <!-- ---------- FORM SECTION ---------- -->
  <form method="POST" action="receive.php">

    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Address</label>
      <input type="text" name="address" class="form-control" required>
    </div>

    <div class="row">
      <div class="col-md-4 mb-3">
        <label>City</label>
        <input type="text" name="city" class="form-control" required>
      </div>

      <div class="col-md-4 mb-3">
        <label>Province</label>
        <select name="province" class="form-control" required>
          <option value="">Choose...</option>
          <option>Ontario</option>
          <option>Quebec</option>
          <option>Alberta</option>
          <option>British Columbia</option>
          <option>Manitoba</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label>Area Code</label>
        <input type="text" name="postalcode" class="form-control" required>
      </div>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>

  </form>

  <!-- ---------- VIEW RECORDS BUTTON ---------- -->
  <div class="text-center mt-4">
    <a href="viewrecords.php" 
       class="btn" 
       style="width: 100%; background-color: #00c8f8; color: black; font-weight: bold;">
       View Records
    </a>
  </div>

  <!-- ---------- INLINE DELETE SECTION ---------- -->
  <div class="d-flex justify-content-center mt-3">

    <form method="POST" class="d-flex" style="width: 100%;">

      <!-- GREEN INPUT (PRIMARY KEY) -->
      <input type="number" 
             name="delete_id" 
             placeholder="Primary Key (Client ID)" 
             class="form-control" 
             style="background-color: #d4edda; 
                    border: none; 
                    border-radius: 8px 0 0 8px; 
                    font-weight: bold;">

      <!-- RED DELETE BUTTON -->
      <button type="submit" 
              name="delete_btn" 
              class="btn" 
              style="background-color: #dc3545; 
                     color: white; 
                     width: 60%; 
                     border-radius: 0 8px 8px 0;">
        To delete a record, click this button
      </button>

    </form>

  </div>

</div>

<?php require_once './includes/footer.php'; ?>
