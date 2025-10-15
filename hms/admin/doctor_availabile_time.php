<?php
session_start();
error_reporting(0);
include('include/config.php');

if (strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
    exit;
}

// Handle AJAX-like requests inside same file
if (isset($_GET['getDoctorsBySpec'])) {
    $spec = $_GET['getDoctorsBySpec'];
    $result = mysqli_query($con, "SELECT id, doctorName, docFees FROM doctors WHERE specilization = '$spec'");
    $doctors = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $doctors[] = $row;
    }
    echo json_encode($doctors);
    exit;
}

if (isset($_GET['getAvailability']) && isset($_GET['doctor_id'])) {
    $doctorId = $_GET['doctor_id'];
    $result = mysqli_query($con, "SELECT * FROM doctor_availability WHERE doctor_id = '$doctorId'");
    ob_start();
    echo '<ul>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<li>' . $row['day'] . ': ' . $row['start_time'] . ' - ' . $row['end_time'] . '</li>';
    }
    echo '</ul>';
    echo ob_get_clean();
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style2.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Book Appointment</h2>
        <form role="form" name="book" method="post">
            <!-- Specialization Dropdown -->
            <div class="form-group">
                <label for="Doctorspecialization">Doctor Specialization</label>
                <select name="Doctorspecialization" class="form-control" id="specialization" required>
                    <option value="">Select Specialization</option>
                    <?php
                    $ret = mysqli_query($con, "SELECT DISTINCT specilization FROM doctors");
                    while ($row = mysqli_fetch_array($ret)) {
                        echo '<option value="' . htmlentities($row['specilization']) . '">' . htmlentities($row['specilization']) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <!-- Doctor Dropdown -->
            <div class="form-group">
                <label for="doctor">Doctors</label>
                <select name="doctor" class="form-control" id="doctorSelect" required>
                    <option value="">Select Doctor</option>
                </select>
            </div>

            <!-- Fees -->
            <div class="form-group">
                <label for="consultancyfees">Consultancy Fees</label>
                <input type="text" class="form-control" id="fees" name="fees" readonly>
            </div>

            <!-- Available Time Slots -->
            <label>Available Time Slots</label>
            <div id="slots_container"></div>

            <!-- Appointment Date -->
            <div class="form-group">
                <label>Date</label>
                <input type="date" id="appointment_date" name="appdate" class="form-control" required>
            </div>

            <button type="submit" name="submit" id="submit_button" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <!-- jQuery + Bootstrap JS -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>

    <script>
        document.getElementById('specialization').addEventListener('change', function () {
            const spec = this.value;
            fetch('?getDoctorsBySpec=' + encodeURIComponent(spec))
                .then(response => response.json())
                .then(data => {
                    const doctorSelect = document.getElementById('doctorSelect');
                    doctorSelect.innerHTML = '<option value="">Select Doctor</option>';
                    data.forEach(doc => {
                        doctorSelect.innerHTML += `<option value="${doc.id}" data-fee="${doc.docFees}">${doc.doctorName}</option>`;
                    });
                    document.getElementById('fees').value = '';
                    document.getElementById('slots_container').innerHTML = '';
                    document.getElementById('submit_button').disabled = true;
                });
        });

        document.getElementById('doctorSelect').addEventListener('change', function () {
            const doctorId = this.value;
            const selected = this.options[this.selectedIndex];
            document.getElementById('fees').value = selected.getAttribute('data-fee');

            // Fetch slots
            fetch('?getAvailability=1&doctor_id=' + doctorId)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('slots_container').innerHTML = html;
                    document.getElementById('submit_button').disabled = false;
                });
        });
    </script>
</body>
</html>
