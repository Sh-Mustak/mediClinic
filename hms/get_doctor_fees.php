<?php
include('include/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctorId = $_POST['doctorId'];

    $query = "SELECT consultancyFees FROM doctors WHERE id = '$doctorId'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_array($result);

    echo $row['consultancyFees']; // Return fees as plain text
}
?>
