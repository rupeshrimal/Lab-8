<?php
  $title = "Delete Record";
  require_once './includes/header.php';
  require_once './db/conn.php';
?>

<div class="container mt-5">
  <h1 class="text-center mb-4">Delete a Record</h1>

  <!-- CHECK IF FORM WAS SUBMITTED -->
  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $client_id = $_POST['client_id'];

        // delete only if client_id is a number
        if (is_numeric($client_id)) {

            // DELETE SQL
            $sql = "DELETE FROM client_info WHERE client_id = $client_id";

            if (mysqli_query($conn, $sql)) {

                if (mysqli_affected_rows($conn) > 0) {
                    echo "<div class='alert alert-success text-center'>
                          Record with ID $client_id deleted successfully!
                          </div>";
                } else {
                    echo "<div class='alert alert-warning text-center'>
                          No record found with ID $client_id.
                          </div>";
                }

            } else {
                echo "<div class='alert alert-danger text-center'>
                      Error deleting record: " . mysqli_error($conn) . "
                      </div>";
            }

        } else {
            echo "<div class='alert alert-danger text-center'>
                  Invalid ID. Please enter a number.
                  </div>";
        }
    }
  ?>

  <!-- DELETE FORM -->
  <form method="post" action="delete.php" class="p-4 bg-success bg-opacity-25 rounded mt-4">
    <div class="mb-3">
      <label for="client_id" class="form-label"><strong>Enter Client ID to Delete:</strong></label>
      <input type="number" class="form-control" id="client_id" name="client_id" placeholder="e.g. 1" required>
    </div>
    <button type="submit" class="btn btn-danger w-100">Delete Record</button>
  </form>

  <div class="text-center mt-4">
    <a href="index.php" class="btn btn-secondary">Back to Home</a>
  </div>
</div>

<?php require_once './includes/footer.php'; ?>
