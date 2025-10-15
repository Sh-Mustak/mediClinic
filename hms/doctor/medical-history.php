<?php
session_start();
include('include/config.php');

$patientId = intval($_GET['patientId']);

// Fetch medical history with doctor information
$query = "
    SELECT mh.*, d.doctorName 
    FROM tblmedicalhistory mh
    JOIN doctors d ON mh.DoctorID = d.id
    WHERE mh.PatientID = ?";
    
$stmt = $con->prepare($query);
$stmt->bind_param("i", $patientId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Medical History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            margin-top: 30px;
            margin-bottom: 50px;
        }
        .page-header {
            background-color: #0d6efd;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .table-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }
        .table thead {
            background-color: #0d6efd;
            color: white;
        }
        .table th {
            font-weight: 500;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.1);
        }
        .no-data {
            text-align: center;
            padding: 30px;
            color: #6c757d;
        }
        .badge-prescription {
            background-color: #198754;
        }
        .btn-back {
            margin-top: 20px;
        }
        .medical-prescription {
            max-width: 300px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header text-center">
            <h2><i class="fas fa-history me-2"></i>Medical History for Patient ID: <?php echo htmlentities($patientId); ?></h2>
        </div>
        
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="align-middle">
                        <tr>
                            <th>#</th>
                            <th>Blood Pressure</th>
                            <th>Blood Sugar</th>
                            <th>Weight</th>
                            <th>Temperature</th>
                            <th>Medical Prescription</th>
                            <th>Doctor</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        <?php 
                        if ($result->num_rows > 0) {
                            while ($treatment = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo htmlentities($treatment['ID']); ?></td>
                                    <td>
                                        <span class="badge bg-primary">
                                            <?php echo htmlentities($treatment['BloodPressure']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <?php echo htmlentities($treatment['BloodSugar']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            <?php echo htmlentities($treatment['Weight']); ?> kg
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">
                                            <?php echo htmlentities($treatment['Temperature']); ?>°C
                                        </span>
                                    </td>
                                    <td class="medical-prescription">
                                        <?php if (!empty($treatment['MedicalPres'])): ?>
                                            <span class="badge badge-prescription rounded-pill">Prescribed</span>
                                            <div class="mt-2"><?php echo nl2br(htmlentities($treatment['MedicalPres'])); ?></div>
                                        <?php else: ?>
                                            <span class="text-muted">None</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?php echo htmlentities($treatment['doctorName']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small><?php echo date('M d, Y', strtotime($treatment['CreationDate'])); ?></small>
                                    </td>
                                </tr>
                        <?php }
                        } else { ?>
                            <tr>
                                <td colspan="8" class="no-data">
                                    <i class="fas fa-clipboard-list fa-3x mb-3"></i>
                                    <h4>No medical history found</h4>
                                    <p class="text-muted">This patient doesn't have any recorded treatments yet.</p>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            
            <div class="text-center">
                <a href="javascript:history.back()" class="btn btn-outline-primary btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Back to Patient
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>