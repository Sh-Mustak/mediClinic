<?php
session_start();
error_reporting(0);
include('include/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patientId = $_POST['patientId'];
    $doctorId = intval($_SESSION['id']);
    $bloodPressure = $_POST['bloodPressure'];
    $bloodSugar = $_POST['bloodSugar'];
    $weight = $_POST['weight'];
    $temperature = $_POST['temperature'];
    $medicalPres = $_POST['medicalPres'];

    // Insert treatment details into the tblmedicalhistory table
    $query = "INSERT INTO tblmedicalhistory (PatientID,DoctorID, BloodPressure, BloodSugar, Weight, Temperature, MedicalPres, CreationDate) 
              VALUES ('$patientId', '$doctorId' , '$bloodPressure', '$bloodSugar', '$weight', '$temperature', '$medicalPres', NOW())";

    if (mysqli_query($con, $query)) {
        $_SESSION['msg'] = "Treatment details added successfully!";

        header('location:appointment-history.php');
    } else {
        $_SESSION['msg'] = "Error: " . mysqli_error($con);
    }

    
}
?>
