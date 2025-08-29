<?php
session_start();
include('../commom/db.php');

// patient system
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_btn'])) {
   $username = htmlspecialchars($_POST['username']);
   $useremail = htmlspecialchars($_POST['useremail']);
   $userpassword = htmlspecialchars($_POST['userpassword']);
   $useremobile = htmlspecialchars($_POST['useremobile']);

   $user_hassed_password = password_hash($userpassword, PASSWORD_DEFAULT);

   // $query = "INSERT INTO patients (name, email, password, mobile) VALUES ('$username', '$useremail', '$user_hassed_password', '$useremobile')";
   // $result = mysqli_query($conn, $query);

   $stmt = $conn->prepare("INSERT INTO patients (name, email, password, mobile) VALUES (? , ? , ? , ?)");
   $stmt->bind_param("ssss", $username, $useremail, $user_hassed_password, $useremobile);
   $stmt->execute();

   if ($stmt->affected_rows > 0) {
      echo "Registration Successfull";
      $_SESSION['success_msg'] = "Registration Successfull";
      header("Location: ../?login=true");
   } else {
      $_SESSION['error_msg'] = "Registration Failed";
      header("Location: ../?register=true");
   }
   $stmt->close();

} else if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login_btn'])) {
   $useremail = htmlspecialchars($_POST['useremail']);
   $userpassword = htmlspecialchars($_POST['userpassword']);

   // $query = "SELECT * FROM patients WHERE email = '$useremail'";
   // $result = mysqli_query($conn, $query);

   $stmt = $conn->prepare('SELECT * FROM patients WHERE email = ?');
   $stmt->bind_param('s', $useremail);
   $stmt->execute();
   $result = $stmt->get_result();

   if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      if (!password_verify($userpassword, $row["password"])) {
         $_SESSION['error_msg'] = "Password Does Not Match";
         header("Location: ../?login=true");
      } else {
         $_SESSION['success_msg'] = "Login Successfull";
         $_SESSION['isPatientLogin'] = true;
         $_SESSION['patient_name'] = $row['name'];
         $_SESSION['patient_email'] = $row['email'];
         $_SESSION['patient_mobile'] = $row['mobile'];
         $_SESSION['patient_id'] = $row['id'];
         header("Location: ../?home=true");
      }
   } else {
      $_SESSION['error_msg'] = "Patient Does Not Exist";
      header("Location: ../?login=true");
   }


   $stmt->close();
}
//  admin system
else if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_login_btn'])) {
   $adminemail = htmlspecialchars($_POST['adminemail']);
   $adminpassword = htmlspecialchars($_POST['adminpassword']);

   // $query = "SELECT * FROM admin WHERE email = '$adminemail'";
   // $result = mysqli_query($conn, $query);

   $stmt = $conn->prepare('SELECT * FROM admin WHERE email = ?');
   $stmt->bind_param('s', $adminemail);
   $stmt->execute();
   $result = $stmt->get_result();

   if (mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      if ($row['password'] !== $adminpassword) {
         $_SESSION['error_msg'] = "Admin Password Does Not Match";
         header("Location: ../?adminLogin=true");
      } else {
         $_SESSION['success_msg'] = "Admin Login Successfull";
         $_SESSION['isAdminLogin'] = true;
         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email'];
         $_SESSION['admin_id'] = $row['id'];
         header("Location: ../?home=true");
      }
   } else {
      $_SESSION['error_msg'] = "Admin Does Not Exist";
      header("Location: ../?adminLogin=true");
   }
} else if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_doctor_btn'])) {

   $name = htmlspecialchars($_POST['name']);
   $email = htmlspecialchars($_POST['email']);
   $password = htmlspecialchars($_POST['password']);
   $specialist = htmlspecialchars($_POST['specialist']);
   $address = htmlspecialchars($_POST['address']);
   $profile = $_FILES['profile'];

   $hassed_password = password_hash($password, PASSWORD_DEFAULT);

   if (empty($name) || empty($email) || empty($password) || empty($specialist) || empty($address) || empty($profile)) {
      $_SESSION['error_msg'] = "Please Fill All Fields";
      header("Location: ../?create-doctor=true");
   } else {
      $upload_dir = 'uploads/';

      $file_name = uniqid() . "_" . $profile['name'];
      $file_size = $profile['size'];
      $file_tmp = $profile['tmp_name'];
      $file_type = $profile['type'];
      $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
      // store the file in local server

      $file_path = $upload_dir . $file_name;
      move_uploaded_file($file_tmp, $file_path);

      $stmt = $conn->prepare("INSERT INTO doctors (name, email, password, specialist, profile, address) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->bind_param("ssssss", $name, $email, $hassed_password, $specialist, $file_path, $address);
      $stmt->execute();


      if ($stmt->affected_rows > 0) {
         $_SESSION['success_msg'] = "Doctor Created Successfully";
         header("Location: ../?all-doctors=true");
      } else {
         $_SESSION['error_msg'] = "Failed to Create Doctor";
         header("Location: ../?create-doctor=true");
         exit();
      }
      $stmt->close();

   }

} else if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appintment_btn'])) {
   $time = htmlspecialchars($_POST['time']);
   $date = htmlspecialchars($_POST['date']);
   $did = $_POST['doctorid'];
   $pid = $_SESSION['patient_id'];

   if (empty($pid)) {
      $_SESSION['error_msg'] = "Admin Can't Book Appointment";
      header("Location: ../?doctorid=$did");
   }
   if (empty($time) || empty($date) || empty($did)) {
      $_SESSION['error_msg'] = "Please Fill All Fields";
      header("Location: ../?doctorid=$did");
   } else {
      // $query = 'INSERT INTO appointments (did, pid, date, time) VALUES ("' . $did . '", "' . $pid . '", "' . $date . '", "' . $time . '")';
      // $result = mysqli_query($conn, $query);

      $stmt = $conn->prepare("INSERT INTO appointments (did, pid, date, time) VALUES (?, ?, ?, ?)");
      $stmt->bind_param("iiss", $did, $pid, $date, $time);
      $stmt->execute();
      if ($stmt->affected_rows > 0) {
         $_SESSION['success_msg'] = "Appointment Booked Successfully";
         header("Location: ../?doctorid=$did");
      } else {
         $_SESSION['error_msg'] = "Failed to Book Appointment";
         header("Location: ../?doctorid=$did");
      }
      $stmt->close();
   }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['search_btn'])) {
   $doctor_name = htmlspecialchars($_POST['doctor_name']);
   $query = "SELECT * FROM doctors WHERE name LIKE '%$doctor_name%'";
   $result = mysqli_query($conn, $query);
   if ($result) {
      $did = mysqli_fetch_assoc($result)['id'];
      header("Location: ../?doctorid=$did");
   } else {
      $_SESSION['error_msg'] = "Failed to Search Doctor";
      header("Location: ../?home=true");
   }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['doctor_login_btn'])) {
   $doctoremail = htmlspecialchars($_POST['doctoremail']);
   $doctorpassword = htmlspecialchars($_POST['doctorPassword']);

   if (empty($doctoremail) || empty($doctorpassword)) {
      $_SESSION['error_msg'] = "Please Fill All Fields";
      header("Location: ../?doctorLogin=true");
   } else {
      // $query = "SELECT * FROM doctors WHERE email = '$doctoremail'";
      // $result = mysqli_query($conn, $query);

      $stmt = $conn->prepare("SELECT * FROM doctors WHERE email = ?");
      $stmt->bind_param("s", $doctoremail);
      $stmt->execute();
      $result = $stmt->get_result();


      if (mysqli_num_rows($result) > 0) {
         $row = mysqli_fetch_assoc($result);
         if (!password_verify($doctorpassword, $row["password"])) {
            $_SESSION['error_msg'] = "Doctor Password Does Not Match";
            header("Location: ../?doctorLogin=true");
         } else {
            $_SESSION['success_msg'] = "Doctor Login Successfull";
            $_SESSION['isDoctorLogin'] = true;
            $_SESSION['doctor_name'] = $row['name'];
            $_SESSION['doctor_email'] = $row['email'];
            $_SESSION['doctor_id'] = $row['id'];
            $_SESSION['doctor_img'] = $row['profile'];
            header("Location: ../?home=true");
         }
      } else {
         $_SESSION['error_msg'] = "Doctor Does Not Exist";
         header("Location: ../?doctorLogin=true");
      }
   }
}




?>