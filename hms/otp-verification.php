<?php
session_start();
include("include/config.php");

// Ensure the user is logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: user-login.php"); // Redirect to login if email is not stored in session
    exit();
}

if (isset($_POST['verify_otp'])) {
    $entered_otp = $_POST['otp'];

    // Get user email from session
    $user_email = $_SESSION['user_email'];
    
    // Fetch the OTP from database
    $query = "SELECT otp FROM users WHERE email = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "s", $user_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        // Get the stored OTP
        $stored_otp = $row['otp'];
        
        // Verify the OTP
        if ($entered_otp == $stored_otp) {
            // Clear OTP sessions if they exist
            if(isset($_SESSION['otp'])) unset($_SESSION['otp']);
            if(isset($_SESSION['otp_expiry'])) unset($_SESSION['otp_expiry']);

            // After successful OTP verification, store additional user information
            $today = date('Y-m-d');
            $now = date('Y-m-d H:i:s');

            // Update OTP verification details in the database
            $update_stmt = mysqli_prepare($con, "UPDATE users SET otp_verified_for_day=?, last_otp_verified=? WHERE email=?");
            mysqli_stmt_bind_param($update_stmt, "sss", $today, $now, $user_email);
            mysqli_stmt_execute($update_stmt);

            // Redirect to the dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['status'] = "Invalid OTP. Try again.";
        }
    } else {
        $_SESSION['status'] = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartClinic - Patient Verification</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/verify-otp.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="verification-container">
            <div class="header">
                <h2>Patient Verification</h2>
                <p>Please enter the OTP sent to your registered email</p>
                <div class="header-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/>
                    </svg>
                </div>
            </div>
            
            <div class="form-content">
                <div class="medical-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M6 0a1 1 0 0 0-1 1v1a1 1 0 0 0-1 1v4h.5a.5.5 0 0 1 0 1H3a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1h-.5a.5.5 0 0 1 0-1H13V3a1 1 0 0 0-1-1V1a1 1 0 0 0-1-1H6Zm2.5 8.25.5.5a.5.5 0 0 1-.5.5h-.384l-.657.977a.5.5 0 0 1-.832-.555L6.293 9H5.5a.5.5 0 0 1 0-1h.837L5.99 7h-.792v-.5H5.5a.5.5 0 0 1 0-1h-.5V5h.986a.5.5 0 0 1 0 1H5.5v1h.706L7.5 8.25Zm2.25.5a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1Zm1 0a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1Z"/>
                    </svg>
                </div>
                
                <?php if (isset($_SESSION['status'])): ?>
                    <div class="alert alert-warning"><?= $_SESSION['status']; unset($_SESSION['status']); ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="otp">One-Time Password</label>
                        <div class="otp-input-container">
                            <input type="text" class="otp-input" maxlength="1" id="otp1" autofocus>
                            <input type="text" class="otp-input" maxlength="1" id="otp2">
                            <input type="text" class="otp-input" maxlength="1" id="otp3">
                            <input type="text" class="otp-input" maxlength="1" id="otp4">
                            <input type="text" class="otp-input" maxlength="1" id="otp5">
                            <input type="text" class="otp-input" maxlength="1" id="otp6">
                        </div>
                        <input type="hidden" name="otp" id="otpFull">
                    </div>
                    
                    <button type="submit" name="verify_otp" class="btn btn-primary btn-verify">Verify & Continue</button>
                    <button type="submit" name="resend_otp" class="btn btn-resend">
                        Resend OTP
                    </button>
                    
                    <div class="secure-note">
                        <span class="secure-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                            </svg>
                        </span>
                        This secure verification protects your MediClinic account
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // OTP input handling
        const otpInputs = document.querySelectorAll('.otp-input');
        const otpFull = document.getElementById('otpFull');
        
        otpInputs.forEach((input, index) => {
            // Move to next input after entering a digit
            input.addEventListener('input', (e) => {
                if (e.target.value && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
                
                // Update the hidden field with full OTP
                updateOtpValue();
            });
            
            // Handle backspace
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
        });
        
        function updateOtpValue() {
            otpFull.value = Array.from(otpInputs).map(input => input.value).join('');
        }
    </script>
</body>
</html>