<?php
require_once '../config/database.php'; 

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Patient ID required");
}

$id = clean_input($_GET['id']);

$query = "SELECT * FROM patients WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$patient = mysqli_fetch_assoc($result);

if (!$patient) {
    die("Patient not found");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Summary - <?php echo $patient['name']; ?></title>
    <style>
        @media print {
            .no-print { display: none; }
            body { font-size: 12pt; }
        }
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .hospital-name {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
        .uhid {
            font-size: 18px;
            font-weight: bold;
            background: #f0f0f0;
            padding: 5px;
            display: inline-block;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            background: #007bff;
            color: white;
            padding: 5px 10px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        .label {
            width: 150px;
            font-weight: bold;
        }
        .value {
            flex: 1;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-style: italic;
            color: #666;
        }
        .print-btn {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="print-btn no-print">
        <button onclick="window.print()">Print</button>
        <button onclick="window.close()">Close</button>
    </div>
    
    <div class="header">
        <div class="hospital-name">HighTech Medical Hospital</div>
        <div>123 Medical Street, Healthcare City</div>
        <div>Phone: 1800-123-456 | Email: info@hmh.com</div>
        <div style="margin-top: 15px;">
            <span class="uhid">UHID: <?php echo $patient['uhid']; ?></span>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Patient Information</div>
        <div class="info-row">
            <div class="label">Full Name:</div>
            <div class="value"><?php echo $patient['name']; ?></div>
        </div>
        <div class="info-row">
            <div class="label">Father's Name:</div>
            <div class="value"><?php echo $patient['father_name'] ?? 'N/A'; ?></div>
        </div>
        <div class="info-row">
            <div class="label">Date of Birth:</div>
            <div class="value"><?php echo date('d-m-Y', strtotime($patient['dob'])); ?></div>
        </div>
        <div class="info-row">
            <div class="label">Gender:</div>
            <div class="value"><?php echo $patient['gender']; ?></div>
        </div>
        <div class="info-row">
            <div class="label">Mobile:</div>
            <div class="value"><?php echo $patient['mobile_number']; ?></div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Identification Details</div>
        <div class="info-row">
            <div class="label">Aadhar Number:</div>
            <div class="value"><?php echo $patient['aadhar_number']; ?></div>
        </div>
        <div class="info-row">
            <div class="label">PAN Number:</div>
            <div class="value"><?php echo $patient['pan_number'] ?? 'N/A'; ?></div>
        </div>
        <div class="info-row">
            <div class="label">ABHA Number:</div>
            <div class="value"><?php echo $patient['abha_number'] ?? 'N/A'; ?></div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">Address</div>
        <div class="info-row">
            <div class="value"><?php echo nl2br($patient['address'] ?? 'Not provided'); ?></div>
        </div>
        <?php if (!empty($patient['pin_code'])): ?>
        <div class="info-row">
            <div class="label">PIN Code:</div>
            <div class="value"><?php echo $patient['pin_code']; ?></div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="footer">
        Printed on: <?php echo date('d-m-Y h:i A'); ?><br>
        This is a computer-generated document. No signature required.
    </div>
    
    <script>
        window.onload = function() {
             if (window.location.search.includes('autoprint')) {
                window.print();
            }
        };
    </script>
</body>
</html>