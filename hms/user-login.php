<?php
session_start();
include("include/config.php");

if (isset($_POST['submit'])) {
    $puname = $_POST['username']; // Email entered by the user
    $ppwd = $_POST['password']; // Password entered by the user

    $stmt = mysqli_prepare($con, "SELECT * FROM users WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $puname);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $num = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if ($num) {
        if ($num['email_verified'] == 1) {
            if (password_verify($ppwd, $num['password'])) {
                $_SESSION['login'] = $_POST['username'];
                $_SESSION['id'] = $num['id'];

                // Get today's date
                $today = date('Y-m-d');

                // Check if OTP was already verified today
                if ($num['otp_verified_for_day'] === $today) {
                    // Skip OTP, go directly to dashboard
                    header("Location: dashboard.php");
                    exit();
                }

                // If not verified today, generate OTP
                $otp = rand(100000, 999999);
                $_SESSION['otp'] = $otp;
                $_SESSION['otp_expiry'] = time() + 300; // 5 minutes expiry time
                $_SESSION['user_email'] = $num['email'];

                // Update OTP and OTP sent time in database
                $otp_sent_at = date('Y-m-d H:i:s');  // Current timestamp
                $update_stmt = mysqli_prepare($con, "UPDATE users SET otp=?, otp_sent_at=? WHERE email=?");
                mysqli_stmt_bind_param($update_stmt, "sss", $otp, $otp_sent_at, $num['email']);
                mysqli_stmt_execute($update_stmt);

                // Send OTP to email
                include("send-otp.php");
                sendOTP($num['email'], $otp);

                header("Location: otp-verification.php");
                exit();
            }
        } else {
            $_SESSION['errmsg'] = "Your email address has not been verified yet. Please check your inbox.";
            header("location:user-login.php");
            exit();
        }
    } else {
        $_SESSION['errmsg'] = "Invalid username or password";
        header("location:user-login.php");
        exit();
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User-Login</title>

    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
    <!-- <link rel="stylesheet" href="assets/css/styles.css"> -->
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
</head>

<body class="login">
    <div class="row">
        <div class="main-login col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
            <div class="logo margin-top-30">
                <a href="../index.php">
                    <h2>MediClinic | Patient Login</h2>
                </a>
            </div>

            <?php
            if (isset($_SESSION['status'])) {
            ?>
                <div class="alert alert-success">
                    <h5><?= $_SESSION['status']; ?></h5>
                </div>
            <?php
                unset($_SESSION['status']);
            }
            ?>

            <div class="box-login">
                <form class="form-login" method="post">
                    <fieldset>
                        <legend>
                            Sign in to your MediClinic account
                        </legend>
                        <p>
                            Please enter your Email and Password to log in.<br />
                            <span style="color:red;">
                                <?php 
                                    if (isset($_SESSION['errmsg'])) {
                                        echo $_SESSION['errmsg'];
                                        $_SESSION['errmsg'] = ""; // Clear the session message
                                    }
                                ?>
                            </span>
                        </p>
                        <div class="form-group">
                            <span class="input-icon">
                                <input type="text" class="form-control" name="username" placeholder="Username" required>
                                <i class="fa fa-user"></i>
                            </span>
                        </div>
                        <div class="form-group form-actions">
                            <span class="input-icon">
                                <input type="password" class="form-control password" name="password" placeholder="Password" required>
                                <i class="fa fa-lock"></i>
                            </span><a href="forgot-password.php">Forgot Password ?</a>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary pull-right" name="submit">Login <i class="fa fa-arrow-circle-right"></i></button>
                        </div>
                        <div class="new-account">
                            Don't have an account yet? <a href="registration.php">Create an account</a>
                        </div>
                    </fieldset>
                </form>
                <div class="copyright">
                    <span class="text-bold text-uppercase"> MediClinic</span>.
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>


</html>