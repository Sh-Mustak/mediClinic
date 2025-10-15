<?php
session_start();
include('include/config.php');

// Assign an empty value to $_SESSION['login']
$_SESSION['login'] = "";

// Set timezone and get the current date and time
date_default_timezone_set('Asia/Kolkata');
$ldate = date('d-m-Y h:i:s A', time());

// Update logout timestamp in the database
mysqli_query($con, "UPDATE userlog SET logout = '$ldate' WHERE uid = '".$_SESSION['id']."' ORDER BY id DESC LIMIT 1");

// Unset session variables
session_unset();

// Destroy session
session_destroy();

// Set a logout message for the user
$_SESSION['errmsg'] = "You have successfully logged out.";

// Redirect to homepage
header("Location: ../index.php");
exit();  // Ensure no further code is executed
?>
