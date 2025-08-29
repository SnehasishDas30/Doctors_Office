<nav class="navbar navbar-expand-lg bg-light py-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Doctor's Office</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active text-success" aria-current="page" href="?home=true">Home</a>
        </li>
        <?php if (isset($_SESSION['isPatientLogin']) || isset($_SESSION['isAdminLogin'])): ?>
          <li class="nav-item">
            <a class="nav-link text-danger" href="?logout=true">Logout</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-success" href="?all-doctors=true">Doctor</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-success" href="?bookins=true">Bookings</a>
          </li>
          <?php if (isset($_SESSION['isAdminLogin'])): ?>
            <li class="nav-item">
              <a class="nav-link text-success" href="?create-doctor=true">Create Doctor</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-success" href="?all-patients=true">Patients</a>
            </li>
          <?php endif; ?>
        <?php elseif (isset($_SESSION['isDoctorLogin'])): ?>
          <li class="nav-item">
            <a class="nav-link text-success" href="?my_patients=true">My Patients</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-danger" href="?logout=true">Logout</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link text-success" href="?login=true">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-success" href="?register=true">Register</a>
          </li>
        <?php endif; ?>
      </ul>

      <?php if (isset($_SESSION['isPatientLogin'])): ?>
        <div class="pe-5">
          <strong>Welcome,</strong>👤 <?php echo $_SESSION['patient_name']; ?> (Patient)
          <span class="ms-3 text-muted">📞 +91 <?php echo $_SESSION['patient_mobile']; ?></span>
        </div>
      <?php endif; ?>

      <?php if (isset($_SESSION['isPatientLogin'])): ?>
        <form class="d-flex" action="server\request.php" method="post" role="search">
          <input class="form-control me-2" type="search" name="doctor_name" placeholder="Search Doctor"
            aria-label="Search" />
          <button class="btn btn-outline-success" name="search_btn" type="submit">Search</button>
        </form>
      <?php else: ?>
        <?php if (isset($_SESSION['isAdminLogin']) || isset($_SESSION['isDoctorLogin'])): ?>
          <div class="">
            <strong>Welcome,</strong>

            <?php if (isset($_SESSION['doctor_img'])): ?>
              <img width="30" height="30" style="border-radius:50%"
                src="server/<?php echo $_SESSION['doctor_img'] ; ?>" alt="">
            <?php else: ?>
              👤
            <?php endif; ?>

            <?php
            if (isset($_SESSION['isAdminLogin'])) {
              echo $_SESSION['admin_name'] . "(Admin)";
            } elseif (isset($_SESSION['isDoctorLogin'])) {
              echo $_SESSION['doctor_name'] . "(Doctor)";
            }
            ?>
          </div>
        <?php else: ?>
          <a class="nav-link text-danger" href="?adminLogin=true">Admin Login</a>
          <a class="nav-link text-warning" href="?doctorLogin=true">Doctor Login</a>
        <?php endif; ?>
      <?php endif; ?>



    </div>
  </div>
</nav>