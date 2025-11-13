<?php 
  $title = "Client Form";
  require_once './includes/header.php'; 
?>

<div class="container mt-5">
  <h1 class="text-center mb-4">Client Information Form</h1>

  <!--  FORM SECTION -->
  <form method="post" action="receive.php">
    
    <!-- Email -->
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <!-- Address -->
    <div class="mb-3">
      <label for="address" class="form-label">Address</label>
      <input type="text" class="form-control" id="address" name="address" required>
    </div>

    <!-- City, Province, Area Code -->
    <div class="row">
      <div class="col-md-4 mb-3">
        <label for="city" class="form-label">City</label>
        <input type="text" class="form-control" id="city" name="city" required>
      </div>

      <div class="col-md-4 mb-3">
        <label for="province" class="form-label">Province</label>
        <select class="form-select" id="province" name="province" required>
          <option value="" disabled selected>Choose...</option>
          <option>Alberta</option>
          <option>British Columbia</option>
          <option>Manitoba</option>
          <option>New Brunswick</option>
          <option>Newfoundland and Labrador</option>
          <option>Northwest Territories</option>
          <option>Nova Scotia</option>
          <option>Nunavut</option>
          <option>Ontario</option>
          <option>Prince Edward Island</option>
          <option>Quebec</option>
          <option>Saskatchewan</option>
          <option>Yukon</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label for="postal_code" class="form-label">Area Code</label>
        <input type="text" class="form-control" id="postal_code" name="postal_code" required>
      </div>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>

  <!--  VIEW RECORDS BUTTON -->
  <div class="container mt-4">
    <div class="row justify-content-center">
      <div class="col-8">
        <a href="viewrecords.php" 
           class="btn btn-info w-100" 
           style="background-color:#00cfff; border:none;">
          View Records
        </a>
      </div>
    </div>
  </div>

  <!--  DELETE SECTION -->
  <div class="container mt-3">
    <div class="row justify-content-center">
      <div class="col-8 d-flex p-0">
        <!-- Green label -->
        <div class="bg-success bg-opacity-25 text-center p-2" 
             style="width:25%; border-top-left-radius:6px; border-bottom-left-radius:6px;">
          Primary Key
        </div>
        <!-- Red button -->
        <a href="delete.php" 
           class="btn btn-danger w-100" 
           style="border-top-left-radius:0; border-bottom-left-radius:0;">
          To delete a record, click this button
        </a>
      </div>
    </div>
  </div>

</div>

<?php 
  require_once './includes/footer.php'; 
?>
