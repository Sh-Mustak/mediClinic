<?php
session_start();
error_reporting(0);
include('include/config.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

if (strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
    exit;
}

function sendmail_verify_doctor($docname, $docemail, $verification_token) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->SMTPAuth = true;
        $mail->Host = "smtp.gmail.com";
        $mail->Username = "smartclinicbd@gmail.com";
        $mail->Password = "zaxsxhadtohpgvhl";
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;

        $mail->setFrom("smartclinicbd@gmail.com", "MediClinic | Admin");
        $mail->addAddress($docemail);
        $mail->isHTML(true);
        $mail->Subject = "Doctor Email Verification - MediClinic";

        $mail->Body = "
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
            border-radius: 8px;
            padding: 30px;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #0066cc;
        }
        .doctor-title {
            color: #006633;
            font-weight: bold;
            margin-top: 5px;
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
            padding: 12px 30px;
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
        .next-steps {
            background-color: #f7f9fc;
            border-radius: 6px;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class='email-container'>
        <div class='header'>
            <div class='logo'>MediClinic</div>
            <div class='doctor-title'>Healthcare Provider Portal</div>
        </div>
        
        <p class='greeting'>Welcome, Dr. $docname!</p>
        
        <p>Thank you for joining MediClinic as a healthcare provider. We're looking forward to working with you.</p>
        
        <p>Please verify your email address to activate your doctor account and gain access to the provider portal:</p>
        
        <div style='text-align: center;'>
            <a href='http://localhost/mediclinic/hms/doctor/verify-doctor-email.php?token=$verification_token' class='btn-verify'>Verify Email Address</a>
        </div>
        
        <div class='next-steps'>
            <strong>What happens next?</strong>
            <ul>
                <li>After verification, you'll have access to your personalized doctor dashboard</li>
                <li>You can manage patient appointments, medical records, and prescriptions</li>
                <li>Set your availability schedule and receive notifications for new appointments</li>
            </ul>
        </div>
        
        <p>If you did not register as a healthcare provider with MediClinic, please disregard this email.</p>
        
        <div class='footer'>
            <p>&copy; 2025 MediClinic. All rights reserved.</p>
            <p>Provider Support: providersupport@mediclinic.com</p>
        </div>
    </div>
</body>
</html>
";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email could not be sent. {$mail->ErrorInfo}");
        return false;
    }
}

// Initialize variables to store alert messages
$alert_message = '';
$alert_type = '';

if (isset($_POST['submit'])) {
    $docspecialization = trim($_POST['Doctorspecialization']);
    $docname = trim($_POST['docname']);
    $docSchedule = trim($_POST['docSchedule']);
    $docfees = trim($_POST['docfees']);
    $doccontactno = trim($_POST['doccontact']);
    $docemail = trim($_POST['docemail']);
    $password = $_POST['npass'];
    $confirm_password = $_POST['cfpass'];
    $about = trim($_POST['about']);
    $error = false;
    $errors = [];

    // Validations
    if (empty($docspecialization)) {
        $error = true;
        $errors[] = "Doctor Specialization is required.";
    }

    if (empty($docname) || !preg_match("/^[a-zA-Z\s]+$/", $docname)) {
        $error = true;
        $errors[] = "Valid doctor name is required (letters only).";
    }
    
    if (empty($docSchedule)) {
        $error = true;
        $errors[] = "Doctor schedule is required.";
    }

    if (empty($docfees) || !preg_match("/^\d+$/", $docfees) || $docfees <= 0) {
        $error = true;
        $errors[] = "Valid doctor fee is required (positive numbers only).";
    }

    if (!preg_match("/^01\d{8,9}$/", $doccontactno)) {
        $error = true;
        $errors[] = "Phone number must start with 01 and contain 10 or 11 digits.";
    }

    if (!filter_var($docemail, FILTER_VALIDATE_EMAIL) || !preg_match("/\.com$/i", $docemail) || preg_match("/gamil\.com$/i", $docemail)) {
        $error = true;
        $errors[] = "Valid email ending in .com is required. Please check for typos.";
    } else {
        $check = mysqli_query($con, "SELECT docEmail FROM doctors WHERE docEmail='$docemail'");
        if (mysqli_num_rows($check) > 0) {
            $error = true;
            $errors[] = "This email is already registered.";
        }
    }

    if (empty($password) || strlen($password) < 6) {
        $error = true;
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm_password) {
        $error = true;
        $errors[] = "Password and Confirm Password do not match.";
    }

    if ($error) {
        $alert_type = 'error';
        $alert_message = implode("<br>", $errors);
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $verification_token = bin2hex(random_bytes(50));

        $insert = mysqli_query($con, "INSERT INTO doctors(
            specilization, doctorName, docSchedule, docFees, contactno,
            docEmail, password, verification_token, is_verified, about
        ) VALUES (
            '$docspecialization', '$docname', '$docSchedule', '$docfees', '$doccontactno',
            '$docemail', '$hashedPassword','$verification_token', 0, '$about'
        )");

        if ($insert) {
            $email_sent = sendmail_verify_doctor($docname, $docemail, $verification_token);
            
            if ($email_sent) {
                $alert_type = 'success';
                $alert_message = 'Doctor added successfully. Verification email sent.';
                $_SESSION['redirect_url'] = 'manage-doctors.php';
            } else {
                $alert_type = 'warning';
                $alert_message = 'Doctor added but verification email could not be sent. Please contact support.';
                $_SESSION['redirect_url'] = 'manage-doctors.php';
            }
        } else {
            $db_error = mysqli_error($con);
            $alert_type = 'error';
            $alert_message = 'Failed to save doctor. ' . $db_error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin | Add Doctor</title>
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
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        .is-invalid {
            border-color: #dc3545 !important;
        }
        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
            display: none;
        }
        .form-group.has-error .invalid-feedback {
            display: block;
        }
        .required-field::after {
            content: " *";
            color: red;
        }
    </style>
    
    <!-- SweetAlert2 JS - Important: Load this before any other scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                                <h1 class="mainTitle">Admin | Add Doctor</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>Admin</span></li>
                                <li class="active"><span>Add Doctor</span></li>
                            </ol>
                        </div>
                    </section>
                    <div class="container-fluid container-fullw bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row margin-top-30">
                                    <div class="col-lg-8 col-md-12">
                                        <div class="panel panel-white">
                                            <div class="panel-heading">
                                                <h5 class="panel-title">Add Doctor</h5>
                                            </div>
                                            <div class="panel-body">
                                                <form role="form" name="adddoc" method="post" onSubmit="return validateForm();">
                                                    <div class="form-group">
                                                        <label for="DoctorSpecialization" class="required-field">Doctor Specialization</label>
                                                        <select name="Doctorspecialization" class="form-control" required>
                                                            <option value="">Select Specialization</option>
                                                            <?php 
                                                            $ret = mysqli_query($con, "select * from doctorspecilization");
                                                            while ($row = mysqli_fetch_array($ret)) { ?>
                                                                <option value="<?php echo htmlentities($row['specilization']); ?>" <?php echo isset($_POST['Doctorspecialization']) && $_POST['Doctorspecialization'] == $row['specilization'] ? 'selected' : ''; ?>>
                                                                    <?php echo htmlentities($row['specilization']); ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                        <div class="invalid-feedback">Please select a specialization</div>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="doctorname" class="required-field">Doctor Name</label>
                                                        <input type="text" name="docname" class="form-control" placeholder="Enter Doctor Name" required value="<?php echo isset($_POST['docname']) ? htmlentities($_POST['docname']) : ''; ?>">
                                                        <div class="invalid-feedback">Please enter a valid doctor name (letters only)</div>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="docSchedule" class="required-field">Doctor Weekly Appointment Schedule</label>
                                                        <textarea name="docSchedule" class="form-control" rows="5" placeholder="e.g.
Saturday – 5-6pm
Sunday – Off
Monday – 10am-1pm, 4pm-6pm
Tuesday – 2pm-5pm
..."><?php echo isset($_POST['docSchedule']) ? htmlentities($_POST['docSchedule']) : ''; ?></textarea>
                                                        <div class="invalid-feedback">Please enter the doctor's weekly schedule</div>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="fess" class="required-field">Consultancy Fees</label>
                                                        <input type="text" name="docfees" class="form-control" placeholder="Enter Consultancy Fees" required value="<?php echo isset($_POST['docfees']) ? htmlentities($_POST['docfees']) : ''; ?>">
                                                        <div class="invalid-feedback">Please enter valid fees (positive numbers only)</div>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="contact" class="required-field">Contact Number</label>
                                                        <input type="text" name="doccontact" class="form-control" placeholder="Enter Contact Number" required value="<?php echo isset($_POST['doccontact']) ? htmlentities($_POST['doccontact']) : ''; ?>">
                                                        <div class="invalid-feedback">Phone must start with 01 and contain 10-11 digits</div>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="email" class="required-field">Email Address</label>
                                                        <input type="email" name="docemail" class="form-control" placeholder="Enter Email Address" required value="<?php echo isset($_POST['docemail']) ? htmlentities($_POST['docemail']) : ''; ?>">
                                                        <div class="invalid-feedback">Please enter a valid email ending with .com</div>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="password" class="required-field">Password</label>
                                                        <input type="password" name="npass" class="form-control" placeholder="Enter Password" required>
                                                        <div class="invalid-feedback">Password must be at least 6 characters</div>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="confirm_password" class="required-field">Confirm Password</label>
                                                        <input type="password" name="cfpass" class="form-control" placeholder="Confirm Password" required>
                                                        <div class="invalid-feedback">Passwords do not match</div>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="about">About Doctor</label>
                                                        <textarea name="about" class="form-control" placeholder="Enter about the doctor" rows="4"><?php echo isset($_POST['about']) ? htmlentities($_POST['about']) : ''; ?></textarea>
                                                    </div>
                                                    
                                                    <button type="submit" name="submit" id="submit" class="btn btn-o btn-primary">Submit</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('include/footer.php'); ?>
        </div>
    </div>
    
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
        function validatePhone(phone) {
            const phoneRegex = /^01\d{8,9}$/;
            return phoneRegex.test(phone);
        }

        function validateEmail(email) {
            const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[cC][oO][mM]$/;
            return emailRegex.test(email);
        }

        function validateForm() {
            // Reset previous errors
            $('.form-group').removeClass('has-error');
            $('.invalid-feedback').hide();
            
            let isValid = true;
            const form = document.forms["adddoc"];
            
            // Validate Specialization
            if (!form.Doctorspecialization.value) {
                $(form.Doctorspecialization).closest('.form-group').addClass('has-error');
                $(form.Doctorspecialization).next('.invalid-feedback').show();
                isValid = false;
            }
            
            // Validate Doctor Name
            if (!form.docname.value || !/^[a-zA-Z\s]+$/.test(form.docname.value)) {
                $(form.docname).closest('.form-group').addClass('has-error');
                $(form.docname).next('.invalid-feedback').show();
                isValid = false;
            }
            
            // Validate Schedule
            if (!form.docSchedule.value) {
                $(form.docSchedule).closest('.form-group').addClass('has-error');
                $(form.docSchedule).next('.invalid-feedback').show();
                isValid = false;
            }
            
            // Validate Fees
            if (!form.docfees.value || !/^\d+$/.test(form.docfees.value) || form.docfees.value <= 0) {
                $(form.docfees).closest('.form-group').addClass('has-error');
                $(form.docfees).next('.invalid-feedback').show();
                isValid = false;
            }
            
            // Validate Phone
            if (!validatePhone(form.doccontact.value)) {
                $(form.doccontact).closest('.form-group').addClass('has-error');
                $(form.doccontact).next('.invalid-feedback').show();
                isValid = false;
            }
            
            // Validate Email
            if (!validateEmail(form.docemail.value)) {
                $(form.docemail).closest('.form-group').addClass('has-error');
                $(form.docemail).next('.invalid-feedback').show();
                isValid = false;
            }
            
            // Validate Password
            if (!form.npass.value || form.npass.value.length < 6) {
                $(form.npass).closest('.form-group').addClass('has-error');
                $(form.npass).next('.invalid-feedback').show();
                isValid = false;
            }
            
            // Validate Confirm Password
            if (form.npass.value !== form.cfpass.value) {
                $(form.cfpass).closest('.form-group').addClass('has-error');
                $(form.cfpass).next('.invalid-feedback').show();
                isValid = false;
            }
            
            if (!isValid) {
                // Scroll to first error
                $('html, body').animate({
                    scrollTop: $('.has-error').first().offset().top - 100
                }, 500);
                
                return false;
            }
            
            return true;
        }

        jQuery(document).ready(function() {
            Main.init();
            FormElements.init();
            
            // Real-time validation
            $('input, select, textarea').on('blur', function() {
                const $this = $(this);
                const $formGroup = $this.closest('.form-group');
                
                if (this.name === 'Doctorspecialization') {
                    if (!this.value) {
                        $formGroup.addClass('has-error');
                        $this.next('.invalid-feedback').show();
                    } else {
                        $formGroup.removeClass('has-error');
                        $this.next('.invalid-feedback').hide();
                    }
                }
                
                if (this.name === 'docname') {
                    if (!this.value || !/^[a-zA-Z\s]+$/.test(this.value)) {
                        $formGroup.addClass('has-error');
                        $this.next('.invalid-feedback').show();
                    } else {
                        $formGroup.removeClass('has-error');
                        $this.next('.invalid-feedback').hide();
                    }
                }
                
                if (this.name === 'docSchedule') {
                    if (!this.value) {
                        $formGroup.addClass('has-error');
                        $this.next('.invalid-feedback').show();
                    } else {
                        $formGroup.removeClass('has-error');
                        $this.next('.invalid-feedback').hide();
                    }
                }
                
                if (this.name === 'docfees') {
                    if (!this.value || !/^\d+$/.test(this.value) || this.value <= 0) {
                        $formGroup.addClass('has-error');
                        $this.next('.invalid-feedback').show();
                    } else {
                        $formGroup.removeClass('has-error');
                        $this.next('.invalid-feedback').hide();
                    }
                }
                
                if (this.name === 'doccontact') {
                    if (!validatePhone(this.value)) {
                        $formGroup.addClass('has-error');
                        $this.next('.invalid-feedback').show();
                    } else {
                        $formGroup.removeClass('has-error');
                        $this.next('.invalid-feedback').hide();
                    }
                }
                
                if (this.name === 'docemail') {
                    if (!validateEmail(this.value)) {
                        $formGroup.addClass('has-error');
                        $this.next('.invalid-feedback').show();
                    } else {
                        $formGroup.removeClass('has-error');
                        $this.next('.invalid-feedback').hide();
                    }
                }
                
                if (this.name === 'npass') {
                    if (!this.value || this.value.length < 6) {
                        $formGroup.addClass('has-error');
                        $this.next('.invalid-feedback').show();
                    } else {
                        $formGroup.removeClass('has-error');
                        $this.next('.invalid-feedback').hide();
                    }
                }
                
                if (this.name === 'cfpass') {
                    if (this.value !== $('[name="npass"]').val()) {
                        $formGroup.addClass('has-error');
                        $this.next('.invalid-feedback').show();
                    } else {
                        $formGroup.removeClass('has-error');
                        $this.next('.invalid-feedback').hide();
                    }
                }
            });
            
            // Display alert if there's a message
            <?php if(!empty($alert_message)): ?>
                Swal.fire({
                    icon: '<?php echo $alert_type; ?>',
                    title: '<?php echo $alert_type == 'success' ? 'Success' : ($alert_type == 'warning' ? 'Warning' : 'Error'); ?>',
                    html: '<?php echo $alert_message; ?>',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    <?php if(isset($_SESSION['redirect_url'])): ?>
                        window.location.href = '<?php echo $_SESSION['redirect_url']; ?>';
                        <?php unset($_SESSION['redirect_url']); ?>
                    <?php endif; ?>
                });
            <?php endif; ?>
        });
    </script>
</body>
</html>