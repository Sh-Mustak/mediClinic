<?php
session_start();
include('include/config.php');

// Only proceed if the user was logged in
if (isset($_SESSION['dlogin']) && isset($_SESSION['id'])) {
    $did = $_SESSION['id'];
    date_default_timezone_set('Asia/Dhaka');
    $ldate = date('d-m-Y h:i:s A', time());

    // Update logout time in the log
    mysqli_query($con, "UPDATE doctorslog SET logout = '$ldate' WHERE uid = '$did' ORDER BY id DESC LIMIT 1");

    // Clear the session
    $_SESSION['dlogin'] = "";
    session_unset();
    session_destroy();

    // Set logout message to display on index.php
    session_start(); // start again to store message
    $_SESSION['errmsg'] = "You have successfully logged out";
} else {
    // User came to logout without logging in
    $_SESSION['errmsg'] = "You were not logged in";
}
?>
<script language="javascript">
document.location = "../../index.php";
</script>
