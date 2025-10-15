<?php
session_start();
include("include/config.php");

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $verify_query = "SELECT token, email_verified FROM users WHERE token='$token' LIMIT 1";
    $verify_query_run = mysqli_query($con, $verify_query);

    if (mysqli_num_rows($verify_query_run) > 0) {
        $row = mysqli_fetch_array($verify_query_run);
        if ($row['email_verified'] == "0") {
            $clicked_token = $row['token'];
            $update_query = "UPDATE users SET email_verified='1' WHERE token='$clicked_token' LIMIT 1";
            $update_query_run = mysqli_query($con, $update_query);

            if ($update_query_run) {
                $_SESSION['status'] = "Email Verified Successfully. You can now login.";
                header("Location: dashboard.php");
                exit(0);
            } else {
                $_SESSION['status'] = "Verification Failed. Something went wrong.";
                header("Location: user-login.php");
                exit(0);
            }
        } else {
            $_SESSION['status'] = "Email Already Verified. Please Login";
            header("Location: user-login.php");
            exit(0);
        }
    } else {
        $_SESSION['status'] = "This Token does not Exist";
        header("Location: user-login.php");
        exit(0);
    }
} else {
    $_SESSION['status'] = "Not Allowed";
    header("Location: user-login.php");
    exit(0);
}
?>