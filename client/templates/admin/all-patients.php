<div class="container my-4">
    <h1>All Patients</h1>
  <div class="row g-3">
    <?php 
      // Fetch patients
      $query = "SELECT * FROM patients";
      $result = mysqli_query($conn, $query);

      if ($result && mysqli_num_rows($result) > 0): 
        while ($row = mysqli_fetch_assoc($result)):
          // sanitize output
          $id = $row['id'];
          $name = $row['name'];
          $email = $row['email'];
          $mobile = $row['mobile'];
    ?>
      <div class="col-sm-6 col-md-4 col-lg-3 my-5">
        <div class="card h-100 shadow-sm border-0 rounded-2">
          <div class="card-body d-flex flex-column">
            <h6 class="text-uppercase text-muted mb-2">Patient ID: <?php echo $id; ?></h6>
            <h5 class="card-title mb-1"><?php echo $name; ?></h5>
            <p class="mb-1"><small class="text-secondary">Email:</small> <?php echo $email; ?></p>
            <p class="mb-3"><small class="text-secondary">Mobile:</small> <?php echo $mobile; ?></p>
            <div class="mt-auto">
              <a href="patient_profile.php?id=<?php echo $id; ?>" class="btn btn-sm btn-primary w-100">View Profile</a>
            </div>
          </div>
        </div>
      </div>
    <?php 
        endwhile;
      else:
    ?>
      <div class="col-12">
        <div class="alert alert-warning mb-0">No patients found.</div>
      </div>
    <?php endif; ?>
  </div>
</div>
