<?php
session_start();
error_reporting(0);
include('include/config.php');

if (strlen($_SESSION['id'] == 0)) {
    header('location:logout.php');
} else {
    $did = intval($_GET['id']); // Get doctor ID
    $sql = mysqli_query($con, "SELECT * FROM doctors WHERE id='$did'");
    $doctorData = mysqli_fetch_array($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Doctor Profile</title>
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
    <link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
    <style>
        .profile-header {
            background: url('assets/img/profile-bg.jpg') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 30px;
        }
        .profile-header h1 {
            margin-bottom: 10px;
        }
        .doctor-info {
            margin-top: 20px;
        }
        .doctor-info .card {
            margin-bottom: 20px;
        }
        .btn-back {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div id="app">
        <?php include('include/sidebar.php'); ?>
        <div class="app-content">
            <?php include('include/header.php'); ?>
            <div class="main-content">
                <div class="wrap-content container" id="container">
                    <section id="page-title">
                        <div class="row">
                            <div class="col-sm-8">
                                <h1 class="mainTitle">View Doctor Profile</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Admin</span></li>
                                <li class="active"><span>View Doctor Profile</span></li>
                            </ol>
                        </div>
                    </section>

                    <div class="profile-header text-center">
                        <h1><?php echo htmlentities($doctorData['doctorName']); ?></h1>
                        <h4><?php echo htmlentities($doctorData['specilization']); ?></h4>
                        <p>Registered on: <?php echo htmlentities($doctorData['creationDate']); ?></p>
                    </div>

                    <div class="doctor-info container-fluid">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Contact Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Contact No:</strong> <?php echo htmlentities($doctorData['contactno']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlentities($doctorData['docEmail']); ?></p>
                                        <p><strong>Clinic Address:</strong> <?php echo htmlentities($doctorData['address']); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">Fees and Availability</h4>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Consultation Fees:</strong> $<?php echo htmlentities($doctorData['docFees']); ?></p>
                                        <p><strong>Available:</strong> Yes/No</p>
                                        <p><strong>Experience:</strong> 10 years</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">About</h4>
                                    </div>
                                    <div class="card-body">
                                        <p><?php echo htmlentities($doctorData['about']); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <a href="manage-doctors.php" class="btn btn-primary btn-back">Back to Manage Doctors</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <script src="vendor/select2/select2.min.js"></script>
    <script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/form-elements.js"></script>
    <script>
        jQuery(document).ready(function () {
            Main.init();
            FormElements.init();
        });
    </script>
</body>
</html>
<?php } ?>
