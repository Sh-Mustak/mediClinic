<?php
session_start();
error_reporting(0);
include('include/config.php');

if (strlen($_SESSION['id'] == 0)) {
    header('location:logout.php');
} else {
    // Handle schedule update
    if (isset($_POST['update_schedule'])) {
        $doctor_id = intval($_POST['doctor_id']);
        $new_schedule = mysqli_real_escape_string($con, $_POST['schedule']);

        $update_query = "UPDATE doctors SET docSchedule = '$new_schedule' WHERE id = $doctor_id";
        if (mysqli_query($con, $update_query)) {
            $_SESSION['msg'] = "Schedule updated successfully!";
        } else {
            $_SESSION['msg'] = "Error updating schedule: " . mysqli_error($con);
        }

        // Redirect to avoid form resubmission on refresh
        header("Location: add_doctor_availability.php?doctor_id=$doctor_id");
        exit();
    }

    // Fetching doctors for dropdown
    $doctors = mysqli_query($con, "SELECT id, doctorName FROM doctors");

    // Fetch schedule for selected doctor
    $current_schedule = "";
    if (isset($_GET['doctor_id'])) {
        $docId = intval($_GET['doctor_id']);
        $result = mysqli_query($con, "SELECT docSchedule FROM doctors WHERE id = $docId");
        if ($row = mysqli_fetch_assoc($result)) {
            $current_schedule = $row['docSchedule'];
        }
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Set Doctor Availability</title>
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
                                <h1 class="mainTitle">Update Doctor Availability</h1>
                            </div>
                        </div>
                    </section>

                    <div class="container-fluid container-fullw bg-white">
                        <h5 class="over-title margin-bottom-15">Update <span class="text-bold">Doctor Schedule</span></h5>
                        <p style="color:green;"><?php echo htmlentities($_SESSION['msg']); ?><?php echo htmlentities($_SESSION['msg'] = ""); ?></p>

                        <!-- Doctor Dropdown -->
                        <form method="get">
                            <div class="form-group">
                                <label for="doctor_id">Select Doctor</label>
                                <select name="doctor_id" class="form-control" required onchange="this.form.submit()">
                                    <option value="">Select Doctor</option>
                                    <?php while ($row = mysqli_fetch_array($doctors)) {
                                        $selected = (isset($_GET['doctor_id']) && $_GET['doctor_id'] == $row['id']) ? 'selected' : '';
                                        echo "<option value='{$row['id']}' $selected>{$row['doctorName']}</option>";
                                    } ?>
                                </select>
                            </div>
                        </form>

                        <!-- Show form only if a doctor is selected -->
                        <?php if (isset($_GET['doctor_id'])): ?>
                            <form method="post">
                                <input type="hidden" name="doctor_id" value="<?php echo intval($_GET['doctor_id']); ?>">

                                <div class="form-group">
                                    <label for="schedule">Doctor Schedule</label>
                                    <textarea name="schedule" class="form-control" rows="5" required><?php echo htmlentities($current_schedule); ?></textarea>
                                </div>

                                <button type="submit" name="update_schedule" class="btn btn-primary">Update Schedule</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php include('include/footer.php'); ?>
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
        jQuery(document).ready(function () {
            Main.init();
            FormElements.init();
        });
    </script>
</body>
</html>
<?php } ?>
