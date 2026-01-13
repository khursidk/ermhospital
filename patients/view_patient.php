<?php
require_once '../config/database.php'; // Your existing config file

if (!is_logged_in()) {
    redirect('login.php');
}


if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('patients_list.php');
}

$id = clean_input($_GET['id']);

// Fetch patient details
$query = "SELECT * FROM patients WHERE id = '$id' AND status != 'Deleted'";
$result = mysqli_query($conn, $query);
$patient = mysqli_fetch_assoc($result);

if (!$patient) {
    echo "Patient not found or has been deleted.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Patient - <?php echo $patient['name']; ?> - HighTech Medical</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .patient-header {
            background: #007bff;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .uhid-badge {
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 18px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .info-section h3 {
            color: #007bff;
            margin-top: 0;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 10px;
        }
        .info-row {
            display: flex;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .info-label {
            font-weight: bold;
            width: 180px;
            color: #495057;
        }
        .info-value {
            flex: 1;
            color: #212529;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        .action-buttons {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin: 0 5px;
        }
        .btn-edit {
            background: #28a745;
            color: white;
        }
        .btn-edit:hover {
            background: #218838;
        }
        .btn-back {
            background: #6c757d;
            color: white;
        }
        .btn-back:hover {
            background: #5a6268;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .registration-date {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="patient-header">
            <div>
                <h2 style="margin: 0;">Patient Details</h2>
                <p style="margin: 5px 0 0 0; font-size: 14px;">ID: <?php echo $patient['id']; ?></p>
            </div>
            <div class="uhid-badge"><?php echo $patient['uhid']; ?></div>
        </div>

        <div class="info-grid">
            <!-- Personal Information -->
            <div class="info-section">
                <h3>Personal Information</h3>
                <div class="info-row">
                    <div class="info-label">Full Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($patient['name']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Father's Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($patient['father_name'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Date of Birth:</div>
                    <div class="info-value"><?php echo date('d-m-Y', strtotime($patient['dob'])); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Gender:</div>
                    <div class="info-value"><?php echo $patient['gender']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status:</div>
                    <div class="info-value">
                        <span class="status-badge status-<?php echo strtolower($patient['status']); ?>">
                            <?php echo $patient['status']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="info-section">
                <h3>Contact Information</h3>
                <div class="info-row">
                    <div class="info-label">Mobile Number:</div>
                    <div class="info-value"><?php echo $patient['mobile_number']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Address:</div>
                    <div class="info-value">
                        <?php 
                        echo htmlspecialchars($patient['address'] ?? 'Not provided');
                        if (!empty($patient['pin_code'])) {
                            echo '<br>PIN: ' . $patient['pin_code'];
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Identification Documents -->
            <div class="info-section">
                <h3>Identification Documents</h3>
                <div class="info-row">
                    <div class="info-label">Aadhar Number:</div>
                    <div class="info-value"><?php echo $patient['aadhar_number']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">PAN Number:</div>
                    <div class="info-value"><?php echo htmlspecialchars($patient['pan_number'] ?? 'Not provided'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">ABHA Number:</div>
                    <div class="info-value"><?php echo htmlspecialchars($patient['abha_number'] ?? 'Not provided'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Ration Card:</div>
                    <div class="info-value"><?php echo htmlspecialchars($patient['ration_card'] ?? 'Not provided'); ?></div>
                </div>
            </div>
        </div>

        <div class="registration-date">
            Registered on: <?php echo date('d-m-Y h:i A', strtotime($patient['registration_date'])); ?>
        </div>

        <div class="action-buttons">
            <a href="edit_patient.php?id=<?php echo $patient['id']; ?>" class="btn btn-edit">Edit Patient</a>
            <a href="patientlist.php" class="btn btn-back">Back to List</a>
            
            <?php if ($patient['status'] == 'Active'): ?>
                <button onclick="confirmDeactivate()" class="btn btn-delete">Deactivate</button>
            <?php elseif ($patient['status'] == 'Inactive'): ?>
                <button onclick="confirmActivate()" class="btn btn-edit">Activate</button>
            <?php endif; ?>
            
            <a href="print_patient.php?id=<?php echo $patient['id']; ?>" target="_blank" class="btn" style="background: #17a2b8;">Print</a>
        </div>
    </div>

    <script>
        function confirmDeactivate() {
            if (confirm('Are you sure you want to deactivate this patient? This will prevent new visits.')) {
                window.location.href = 'update_status.php?id=<?php echo $patient['id']; ?>&status=Inactive';
            }
        }
        
        function confirmActivate() {
            if (confirm('Activate this patient?')) {
                window.location.href = 'update_status.php?id=<?php echo $patient['id']; ?>&status=Active';
            }
        }
        
        function confirmDelete() {
            if (confirm('WARNING: This will permanently delete the patient record. Are you absolutely sure?')) {
                window.location.href = 'update_status.php?id=<?php echo $patient['id']; ?>&status=Deleted';
            }
        }
    </script>
</body>
</html>