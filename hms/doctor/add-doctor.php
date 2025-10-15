<?php
session_start();
error_reporting(0);
include('include/config.php');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function sendmail_verify_doctor($docname, $docemail, $verification_token)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->SMTPAuth = true;

        $mail->Host = "smtp.gmail.com"; // Replace with your SMTP host
        $mail->Username = "smartclinicbd@gmail.com"; // Replace with your SMTP username
        $mail->Password = "zaxsxhadtohpgvhl"; // Replace with your SMTP password
        $mail->SMTPSecure = "tls"; // or 'ssl'
        $mail->Port = 587; // or 465

        $mail->setFrom("smartclinicbd@gmail.com", "SMART CLINIC Admin"); // Customize sender
        $mail->addAddress($docemail);
        $mail->addReplyTo($docemail, $docname); // Customize reply-to
        $mail->isHTML(true);
        $mail->Subject = "Email Verification - SMART CLINIC Doctor Registration";

        $email_template = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Doctor Email Verification - MediClinic</title>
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
                .doctor-badge {
                    text-align: center;
                    margin: 15px 0;
                    color: #006633;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'>
                    <div class='logo'>MediClinic</div>
                    <div class='doctor-badge'>Healthcare Professional Portal</div>
                </div>
                
                <p class='greeting'>Dear Dr. <strong>$docname</strong>,</p>
                
                <p>Thank you for joining MediClinic as a healthcare professional. We're pleased to welcome you to our network of medical practitioners.</p>
                
                <p>To complete your registration and gain access to our physician portal, please verify your email address:</p>
                
                <div style='text-align: center;'>
                    <a href='http://localhost/mediclinic/hms/doctor/verify-doctor-email.php?token=$verification_token' class='btn-verify'>Activate Doctor Account</a>
                </div>
                
                <p class='help-text'>If the button above doesn't work, you can copy and paste this link into your browser:</p>
                <p style='word-break: break-all; font-size: 13px;'>
                    <a href='http://localhost/mediclinic/hms/doctor/verify-doctor-email.php?token=$verification_token'>http://localhost/mediclinic/hms/doctor/verify-doctor-email.php?token=$verification_token</a>
                </p>
                
                <p>This verification link will expire in 48 hours for security purposes.</p>
                
                <p>Once verified, you'll have access to patient management, scheduling, and all other doctor-specific features of our platform.</p>
                
                <p>If you did not register as a doctor with MediClinic, please disregard this email and contact our administrative team.</p>
                
                <div class='footer'>
                    <p>&copy; 2025 MediClinic. All rights reserved.</p>
                    <p>Staff Support: support@mediclinic.com | (123) 456-7890</p>
                </div>
            </div>
        </body>
        </html>
        ";
        

        $mail->Body = $email_template;
        $mail->send();

    } catch (Exception $e) {
        $_SESSION['errmsg'] = "Email could not be sent for verification. Mailer Error: {$mail->ErrorInfo}";
        $_SESSION['show_alert'] = true;
        header("Location:add-doctor.php"); // Replace with your actual registration page URL
        exit;
    }
}


if (isset($_POST['submit'])) {
    // Retrieve form data
    $docspecialization = trim($_POST['Doctorspecialization']);
    $docname = trim($_POST['docname']);
    $docSchedule = trim($_POST['docSchedule']);
    // $docaddress = trim($_POST['clinicaddress']);
    $docfees = trim($_POST['docfees']);
    $doccontactno = trim($_POST['doccontact']);
    $docemail = trim($_POST['docemail']);
    $password = $_POST['npass']; // Get plain password
    $confirmPassword = $_POST['cfpass']; // Get confirm plain password
    $about = trim($_POST['about']);

    $error = false;
    $error_message = "";

    // Validation for Doctor Specialization
    if (empty($docspecialization)) {
        $error = true;
        $error_message .= "Doctor Specialization is required.<br>";
    }

    // Validation for Doctor Name
    if (empty($docname)) {
        $error = true;
        $error_message .= "Doctor Name is required.<br>";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $docname)) {
        $error = true;
        $error_message .= "Doctor Name can only contain letters and spaces.<br>";
    }

    // Validation for Clinic Address
    // if (empty($docaddress)) {
    //     $error = true;
    //     $error_message .= "Clinic Address is required.<br>";
    // }

    // Validation for Doctor Fees
    if (empty($docfees)) {
        $error = true;
        $error_message .= "Doctor Consultancy Fees is required.<br>";
    } elseif (!preg_match("/^\d+$/", $docfees) || $docfees <= 0) {
        $error = true;
        $error_message .= "Doctor Consultancy Fees must be a positive number.<br>";
    }

    // Validation for Doctor Contact no
    if (empty($doccontactno)) {
        $error = true;
        $error_message .= "Doctor Contact no is required.<br>";
    } elseif (!preg_match("/^01\d{8,9}$/", $doccontactno)) {
        $error = true;
        $error_message .= "Phone number must start with 01 and contain 10 or 11 digits.<br>";
    }

    // Validation for Doctor Email
    if (empty($docemail)) {
        $error = true;
        $error_message .= "Doctor Email is required.<br>";
    } elseif (!filter_var($docemail, FILTER_VALIDATE_EMAIL)) {
        $error = true;
        $error_message .= "Invalid email format.<br>";
    } elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[cC][oO][mM]$/", $docemail)) {
        $error = true;
        $error_message .= "Email must end with .com.<br>";
    } else {
        // Check if the email already exists in the doctors table
        $checkEmailQuery = mysqli_query($con, "SELECT docEmail FROM doctors WHERE docEmail='$docemail'");
        if (mysqli_num_rows($checkEmailQuery) > 0) {
            $error = true;
            $error_message .= "This email address is already registered as a doctor.<br>";
        } else {
            // Check if the email exists in the doctor_verification table
            $checkVerificationEmailQuery = mysqli_query($con, "SELECT docEmail FROM doctors WHERE docEmail='$docemail'");
            if (mysqli_num_rows($checkVerificationEmailQuery) > 0) {
                $error = true;
                $error_message .= "This email address is awaiting verification.<br>";
            }
        }
    }

    // Validation for Password
    if (empty($password)) {
        $error = true;
        $error_message .= "Password is required.<br>";
    } elseif (strlen($password) < 6) {
        $error = true;
        $error_message .= "Password must be at least 6 characters long.<br>";
    }

    // Validation for Confirm Password
    if (empty($confirmPassword)) {
        $error = true;
        $error_message .= "Confirm Password is required.<br>";
    } elseif ($password !== $confirmPassword) {
        $error = true;
        $error_message .= "Password and Confirm Password do not match!<br>";
    }

    // If no errors, proceed with email verification
    if (!$error) {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Generate verification token
        $verification_token = bin2hex(random_bytes(50));

        // Store doctor info in a temporary table for verification
        $query = mysqli_query($con, "
        INSERT INTO doctors (
            specilization, doctorName, docSchedule, docFees, contactno,
            docEmail, password, verification_token, is_verified, about
        )
        VALUES (
            '$docspecialization', '$docname', '$docSchedule', '$docfees', '$doccontactno',
            '$docemail', '$hashedPassword', '$verification_token', 0, '$about'
        )");
        
    
        if ($query) {
            sendmail_verify_doctor($docname, $docemail, $verification_token);
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Doctor registration successful! Please check their email inbox to verify their account.',
                        icon: 'info'
                    });
                });
            </script>";
            // Do not redirect immediately; wait for email verification
        } else {
            $error = true;
            $error_message .= "Something went wrong while storing data for verification. Please try again later.<br>" . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register Doctor</title>
    <link rel="stylesheet" href="assets/css/login2.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        function validateForm() {
            let error = false;
            let errorMessage = "";

            // Get form values
            const docName = document.forms["adddoc"]["docname"].value.trim();
            const clinicAddress = document.forms["adddoc"]["clinicaddress"].value.trim();
            const docFees = document.forms["adddoc"]["docfees"].value.trim();
            const docContact = document.forms["adddoc"]["doccontact"].value.trim();
            const docEmail = document.forms["adddoc"]["docemail"].value.trim();
            const npass = document.forms["adddoc"]["npass"].value;
            const cfpass = document.forms["adddoc"]["cfpass"].value;

            // Doctor Name validation
            if (!/^[a-zA-Z\s]+$/.test(docName)) {
                error = true;
                errorMessage += "Doctor name must contain only letters and spaces.<br>";
            }

            // Clinic Address validation
            // if (clinicAddress === "") {
            //     error = true;
            //     errorMessage += "Clinic address is required.<br>";
            // }

            // Doctor Fees validation
            if (!/^\d+$/.test(docFees)) {
                error = true;
                errorMessage += "Doctor consultancy fee must be a number.<br>";
            } else if (parseInt(docFees) <= 0) {
                error = true;
                errorMessage += "Doctor consultancy fee must be a positive number.<br>";
            }

            // Doctor Contact validation
            if (!/^01\d{8,9}$/.test(docContact)) {
                error = true;
                errorMessage += "Phone number must start with 01 and contain 10 or 11 digits.<br>";
            }

            // Email validation
            if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[cC][oO][mM]$/.test(docEmail)) {
                error = true;
                errorMessage += "Email must be valid and end with .com<br>";
            }

            // Password match validation
            if (npass !== cfpass) {
                error = true;
                errorMessage += "Passwords do not match.<br>";
            }

            if (error) {
                Swal.fire({
                    title: 'Validation Error',
                    html: errorMessage,
                    icon: 'error'
                });
                return false;
            }

            return true;
        }
    </script>
</head>
<body class="login">
    <div class="row">
        <div class="main-login col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
            <div class="logo margin-top-30">
                <a href="../index.php">
                    <h2>MediClinic | Doctor Registration</h2>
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
            <form name="adddoc" method="post" onsubmit="return validateForm();">
    <div class="form-group">
        <label for="Doctorspecialization">Doctor Specialization</label>
        <select name="Doctorspecialization" class="form-control" required>
            <option value="">Select Specialization</option>
            <?php $ret = mysqli_query($con, "select * from doctorspecilization");
            while ($row = mysqli_fetch_array($ret)) {
            ?>
                <option value="<?php echo htmlentities($row['specilization']); ?>">
                    <?php echo htmlentities($row['specilization']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label for="docname">Doctor Name</label>
        <input type="text" name="docname" class="form-control" placeholder="Enter your full name" required>
    </div>

    <div class="form-group">
        <label>Doctor Weekly Appointment Schedule</label>
        <textarea name="docSchedule" class="form-control" rows="5" placeholder="Example:
Saturday – 5-6pm
Sunday – Off
Monday – 10am-1pm, 4pm-6pm
Tuesday – 2pm-5pm
..."><?php echo htmlentities($data['docSchedule']); ?></textarea>
    </div>

    <div class="form-group">
        <label for="docfees">Doctor Consultancy Fees</label>
        <input type="text" name="docfees" class="form-control" placeholder="Enter fee amount in digits only" required>
    </div>

    <div class="form-group">
        <label for="doccontact">Doctor Contact no</label>
        <input type="text" name="doccontact" class="form-control" placeholder="e.g. 01XXXXXXXXX" required>
    </div>

    <div class="form-group">
        <label for="docemail">Doctor Email</label>
        <input type="email" name="docemail" class="form-control" placeholder="example@email.com" required>
    </div>

    <div class="form-group">
        <label for="npass">Password</label>
        <input type="password" name="npass" class="form-control" placeholder="Enter password" required>
    </div>

    <div class="form-group">
        <label for="cfpass">Confirm Password</label>
        <input type="password" name="cfpass" class="form-control" placeholder="Re-enter password" required>
    </div>

    <div class="form-group">
        <label for="about">About</label>
        <textarea name="about" class="form-control" placeholder="Short bio or description (optional)"></textarea>
    </div>

    <div class="form-actions">
        <p>Already have an account? <a href="index.php">Log-in</a></p>
    </div>

    <button type="submit" name="submit" class="btn btn-o btn-primary" style="margin-bottom: 50px;">
        Register
    </button>
</form>
<div class="copyright">
    &copy; <span class="current-year"></span><span class="text-bold text-uppercase"> MediClinic</span>. <span>All rights reserved</span>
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