<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require __DIR__ . '/../vendor/phpmailer/phpmailer/src/SMTP.php';
require __DIR__ . '/../vendor/phpmailer/phpmailer/src/Exception.php';

function sendDoctorOTP($email, $otp) {
    global $con;

    // Store OTP in the doctors table
    $otp_sent_at = date('Y-m-d H:i:s');
    $update_stmt = mysqli_prepare($con, "UPDATE doctors SET otp=?, otp_sent_at=? WHERE docEmail=?");
    mysqli_stmt_bind_param($update_stmt, "sss", $otp, $otp_sent_at, $email);
    mysqli_stmt_execute($update_stmt);

    // Send the OTP via email
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = "smartclinicbd@gmail.com";
        $mail->Password   = "zaxsxhadtohpgvhl"; // Consider storing this securely!
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('smartclinicbd@gmail.com', 'HMS OTP');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'MediClinic Doctor Portal: Your Login OTP';
$mail->Body = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>MediClinic Doctor OTP</title>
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
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 5px;
        }
        .otp-container {
            background-color: #f7f9fc;
            border-radius: 6px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
            border-left: 4px solid #0066cc;
        }
        .otp-code {
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 5px;
            color: #0066cc;
        }
        .expiry-note {
            font-size: 14px;
            color: #e74c3c;
            margin-top: 10px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
            font-size: 12px;
            color: #777777;
            text-align: center;
        }
        .security-tip {
            background-color: #fffaed;
            border-radius: 6px;
            padding: 15px;
            font-size: 13px;
            margin-top: 20px;
            border-left: 4px solid #f1c40f;
        }
    </style>
</head>
<body>
    <div class='email-container'>
        <div class='header'>
            <div class='logo'>MediClinic</div>
            <div>Doctor Portal Authentication</div>
        </div>
        
        <p>Dear Doctor,</p>
        
        <p>You have requested to log in to the MediClinic Doctor Portal. To complete the authentication process, please use the following One-Time Password:</p>
        
        <div class='otp-container'>
            <div class='otp-code'>$otp</div>
            <div class='expiry-note'>This code will expire in 5 minutes</div>
        </div>
        
        <p>Enter this code on the login screen to access your account.</p>
        
        <div class='security-tip'>
            <strong>Security Tip:</strong> We will never ask for your OTP via phone or email. Do not share this code with anyone, including MediClinic staff.
        </div>
        
        <p>If you did not request this OTP, please disregard this email and contact our IT department immediately.</p>
        
        <div class='footer'>
            <p>&copy; 2025 MediClinic. All rights reserved.</p>
            <p>Support: support@mediclinic.com | (123) 456-7890</p>
        </div>
    </div>
</body>
</html>
";

        $mail->send();
        $_SESSION['status'] = "OTP has been sent to your email.";
    } catch (Exception $e) {
        $_SESSION['status'] = "OTP sending failed. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
