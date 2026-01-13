<?php
require_once './config/database.php';

if (!is_logged_in()) {
    redirect('login.php');
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('opd_tickets.php');
}

$ticket_id = clean_input($_GET['id']);

// Get OPD ticket details
$query = "SELECT t.*, p.name as patient_name, p.uhid, p.dob, p.gender, p.address, 
          p.mobile_number, p.aadhar_number, p.father_name, p.pan_number, p.abha_number,
          d.full_name as doctor_name, d.specialization, d.doctor_id as doc_id,
          d.contact_number as doctor_contact
          FROM opd_tickets t 
          JOIN patients p ON t.patient_id = p.id 
          JOIN doctors d ON t.doctor_id = d.id 
          WHERE t.id = '$ticket_id'";

$result = mysqli_query($conn, $query);
$ticket = mysqli_fetch_assoc($result);

if (!$ticket) {
    die("OPD ticket not found");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPD Ticket Details - <?php echo $ticket['ticket_no']; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .ticket-header {
            background: linear-gradient(135deg, #007bff, #6610f2);
            color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            text-align: center;
        }
        .ticket-no {
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .ticket-date {
            font-size: 18px;
            opacity: 0.9;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            border-left: 4px solid;
        }
        .patient-card {
            border-left-color: #28a745;
        }
        .doctor-card {
            border-left-color: #007bff;
        }
        .payment-card {
            border-left-color: #ffc107;
        }
        .visit-card {
            border-left-color: #dc3545;
        }
        .card-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
        .info-row {
            display: flex;
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            width: 160px;
            color: #495057;
        }
        .info-value {
            flex: 1;
            color: #212529;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
        }
        .status-paid {
            background: #d4edda;
            color: #155724;
        }
        .status-unpaid {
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
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin: 0 5px;
        }
        .btn-pdf {
            background: #dc3545;
            color: white;
        }
        .btn-pdf:hover {
            background: #c82333;
        }
        .btn-back {
            background: #6c757d;
            color: white;
        }
        .btn-back:hover {
            background: #5a6268;
        }
        .btn-edit {
            background: #28a745;
            color: white;
        }
        .btn-edit:hover {
            background: #218838;
        }
        .symptoms-box {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            border-left: 4px solid #ffc107;
        }
        .print-only {
            display: none;
        }
        @media print {
            .no-print {
                display: none;
            }
            .print-only {
                display: block;
            }
            body {
                background: white;
            }
            .container {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="ticket-header">
            <div class="ticket-no"><?php echo $ticket['ticket_no']; ?></div>
            <div class="ticket-date">
                <?php echo date('d-m-Y h:i A', strtotime($ticket['created_at'])); ?>
            </div>
        </div>
        
        <div class="info-grid">
            <!-- Patient Information -->
            <div class="info-card patient-card">
                <div class="card-title">👤 Patient Information</div>
                <div class="info-row">
                    <div class="info-label">Patient Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['patient_name']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">UHID:</div>
                    <div class="info-value"><?php echo $ticket['uhid']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Father's Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['father_name'] ?? 'N/A'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Date of Birth:</div>
                    <div class="info-value"><?php echo date('d-m-Y', strtotime($ticket['dob'])); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Gender:</div>
                    <div class="info-value"><?php echo $ticket['gender']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Mobile:</div>
                    <div class="info-value"><?php echo $ticket['mobile_number']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Aadhar:</div>
                    <div class="info-value"><?php echo $ticket['aadhar_number']; ?></div>
                </div>
            </div>
            
            <!-- Doctor Information -->
            <div class="info-card doctor-card">
                <div class="card-title">👨‍⚕️ Doctor Information</div>
                <div class="info-row">
                    <div class="info-label">Doctor Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($ticket['doctor_name']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Doctor ID:</div>
                    <div class="info-value"><?php echo $ticket['doc_id']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Specialization:</div>
                    <div class="info-value"><?php echo $ticket['specialization']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Contact:</div>
                    <div class="info-value"><?php echo $ticket['doctor_contact'] ?? 'N/A'; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Consultation Fee:</div>
                    <div class="info-value">₹<?php echo number_format($ticket['consultation_fee'], 2); ?></div>
                </div>
            </div>
            
            <!-- Payment Information -->
            <div class="info-card payment-card">
                <div class="card-title">💰 Payment Information</div>
                <div class="info-row">
                    <div class="info-label">Payment Mode:</div>
                    <div class="info-value"><?php echo $ticket['payment_mode']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Amount Paid:</div>
                    <div class="info-value">₹<?php echo number_format($ticket['payment_amount'], 2); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Payment Status:</div>
                    <div class="info-value">
                        <span class="status-badge status-<?php echo strtolower($ticket['payment_status']); ?>">
                            <?php echo $ticket['payment_status']; ?>
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Receipt Generated:</div>
                    <div class="info-value"><?php echo date('d-m-Y h:i A', strtotime($ticket['created_at'])); ?></div>
                </div>
            </div>
            
            <!-- Visit Information -->
            <div class="info-card visit-card">
                <div class="card-title">📅 Visit Information</div>
                <div class="info-row">
                    <div class="info-label">Visit Date:</div>
                    <div class="info-value"><?php echo date('d-m-Y', strtotime($ticket['visit_date'])); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Visit Time:</div>
                    <div class="info-value"><?php echo date('h:i A', strtotime($ticket['visit_time'])); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Registration Time:</div>
                    <div class="info-value"><?php echo date('h:i A', strtotime($ticket['created_at'])); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Symptoms Section -->
        <?php if (!empty($ticket['symptoms'])): ?>
        <div class="symptoms-box">
            <div style="font-weight: bold; margin-bottom: 10px;">📝 Symptoms / Chief Complaints:</div>
            <div><?php echo nl2br(htmlspecialchars($ticket['symptoms'])); ?></div>
        </div>
        <?php endif; ?>
        
        <!-- Prescription & Diagnosis (if entered later) -->
        <?php if (!empty($ticket['diagnosis']) || !empty($ticket['prescription'])): ?>
        <div style="margin-top: 30px;">
            <?php if (!empty($ticket['diagnosis'])): ?>
            <div class="info-card" style="border-left-color: #17a2b8; margin-bottom: 20px;">
                <div class="card-title">🔬 Diagnosis</div>
                <div><?php echo nl2br(htmlspecialchars($ticket['diagnosis'])); ?></div>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($ticket['prescription'])): ?>
            <div class="info-card" style="border-left-color: #20c997;">
                <div class="card-title">💊 Prescription</div>
                <div><?php echo nl2br(htmlspecialchars($ticket['prescription'])); ?></div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <div class="action-buttons no-print">
            <a href="opd_pdf.php?ticket_id=<?php echo $ticket['id']; ?>" target="_blank" class="btn btn-pdf">
                📄 Generate PDF Ticket
            </a>
            <a href="edit_opd_ticket.php?id=<?php echo $ticket['id']; ?>" class="btn btn-edit">
                ✏️ Edit Ticket
            </a>
            <a href="opd_tickets.php" class="btn btn-back">📋 Back to OPD Tickets</a>
            <button onclick="window.print()" class="btn" style="background: #17a2b8;">🖨️ Print</button>
            
            <?php if ($ticket['payment_status'] == 'Unpaid'): ?>
                <a href="mark_paid.php?ticket_id=<?php echo $ticket['id']; ?>" 
                   class="btn btn-edit" 
                   onclick="return confirm('Mark this ticket as paid?')">
                    💰 Mark as Paid
                </a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>