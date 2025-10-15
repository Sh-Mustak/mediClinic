<?php
session_start();
include('include/config.php');
include('include/checklogin.php');
check_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    // Sanitize and validate user input
    $specialization = mysqli_real_escape_string($con, $_POST['Doctorspecialization']);
    $doctorId = mysqli_real_escape_string($con, $_POST['doctor']);
    $userId = $_SESSION['id'];
    $fees = mysqli_real_escape_string($con, $_POST['fees']);
    $appointmentTime = mysqli_real_escape_string($con, $_POST['apptime']);
    $userStatus = 1;
    $doctorStatus = 1;

    // Prepare the SQL statement for inserting appointment
    $stmt = $con->prepare("INSERT INTO appointment (doctorSpecialization, doctorId, userId, consultancyFees, appointmentTime, userStatus, doctorStatus) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        echo "<script>alert('Database error. Please try again later.');</script>";
        exit();
    }
    
    $stmt->bind_param("siiisii", $specialization, $doctorId, $userId, $fees, $appointmentTime, $userStatus, $doctorStatus);

    // Execute the statement and check for success
    if ($stmt->execute()) {
        echo "<script>alert('Your appointment has been successfully booked.');</script>";
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Failed to book appointment. Please try again later.');</script>";
    }

    $stmt->close();
    exit();
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'getDoctors') {
        $specialization = mysqli_real_escape_string($con, $_POST['specialization']);
        $query = "SELECT id, doctorName, docSchedule FROM doctors WHERE specilization = '$specialization'";
        $result = mysqli_query($con, $query);
        if (!$result) {
            echo json_encode(['error' => 'Database error']);
            exit();
        }
        $doctors = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $doctors[] = $row;
        }
        echo json_encode($doctors);
        exit();
    }

    if ($_POST['action'] == 'getFees') {
        $doctorId = mysqli_real_escape_string($con, $_POST['doctorId']);
        $query = "SELECT docFees, docSchedule FROM doctors WHERE id = '$doctorId'";
        $result = mysqli_query($con, $query);
        if (!$result) {
            echo json_encode(['error' => 'Database error']);
            exit();
        }
        $data = mysqli_fetch_assoc($result);
        echo json_encode($data);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>User | Book Appointment</title>
    <link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
    <link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
    <link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
    <link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/plugins.css">
    <link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />
    <script src="vendor/jquery/jquery.min.js"></script>

    <style>
        /* Modern Schedule Styling */
        .schedule-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin: 20px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .schedule-title {
            color: #3b82f6;
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
        }
        
        .schedule-title:before {
            content: "📅";
            margin-right: 10px;
            font-size: 1.2em;
        }
        
        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .schedule-day {
            background: #f9fafb;
            border-radius: 8px;
            padding: 15px;
            transition: all 0.2s ease;
            border-left: 3px solid;
        }
        
        .schedule-day:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .day-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .day-name {
            font-size: 1.05rem;
        }
        
        .day-status {
            font-size: 0.85rem;
            padding: 3px 8px;
            border-radius: 12px;
        }
        
        .off-day .day-status {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .available-day .day-status {
            background: #dcfce7;
            color: #16a34a;
        }
        
        .time-slots {
            font-size: 0.95rem;
            color: #4b5563;
            line-height: 1.6;
        }
        
        .time-slot {
            display: block;
            padding: 5px 0;
        }
        
        /* Color coding for each day */
        .day-saturday { border-color: #6366f1; }
        .day-sunday { border-color: #8b5cf6; }
        .day-monday { border-color: #ec4899; }
        .day-tuesday { border-color: #f59e0b; }
        .day-wednesday { border-color: #10b981; }
        .day-thursday { border-color: #3b82f6; }
        .day-friday { border-color: #64748b; }
        
        /* Time Input Section */
        .time-input-container {
            margin-top: 20px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        
        .time-input-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: #1e40af;
            font-size: 1.1rem;
        }
        
        .time-input-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .time-input-group label {
            min-width: 100px;
            margin-right: 10px;
            font-weight: 500;
            color: #374151;
        }
        
        .time-input-group input, 
        .time-input-group select {
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            max-width: 150px;
            background: white;
        }
        
        .time-separator {
            margin: 0 10px;
            font-weight: bold;
            color: #6b7280;
        }
        
        .btn-book {
            margin-top: 15px;
            padding: 10px 20px;
            font-weight: 600;
            background: #3b82f6;
            border: none;
            border-radius: 6px;
            transition: all 0.2s;
        }
        
        .btn-book:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        }
    </style>
    <script>
        function getDoctorsAndFees(specialization) {
            $.ajax({
                type: "POST",
                url: "",
                data: { action: 'getDoctors', specialization: specialization },
                success: function(data) {
                    try {
                        const doctors = JSON.parse(data);
                        if (doctors.error) {
                            alert(doctors.error);
                            return;
                        }
                        let options = '<option value="">Select Doctor</option>';
                        doctors.forEach(function(doctor) {
                            options += `<option value="${doctor.id}">${doctor.doctorName}</option>`;
                        });
                        $("#doctor").html(options);
                        $("#fees").html('<option value="">Select Fee</option>');
                        $("#schedule_container").html('');
                        $("#submit_button").prop('disabled', true);
                    } catch (e) {
                        alert("Error processing doctors information");
                    }
                },
                error: function() {
                    alert("Failed to fetch doctors. Please try again.");
                }
            });
        }

        function getFees(doctorId) {
            if (!doctorId) {
                $("#fees").html('<option value="">Select Fee</option>');
                return;
            }
            
            $.ajax({
                type: "POST",
                url: "",
                data: { action: 'getFees', doctorId: doctorId },
                success: function(data) {
                    try {
                        const result = JSON.parse(data);
                        if (result.error) {
                            alert(result.error);
                        } else {
                            $("#fees").html(`<option value="${result.docFees}">${result.docFees}</option>`);
                            displayDoctorSchedule(result.docSchedule);
                            $("#submit_button").prop('disabled', false);
                        }
                    } catch (e) {
                        alert("Error processing fees information");
                    }
                },
                error: function() {
                    alert("Failed to fetch fees. Please try again.");
                }
            });
        }

        function displayDoctorSchedule(scheduleText) {
            const scheduleContainer = $("#schedule_container");
            scheduleContainer.html('');
            
            if (!scheduleText || scheduleText.trim() === '') {
                scheduleContainer.html('<div class="alert alert-info">No schedule information available for this doctor.</div>');
                return;
            }
            
            // Create a nice schedule display
            let scheduleHTML = `
                <div class="schedule-container">
                    <div class="schedule-title">Doctor's Weekly Schedule</div>
                    <div class="schedule-grid">
            `;
            
            // Split the schedule by lines
            const scheduleLines = scheduleText.split('\n');
            const dayColors = {
                'Saturday': 'day-saturday',
                'Sunday': 'day-sunday',
                'Monday': 'day-monday',
                'Tuesday': 'day-tuesday',
                'Wednesday': 'day-wednesday',
                'Thursday': 'day-thursday',
                'Friday': 'day-friday'
            };
            
            scheduleLines.forEach(line => {
                line = line.trim();
                if (line) {
                    // Check if line contains a day name
                    const dayMatch = line.match(/^(Saturday|Sunday|Monday|Tuesday|Wednesday|Thursday|Friday)/i);
                    if (dayMatch) {
                        const dayName = dayMatch[0];
                        const timeInfo = line.substring(dayName.length).trim();
                        const dayClass = dayColors[dayName] || '';
                        
                        if (timeInfo.toLowerCase() === 'off') {
                            scheduleHTML += `
                                <div class="schedule-day ${dayClass} off-day">
                                    <div class="day-header">
                                        <span class="day-name">${dayName}</span>
                                        <span class="day-status">Day Off</span>
                                    </div>
                                    <div class="time-slots">
                                        <span class="time-slot">Not available</span>
                                    </div>
                                </div>
                            `;
                        } else {
                            // Split multiple time slots
                            const timeSlots = timeInfo.split(',');
                            let slotsHTML = '';
                            
                            timeSlots.forEach(slot => {
                                slotsHTML += `<span class="time-slot">${slot.trim()}</span>`;
                            });
                            
                            scheduleHTML += `
                                <div class="schedule-day ${dayClass} available-day">
                                    <div class="day-header">
                                        <span class="day-name">${dayName}</span>
                                        <span class="day-status">Available</span>
                                    </div>
                                    <div class="time-slots">
                                        ${slotsHTML}
                                    </div>
                                </div>
                            `;
                        }
                    }
                }
            });
            
            // Close the grid container
            scheduleHTML += `
                    </div>
                </div>
                
                <div class="time-input-container">
                    <div class="time-input-title">Enter Your Preferred Appointment Time</div>
                    <div class="time-input-group">
                        <label for="app_day">Day:</label>
                        <select id="app_day" class="form-control">
                            <option value="Saturday">Saturday</option>
                            <option value="Sunday">Sunday</option>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                        </select>
                    </div>
                    <div class="time-input-group">
                        <label for="start_time">Time:</label>
                        <input type="time" id="start_time" class="form-control">
                        <span class="time-separator">to</span>
                        <input type="time" id="end_time" class="form-control">
                    </div>
                    <button type="button" class="btn btn-primary btn-book" onclick="setAppointmentTime()">Confirm Time</button>
                </div>
            `;
            
            scheduleContainer.html(scheduleHTML);
        }

        function setAppointmentTime() {
            const day = $("#app_day").val();
            const startTime = $("#start_time").val();
            const endTime = $("#end_time").val();
            
            if (!startTime || !endTime) {
                alert("Please select both start and end times");
                return;
            }
            
            // Format the time for database storage
            const formattedTime = `${day}: ${formatTimeForDisplay(startTime)} - ${formatTimeForDisplay(endTime)}`;
            $("input[name='apptime']").val(formattedTime);
            
            alert(`Appointment time set: ${formattedTime}`);
        }

        function formatTimeForDisplay(timeString) {
            const time = new Date('1970-01-01T' + timeString + ':00');
            return time.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }
    </script>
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
                                <h1 class="mainTitle">User | Book Appointment</h1>
                            </div>
                            <ol class="breadcrumb">
                                <li><span>User</span></li>
                                <li class="active"><span>Book Appointment</span></li>
                            </ol>
                        </div>
                    </section>

                    <div class="container-fluid bg-white">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel panel-white">
                                    <div class="panel-heading">
                                        <h5 class="panel-title">Book Appointment</h5>
                                    </div>
                                    <div class="panel-body">
                                        <form method="post">
                                            <div class="form-group">
                                                <label for="Doctorspecialization">Doctor Specialization</label>
                                                <select name="Doctorspecialization" class="form-control" onchange="getDoctorsAndFees(this.value);" required>
                                                    <option value="">Select Specialization</option>
                                                    <?php
                                                    $ret = mysqli_query($con, "SELECT * FROM doctorspecilization");
                                                    while ($row = mysqli_fetch_array($ret)) {
                                                        echo '<option value="' . htmlentities($row['specilization']) . '">' . htmlentities($row['specilization']) . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="doctor">Doctors</label>
                                                <select name="doctor" class="form-control" id="doctor" onchange="getFees(this.value);" required>
                                                    <option value="">Select Doctor</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="fees">Consultancy Fees</label>
                                                <select name="fees" class="form-control" id="fees" readonly>
                                                    <option value="">Select Fee</option>
                                                </select>
                                            </div>

                                            <div id="schedule_container"></div>
                                            <input type="hidden" name="apptime" value="" required>

                                            <button type="submit" name="submit" id="submit_button" class="btn btn-o btn-primary" disabled>Book Appointment</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include('include/footer.php'); ?>
    </div>

    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="vendor/modernizr/modernizr.js"></script>
    <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
    <script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="vendor/switchery/switchery.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        jQuery(document).ready(function () {
            Main.init();
        });
    </script>
</body>
</html>