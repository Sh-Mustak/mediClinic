<?php
include('include/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctorId = $_POST['doctorId'];
    $appointmentDate = $_POST['appointmentDate'];

    // Get the day of the week from the appointment date
    $dayOfWeek = date('l', strtotime($appointmentDate));

    // Fetch availability from the database
    $query = "SELECT * FROM doctor_availability WHERE doctor_id = '$doctorId' AND day = '$dayOfWeek'";
    $result = mysqli_query($con, $query);
    $availableSlots = [];

    while ($row = mysqli_fetch_array($result)) {
        $startTime = strtotime($row['start_time']);
        $endTime = strtotime($row['end_time']);
        $timeSlot = $startTime;

        while ($timeSlot <= $endTime) {
            $timeFormatted = date('H:i', $timeSlot);

            // Check if the slot is already booked
            $checkBooking = mysqli_query($con, "SELECT * FROM appointment WHERE doctorId = '$doctorId' AND appointmentDate = '$appointmentDate' AND appointmentTime = '$timeFormatted'");
            $isAvailable = mysqli_num_rows($checkBooking) == 0;

            // Add slot with availability status
            $availableSlots[] = [
                'time' => $timeFormatted,
                'available' => $isAvailable
            ];

            $timeSlot += 3600; // Increment by 1 hour
        }
    }

    echo json_encode($availableSlots);
}
?>
