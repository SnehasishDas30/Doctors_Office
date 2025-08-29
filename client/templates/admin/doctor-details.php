<?php 
$id = $_GET['doctorid'];
$query = "SELECT * FROM doctors WHERE id = '$id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $result = mysqli_fetch_assoc($result);
    $id = $result['id'];
    $name = $result['name'];
    $email = $result['email'];
    $specialist = $result['specialist'];
    $profile = $result['profile'];
    $address = $result['address'];
    $fees = $result['fees'];

    echo '
    <div class="container mt-5 mb-5">
        <div class="card shadow-lg rounded p-4" style="max-width: 700px; margin: auto;">
            <div class="text-center mb-4">
                <img src="server/'.$profile.'" alt="Doctor Profile" class="rounded-circle border border-3 border-primary shadow-sm" style="width: 130px; height: 130px; object-fit: cover;">
                <h3 class="mt-3 text-primary">Dr. '.$name.'</h3>
                <p class="text-muted mb-0">'.$specialist.'</p>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item"><strong>ID:</strong> '.$id.'</li>
                        <li class="list-group-item"><strong>Email:</strong> '.$email.'</li>
                        <li class="list-group-item"><strong>Fees:</strong> ₹'.$fees.'</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item"><strong>Specialist In:</strong> '.$specialist.'</li>
                        <li class="list-group-item"><strong>Address:</strong> '.$address.'</li>
                    </ul>
                </div>
            </div>

            <form method="post" action="server\request.php" >
                <div class="mb-3">
                    <label for="time" class="form-label fw-semibold">Select Time</label>
                    <select  class="form-select" id="time" name="time">
                        <option selected disabled>Choose time slot</option>
                        <option value="9:00 AM to 10:00 AM">9:00 AM to 10:00 AM</option>
                        <option value="10:00 AM to 11:00 AM">10:00 AM to 11:00 AM</option>
                        <option value="11:00 AM to 12:00 PM">11:00 AM to 12:00 PM</option>
                        <option value="1:00 PM to 2:00 PM">1:00 PM to 2:00 PM</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="date" class="form-label fw-semibold">Select Date</label>
                    <input type="date" class="form-control" id="date" name="date">
                </div>

                <input type="hidden" name="doctorid" value="'.$id.'">

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-4 py-2" name="book_appintment_btn">Book Appointment</button>
                </div>
            </form>
           
        </div>
    </div>';
} else {
    echo '
    <div class="container mt-5">
        <div class="alert alert-warning text-center">No doctors found.</div>
    </div>';
}
?>
