
<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
      <div class="card shadow-sm rounded-3">
        <div class="card-body p-4">
          <h3 class="card-title mb-3">Create Doctor Profile</h3>
          <form id="doctorForm" method="post" action="server\request.php" enctype="multipart/form-data">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="doctorName" class="form-label">Doctor Name</label>
                <input type="text" class="form-control" id="doctorName" name="name" placeholder="Enter doctor's name">
                <div class="invalid-feedback">
                  Please provide a name.
                </div>
              </div>
              <div class="col-md-6">
                <label for="doctorEmail" class="form-label">Email address</label>
                <input type="email" class="form-control" name="email" id="doctorEmail" placeholder="Enter email">
                <div class="invalid-feedback">
                  Please provide a valid email.
                </div>
              </div>
              <div class="col-md-6 position-relative">
                <label for="doctorPassword" class="form-label">Password</label>
                <div class="input-group">
                  <input type="password" class="form-control" name="password" id="doctorPassword" placeholder="Password">
                </div>
                <div class="form-text">Min 8 characters.</div>
                <div class="invalid-feedback">
                  Please set a password (min 8 characters).
                </div>
              </div>
              <div class="col-md-6">
                <label for="specialistSelect" class="form-label">Specialist</label>
                <select class="form-select form-select-md" name="specialist" id="specialistSelect">
                  <!-- <option value="" selected disabled>Choose specialty</option> -->
                  <option value="Cardiology">Cardiology</option>
                  <option value="Endocrinology" >Endocrinology</option>
                  <option value="Gastroenterology">Gastroenterology</option>
                  <option value="Pulmonology">Pulmonology</option>
                  <option value="Orthopedic">Orthopedic</option>
                  <option value="Neurosurgery">Neurosurgery</option>
                  <option value="Cardiothoracic">Cardiothoracic</option>
                </select>
                <div class="invalid-feedback">
                  Please select a specialty.
                </div>
              </div>
              <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Doctor Chembar address</label>
                <textarea class="form-control" name="address" id="exampleFormControlTextarea1" rows="3">Enter doctor's address</textarea>
            </div>
              <div class="col-md-6">
                <label for="profileImage" class="form-label">Doctor Profile Image</label>
                <input class="form-control" name="profile" type="file" id="profileImage" accept="image/*">
                <div class="form-text">Optional. JPG, PNG up to 2MB.</div>
              </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
              <button type="submit" name="create_doctor_btn" class="btn btn-primary px-4">Create Doctor</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

