<?php
session_start();
include("include/config.php");

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $verify_query = "SELECT verification_token, is_verified FROM doctors WHERE verification_token='$token' LIMIT 1";
    $verify_query_run = mysqli_query($con, $verify_query);

    if (mysqli_num_rows($verify_query_run) > 0) {
        $row = mysqli_fetch_array($verify_query_run);
        if ($row['is_verified'] == 0) {
            $clicked_token = $row['verification_token'];
            $update_query = "UPDATE doctors SET is_verified=1 WHERE verification_token='$clicked_token' LIMIT 1";
            $update_query_run = mysqli_query($con, $update_query);

            if ($update_query_run) {
                $_SESSION['status'] = "Doctor Email Verified Successfully. They can now log in.";
                header("Location: index.php"); // Redirect to your admin dashboard or a relevant page
                exit(0);
            } else {
                $_SESSION['status'] = "Doctor Email Verification Failed. Something went wrong.";
                header("Location: index.php"); // Redirect back to registration or an error page
                exit(0);
            }
        } else {
            $_SESSION['status'] = "Doctor Email Already Verified.";
            header("Location: index.php"); // Redirect to your admin dashboard or a relevant page
            exit(0);
        }
    } else {
        $_SESSION['status'] = "Invalid Verification Token for Doctor.";
        header("Location: add-doctor.php"); // Redirect back to registration or an error page
        exit(0);
    }
} else {
    $_SESSION['status'] = "Access Denied: No Verification Token Provided for Doctor.";
    header("Location: add-doctor.php"); // Redirect back to registration or an error page
    exit(0);
}
?>