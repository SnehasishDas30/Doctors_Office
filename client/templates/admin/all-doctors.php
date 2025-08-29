<div class="container my-4">
    <h1>All Doctors</h1>
  <div class="row g-3">
    <?php 
      // Fetch patients
      $query = "SELECT * FROM doctors";
      $result = mysqli_query($conn, $query);

      if ($result && mysqli_num_rows($result) > 0): 
        while ($row = mysqli_fetch_assoc($result)):
          // sanitize output
          $id = $row['id'];
          $name = $row['name'];
          $specialist = $row['specialist'];
          $profile = $row['profile'];
        ?>
            <div class="col-sm-6 col-md-4 col-lg-3 my-5">
                <div class="card h-100 shadow-sm border-0 rounded-2">
                    <img src="server\<?php echo $profile ?>" alt="" class="img img-rounded" style="width: 100px; height: 100px; border-radius:50%">
                <div class="card-body d-flex flex-column">
                    <h6 class="text-uppercase text-muted mb-2">Doctor ID: <?php echo $id; ?></h6>
                    <h5 class="card-title mb-1"><?php echo $name; ?></h5>
                    <p class="mb-1"><small class="text-secondary">Specialist:</small> <?php echo $specialist; ?></p>
                    <div class="mt-auto">
                    <a class="btn btn-sm btn-primary w-100" href="?doctorid=<?php echo $id?>">View Profile</a>
                    </div>
                </div>
                </div>
            </div>
    <?php 
        endwhile;
      else:
    ?>
      <div class="col-12">
        <div class="alert alert-warning mb-0">No doctors found.</div>
      </div>
    <?php endif; ?>
  </div>
</div>
