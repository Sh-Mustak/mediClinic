<?php
session_start();
include("include/config.php");

if (isset($_POST['submit'])) {
    $docEmail = $_POST['username'];
    $docPwd = $_POST['password'];

    $uip = $_SERVER['REMOTE_ADDR'];
    $loginTime = date("Y-m-d H:i:s");

    $stmt = mysqli_prepare($con, "SELECT * FROM doctors WHERE docEmail=?");
    mysqli_stmt_bind_param($stmt, "s", $docEmail);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $doctor = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if ($doctor) {
        $uid = $doctor['id'];

        if ($doctor['is_verified'] == 1) {
            if (password_verify($docPwd, $doctor['password'])) {
                $_SESSION['dlogin'] = $doctor['docEmail'];
                $_SESSION['id'] = $doctor['id'];

                $status = 1;
                mysqli_query($con, "INSERT INTO doctorslog(uid, username, userip, loginTime, status) 
                    VALUES('$uid', '$docEmail', '$uip', '$loginTime', '$status')");

                $today = date('Y-m-d');

                if ($doctor['otp_verified_for_day'] === $today) {
                    header("Location: dashboard.php");
                    exit();
                }

                // OTP generation and session
                $otp = rand(100000, 999999);
                $_SESSION['otp'] = $otp;
                $_SESSION['otp_expiry'] = time() + 300;
                $_SESSION['doctor_email'] = $doctor['docEmail']; // ✅ Correct session variable name

                $otp_sent_at = date('Y-m-d H:i:s');
                $update_stmt = mysqli_prepare($con, "UPDATE doctors SET otp=?, otp_sent_at=? WHERE docEmail=?");
                mysqli_stmt_bind_param($update_stmt, "sss", $otp, $otp_sent_at, $doctor['docEmail']);
                mysqli_stmt_execute($update_stmt);

                // Send OTP
                include("send-otp.php");
                sendDoctorOTP($doctor['docEmail'], $otp);

                header("Location: otp-verification.php");
                exit();
            } else {
                $status = 0;
                mysqli_query($con, "INSERT INTO doctorslog(uid, username, userip, loginTime, status) 
                    VALUES('$uid', '$docEmail', '$uip', '$loginTime', '$status')");

                $_SESSION['errmsg'] = "Invalid username or password";
                header("location:index.php");
                exit();
            }
        } else {
            $status = 0;
            mysqli_query($con, "INSERT INTO doctorslog(uid, username, userip, loginTime, status) 
                VALUES('$uid', '$docEmail', '$uip', '$loginTime', '$status')");

            $_SESSION['errmsg'] = "Your email address has not been verified yet. Please check your inbox.";
            header("location:index.php");
            exit();
        }
    } else {
        $status = 0;
        mysqli_query($con, "INSERT INTO doctorslog(username, userip, loginTime, status) 
            VALUES('$docEmail', '$uip', '$loginTime', '$status')");

        $_SESSION['errmsg'] = "Invalid username or password";
        header("location:index.php");
        exit();
    }
}
?>






<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Doctor Login</title>
		
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<!-- <link rel="stylesheet" href="assets/css/styles.css"> -->
		<link rel="stylesheet" href="assets/css/login.css">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
	</head>
	<body class="login">
		<div class="row">
			<div class="main-login col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
				<div class="logo margin-top-30">
				<a href="../../index.php">	<h2> MediClinic | Doctor Login</h2></a>
				</div>

				<div class="box-login">
					<form class="form-login" method="post">
						<fieldset>
							<legend>
								Sign in to your account
							</legend>
							<p>
								Please enter your name and password to log in.<br />
								<span style="color:red;">
									<?php 
										if (isset($_SESSION['errmsg'])) {
											echo $_SESSION['errmsg']; 
											$_SESSION['errmsg'] = "";
										}
									?>
								</span>
							</p>
							<div class="form-group">
								<span class="input-icon">
									<input type="email" class="form-control" name="username" placeholder="Username">
									<i class="fa fa-user"></i> </span>
							</div>
							<div class="form-group form-actions">
								<span class="input-icon">
									<input type="password" class="form-control password" name="password" placeholder="Password">
									<i class="fa fa-lock"></i>
									 </span>
									 <a href="forgot-password.php">
									Forgot Password ?
								</a>
							</div>
							<div class="form-actions">
								
								<button type="submit" class="btn btn-primary pull-right" name="submit">
									Login <i class="fa fa-arrow-circle-right"></i>
								</button>
							</div>

							
							
						
						</fieldset>
					</form>
					<!-- <div class="new-account">
								Don't have an account yet?
								<a href="/mediclinic/hms/doctor/add-doctor.php">
									Create an account
								</a>
							</div> -->

					<div class="copyright">
					<span class="text-bold text-uppercase"> MediClinic</span>
					</div>
			
				</div>

			</div>
		</div>
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<script src="vendor/jquery-validation/jquery.validate.min.js"></script>
	
		<script src="assets/js/main.js"></script>

		<script src="assets/js/login.js"></script>
		<script>
			jQuery(document).ready(function() {
				Main.init();
				Login.init();
			});
		</script>
	
	</body>
	<!-- end: BODY -->
</html>