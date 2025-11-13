<?php
  $title = "Delete Record";
  require_once './includes/header.php';
  require_once './db/conn.php';
?>

<div class="container mt-5">
  <h1 class="text-center mb-4">Delete a Record</h1>

  <?php
    // Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $client_id = $_POST['client_id'];

        // Ensure ID is a number
        if (is_numeric($client_id)) {
            // Delete the record with the entered client_id
            $sql = "DELETE FROM client_info WHERE client_id = $client_id";

            if (mysqli_query($conn, $sql)) {
                // Check if any row was actually deleted
                if (mysqli_affected_rows($conn) > 0) {
                    echo "<div class='alert alert-success text-center'>Record with ID $client_id deleted successfully!</div>";
                } else {
                    echo "<div class='alert alert-warning text-center'>No record found with ID $client_id.</div>";
                }
            } else {
                echo "<div class='alert alert-danger text-center'>Error deleting record: " . mysqli_error($conn) . "</div>";
            }
        } else {
            echo "<div class='alert alert-danger text-center'>Please enter a valid numeric Client ID.</div>";
        }
    }
  ?>

  <!-- ✅ Delete Form -->
  <form method="post" action="delete.php" class="p-4 bg-success bg-opacity-25 rounded mt-4">
    <div class="mb-3">
      <label for="client_id" class="form-label">Enter Client ID to Delete:</label>
      <input type="number" class="form-control" id="client_id" name="client_id" placeholder="e.g. 1" required>
    </div>
    <button type="submit" class="btn btn-danger w-100">Delete Record</button>
  </form>

  <div class="text-center mt-4">
    <a href="index.php" class="btn btn-secondary">Back to Home</a>
  </div>
</div>

<?php require_once './includes/footer.php'; ?>
