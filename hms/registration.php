<?php
session_start();
include("include/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendmail_verify($fname, $email, $token)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->SMTPAuth = true;
        $mail->Host = "smtp.gmail.com";
        $mail->Username = "smartclinicbd@gmail.com";
        $mail->Password = "zaxsxhadtohpgvhl";
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;

        $mail->setFrom("smartclinicbd@gmail.com", "MediClinic");
        $mail->addAddress($email);
        $mail->addReplyTo($email, $fname);
        $mail->isHTML(true);
        $mail->Subject = "Email Verification from MediClinic";

        $email_template = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Email Verification - MediClinic</title>
            <style>
                body {
                    font-family: 'Helvetica Neue', Arial, sans-serif;
                    line-height: 1.6;
                    color: #333333;
                    max-width: 600px;
                    margin: 0 auto;
                    padding: 20px;
                }
                .email-container {
                    border: 1px solid #e0e0e0;
                    border-radius: 5px;
                    padding: 25px;
                    background-color: #ffffff;
                }
                .header {
                    text-align: center;
                    margin-bottom: 20px;
                    padding-bottom: 20px;
                    border-bottom: 1px solid #f0f0f0;
                }
                .logo {
                    font-size: 24px;
                    font-weight: bold;
                    color: #0066cc;
                }
                .greeting {
                    font-weight: bold;
                    font-size: 18px;
                    margin-top: 25px;
                }
                .btn-verify {
                    display: inline-block;
                    background-color: #0066cc;
                    color: white !important;
                    text-decoration: none;
                    padding: 12px 25px;
                    border-radius: 4px;
                    font-weight: bold;
                    margin: 25px 0;
                    text-align: center;
                }
                .footer {
                    margin-top: 30px;
                    padding-top: 20px;
                    border-top: 1px solid #f0f0f0;
                    font-size: 12px;
                    color: #777777;
                    text-align: center;
                }
                .help-text {
                    font-size: 14px;
                    color: #666666;
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'>
                    <div class='logo'>MediClinic</div>
                </div>
                
                <p class='greeting'>Hello, <strong>$fname</strong>!</p>
                
                <p>Thank you for registering with MediClinic. We're excited to have you join our healthcare community.</p>
                
                <p>To complete your registration and access our services, please verify your email address:</p>
                
                <div style='text-align: center;'>
                    <a href='http://localhost/mediclinic/hms/verify-email.php?token=$token' class='btn-verify'>Verify Email Address</a>
                </div>
                
                <p class='help-text'>If the button above doesn't work, you can copy and paste the following link into your browser:</p>
                <p style='word-break: break-all; font-size: 13px;'>
                    <a href='http://localhost/mediclinic/hms/verify-email.php?token=$token'>http://localhost/mediclinic/hms/verify-email.php?token=$token</a>
                </p>
                
                <p>This verification link will expire in 24 hours for security reasons.</p>
                
                <p>If you did not create an account with MediClinic, please disregard this email.</p>
                
                <div class='footer'>
                    <p>&copy; 2025 MediClinic. All rights reserved.</p>
                    <p>Our address: 123 Healthcare Avenue, Medical District</p>
                </div>
            </div>
        </body>
        </html>
        ";

        $mail->Body = $email_template;
        $mail->send();

    } catch (Exception $e) {
        $_SESSION['errmsg'] = "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
        $_SESSION['show_alert'] = true;
        header("Location: registration.php");
        exit;
    }
}


if (isset($_POST['submit'])) {
    // Get form input
    $fname = trim($_POST['full_name']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['city']);
    $gender = $_POST['gender'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_again = $_POST['password_again'];

    $error = false;
    $error_message = "";

    // 1. Validate required fields are not empty
    if (empty($fname) || empty($address) || empty($phone) || empty($gender) || empty($email) || empty($password) || empty($password_again)) {
        $error = true;
        $error_message .= "All fields are required.<br>";
    }

    // 2. Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = true;
        $error_message .= "Invalid email format.<br>";
    } elseif (strpos($email, '@gmail.com') === false) {
        $error = true;
        $error_message .= "Please use a valid @gmail.com email address.<br>";
    }

    // 3. Check if email already exists
    $check_email_stmt = $con->prepare("SELECT email FROM users WHERE email = ?");
    $check_email_stmt->bind_param("s", $email);
    $check_email_stmt->execute();
    $check_email_stmt->store_result();
    if ($check_email_stmt->num_rows > 0) {
        $error = true;
        $error_message .= "This email address is already registered.<br>";
    }
    $check_email_stmt->close();

    // 4. Validate password strength
    if (strlen($password) < 8 || !preg_match("/[A-Za-z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $error = true;
        $error_message .= "Password must be at least 8 characters long and contain both letters and numbers.<br>";
    }

    // 5. Validate password match
    if ($password !== $password_again) {
        $error = true;
        $error_message .= "Passwords do not match.<br>";
    }

    // 6. Validate phone number
    if (!preg_match("/^01\d{8,9}$/", $phone)) {
        $error = true;
        $error_message .= "Invalid phone number. It should start with 01 and have 10 or 11 digits.<br>";
    }

    if ($error) {
        $_SESSION['errmsg'] = $error_message;
        $_SESSION['show_alert'] = true;
        
        // Store form values in session
        $_SESSION['form_data'] = [
            'full_name' => $fname,
            'address' => $address,
            'phone' => $phone,
            'gender' => $gender,
            'email' => $email
            // Don't store passwords for security
        ];
        
        header("Location: registration.php");
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Generate verification token
    $token = bin2hex(random_bytes(50));

    // Store user info
    $stmt = $con->prepare("INSERT INTO users (fullname, address, phone, gender, email, password, token) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $fname, $address, $phone, $gender, $email, $hashed_password, $token);

    if ($stmt->execute()) {
        sendmail_verify($fname, $email, $token);
        $_SESSION['status'] = "Registration Successful! Please verify your email address.";
        $_SESSION['show_alert'] = true;
        // Clear form data after successful submission
        unset($_SESSION['form_data']);
        header("Location: registration.php");
        exit;
    } else {
        $_SESSION['errmsg'] = "Registration failed. Try again later.";
        $_SESSION['show_alert'] = true;
        header("Location: registration.php");
        exit;
    }

    $stmt->close();
    $con->close();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title>User Registration</title>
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
                    <h2>MediClinic | Patient Registration</h2>
                </a>
            </div>

            <?php
            // Only show alerts if they exist AND should be shown (after form submission)
            if (isset($_SESSION['status']) && isset($_SESSION['show_alert'])) {
                echo "<div class='alert alert-success' id='success-alert'>" . $_SESSION['status'] . "</div>";
                unset($_SESSION['status']);
                unset($_SESSION['show_alert']);
            }

            if (isset($_SESSION['errmsg']) && isset($_SESSION['show_alert'])) {
                echo "<div class='alert alert-danger' id='error-alert'>" . $_SESSION['errmsg'] . "</div>";
                unset($_SESSION['errmsg']);
                unset($_SESSION['show_alert']);
            }
            ?>

            <div class="box-register">
                <form name="registration" id="registration" method="post">
                    <fieldset>
                        <p>Enter your personal details below:</p>
                        <div class="form-group">
                            <input type="text" class="form-control" name="full_name" placeholder="Full Name (Required)" 
                                value="<?php echo isset($_SESSION['form_data']['full_name']) ? htmlspecialchars($_SESSION['form_data']['full_name']) : ''; ?>" 
                                required>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="address" placeholder="Address (Required)" 
                                value="<?php echo isset($_SESSION['form_data']['address']) ? htmlspecialchars($_SESSION['form_data']['address']) : ''; ?>" 
                                required>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="city" placeholder="Phone (01XXXXXXXX, 10-11 digits)" 
                                value="<?php echo isset($_SESSION['form_data']['phone']) ? htmlspecialchars($_SESSION['form_data']['phone']) : ''; ?>" 
                                required>
                        </div>
                        <div class="form-group">
                            <label class="block">Gender</label>
                            <div class="clip-radio radio-primary">
                                <input type="radio" id="rg-female" name="gender" value="female" 
                                    <?php echo (!isset($_SESSION['form_data']['gender']) || $_SESSION['form_data']['gender'] == 'female') ? 'checked' : ''; ?>>
                                <label for="rg-female">Female</label>
                                <input type="radio" id="rg-male" name="gender" value="male" 
                                    <?php echo (isset($_SESSION['form_data']['gender']) && $_SESSION['form_data']['gender'] == 'male') ? 'checked' : ''; ?>>
                                <label for="rg-male">Male</label>
                            </div>
                        </div>
                        <p>Enter your account details below:</p>
                        <div class="form-group">
                            <span class="input-icon">
                                <input type="email" class="form-control" name="email" placeholder="Email (@gmail.com required)" 
                                    value="<?php echo isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : ''; ?>" 
                                    required>
                                <i class="fa fa-envelope"></i>
                            </span>
                        </div>
                        <div class="form-group">
                            <span class="input-icon">
                                <input type="password" class="form-control" name="password" placeholder="Password (8+ chars, letters & numbers)" required>
                                <i class="fa fa-lock"></i>
                            </span>
                        </div>
                        <div class="form-group">
                            <span class="input-icon">
                                <input type="password" class="form-control" name="password_again" placeholder="Confirm Password (Must match)" required>
                                <i class="fa fa-lock"></i>
                            </span>
                        </div>
                        <div class="form-group">
                            <div class="checkbox clip-check check-primary">
                                <input type="checkbox" id="agree" value="agree" checked="true" readonly="true">
                                <label for="agree">I agree</label>
                            </div>
                        </div>
                        <div class="form-actions">
                            <p>Already have an account? <a href="user-login.php">Log-in</a></p>
                            <button type="submit" class="btn btn-primary pull-right" id="submit" name="submit">
                                Submit <i class="fa fa-arrow-circle-right"></i>
                            </button>
                        </div>
                    </fieldset>
                </form>
                <div class="copyright">
                    &copy; <span class="current-year"></span><span class="text-bold text-uppercase"> MediClinic</span>. <span>All rights reserved</span>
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
            
            // Auto hide alerts after 3 seconds
            // if ($("#success-alert").length > 0) {
            //     $("#success-alert").fadeTo(6000, 500).slideUp(500, function(){
            //         $(this).remove();
            //     });
            // }
            
            // if ($("#error-alert").length > 0) {
            //     $("#error-alert").fadeTo(6000, 500).slideUp(500, function(){
            //         $(this).remove();
            //     });
            // }
        });
    </script>
</body>

</html>