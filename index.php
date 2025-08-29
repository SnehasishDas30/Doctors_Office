<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor's Office</title>
    <style>
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3') center/cover no-repeat;
            color: white;
            padding: 120px 0;
        }

        .feature-icon {
            font-size: 3rem;
            color: #0d6efd;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease-in-out;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <?php
    session_start();
    include('commom/db.php');
    include('client/layout/header.php');

    // showing messages  (error/ success)
    if (isset($_SESSION['error_msg'])) {
        echo '<div class="alert alert-danger" role="alert">' . $_SESSION['error_msg'] . '</div>';
    } elseif (isset($_SESSION['success_msg'])) {
        echo '<div class="alert alert-success" role="alert">' . $_SESSION['success_msg'] . '</div>';
    }

    unset($_SESSION['error_msg']);
    unset($_SESSION['success_msg']);

    if (isset($_GET['home'])) {
        include('client/templates/home.php');
    } else if (isset($_GET['login'])) {
        include('client/templates/login.php');
    } else if (isset($_GET['register'])) {
        include('client/templates/register.php');
    } else if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: ?login=true');
    } else if (isset($_GET['adminLogin'])) {
        include('client/templates/admin/login.php');
    } else if (isset($_GET['all-patients']) && isset($_SESSION['isAdminLogin'])) {
        include('client/templates/admin/all-patients.php');
    } else if (isset($_GET['all-doctors']) && (isset($_SESSION['isAdminLogin']) || isset($_SESSION['isPatientLogin']))) {
        include('client/templates/admin/all-doctors.php');
    } else if (isset($_GET['create-doctor']) && isset($_SESSION['isAdminLogin'])) {
        include('client/templates/admin/create-doctor.php');
    } else if (isset($_GET['doctorid']) && (isset($_SESSION['isAdminLogin']) || isset($_SESSION['isPatientLogin']))) {
        include('client/templates/admin/doctor-details.php');
    } else if (isset($_GET['bookins']) && (isset($_SESSION['isAdminLogin']) || isset($_SESSION['isPatientLogin']))) {
        include('client/templates/bookings.php');
    } else if (isset($_GET['doctorLogin'])) {
        include('client/templates/doctor/login.php');
    } else if (isset($_GET['my_patients']) && isset($_SESSION['isDoctorLogin'])) {
        include('client/templates/doctor/my_patients.php');
    } else {
        include('client/templates/login.php');
    }

    ?>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

    
</body>

</html>