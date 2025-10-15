

<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('include/config.php'); // Ensure this file contains your database connection

// Check if patient ID is provided in the URL
if (!isset($_GET['patientId']) || empty($_GET['patientId'])) {
    die("Patient ID is not specified.");
}

// Sanitize patient ID to prevent SQL injection
$patientId = intval($_GET['patientId']);

// Prepare the SQL statement
$query = "SELECT * FROM tblmedicalhistory WHERE PatientID = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $patientId); // Bind the parameter as an integer
$stmt->execute();
$result = $stmt->get_result();

// Check for query execution errors
if (!$result) {
    die("Database query failed: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatment Form</title>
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
                                <h1 class="mainTitle">Treatment Details for Patient ID: <?php echo htmlentities($patientId); ?></h1>
                            </div>
                        </div>
                    </section>
                    
                    <div class="container-fluid container-fullw bg-white">
                        <form method="POST" action="process-treatment.php">
                            <input type="hidden" name="patientId" value="<?php echo htmlentities($patientId); ?>">
                            
                            <div class="form-group">
                                <label for="bloodPressure">Blood Pressure:</label>
                                <input type="text" class="form-control" name="bloodPressure" id="bloodPressure">
                            </div>
                            <div class="form-group">
                                <label for="bloodSugar">Blood Sugar:</label>
                                <input type="text" class="form-control" name="bloodSugar" id="bloodSugar" required>
                            </div>
                            <div class="form-group">
                                <label for="weight">Weight:</label>
                                <input type="text" class="form-control" name="weight" id="weight">
                            </div>
                            <div class="form-group">
                                <label for="temperature">Temperature:</label>
                                <input type="text" class="form-control" name="temperature" id="temperature">
                            </div>
                            <div class="form-group">
                                <label for="medicalPres">Medical Prescription:</label>
                                <textarea class="form-control" name="medicalPres" id="medicalPres"></textarea>
                            </div>

                            <a href="medical-history.php?patientId=<?php echo htmlentities($patientId); ?>" class="btn btn-secondary">View Previous Medical History</a>
                            <button type="submit" class="btn btn-primary">Submit Treatment Details</button>
                        </form>

                        <h2>Previous Medical History</h2>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Blood Pressure</th>
                                    <th>Blood Sugar</th>
                                    <th>Weight</th>
                                    <th>Temperature</th>
                                    <th>Medical Prescription</th>
                                    <th>Creation Date</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                if ($result->num_rows > 0) {
                                    while ($treatment = $result->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?php echo htmlentities($treatment['ID']); ?></td>
                                            <td><?php echo htmlentities($treatment['BloodPressure']); ?></td>
                                            <td><?php echo htmlentities($treatment['BloodSugar']); ?></td>
                                            <td><?php echo htmlentities($treatment['Weight']); ?></td>
                                            <td><?php echo htmlentities($treatment['Temperature']); ?></td>
                                            <td><?php echo htmlentities($treatment['MedicalPres']); ?></td>
                                            <td><?php echo htmlentities($treatment['CreationDate']); ?></td>
                                        </tr>
                                <?php }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>No previous treatments found.</td></tr>";
                                } ?>
                            </tbody>
                        </table>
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
		<!-- end: MAIN JAVASCRIPTS -->
		<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
		<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
		<script src="vendor/autosize/autosize.min.js"></script>
		<script src="vendor/selectFx/classie.js"></script>
		<script src="vendor/selectFx/selectFx.js"></script>
		<script src="vendor/select2/select2.min.js"></script>
		<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
		<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
		<!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<!-- start: CLIP-TWO JAVASCRIPTS -->
		<script src="assets/js/main.js"></script>
		<!-- start: JavaScript Event Handlers for this page -->
		<script src="assets/js/form-elements.js"></script>
</body>
</html>
