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
$query = "SELECT t.*, p.name as patient_name, p.uhid, p.id as patient_id 
          FROM opd_tickets t 
          JOIN patients p ON t.patient_id = p.id 
          WHERE t.id = '$ticket_id'";
$result = mysqli_query($conn, $query);
$ticket = mysqli_fetch_assoc($result);

if (!$ticket) {
    die("OPD ticket not found");
}

// Get all doctors
$doctors_query = "SELECT id, full_name, consultation_fee FROM doctors ORDER BY full_name";
$doctors_result = mysqli_query($conn, $doctors_query);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $doctor_id = clean_input($_POST['doctor_id']);
    $consultation_fee = clean_input($_POST['consultation_fee']);
    $payment_mode = clean_input($_POST['payment_mode']);
    $payment_amount = clean_input($_POST['payment_amount']);
    $payment_status = clean_input($_POST['payment_status']);
    $visit_date = clean_input($_POST['visit_date']);
    $visit_time = clean_input($_POST['visit_time']);
    $symptoms = clean_input($_POST['symptoms']);
    $diagnosis = clean_input($_POST['diagnosis']);
    $prescription = clean_input($_POST['prescription']);
    
    // Validation
    if (empty($doctor_id)) $errors[] = "Doctor is required";
    if (empty($consultation_fee) || $consultation_fee < 100) $errors[] = "Consultation fee must be at least ₹100";
    if (empty($payment_mode)) $errors[] = "Payment mode is required";
    if (empty($payment_amount) || $payment_amount < $consultation_fee) {
        $errors[] = "Payment amount must be at least ₹" . $consultation_fee;
    }
    if (empty($visit_date)) $errors[] = "Visit date is required";
    if (empty($visit_time)) $errors[] = "Visit time is required";
    
    if (empty($errors)) {
        $query = "UPDATE opd_tickets SET
            doctor_id = '$doctor_id',
            consultation_fee = '$consultation_fee',
            payment_mode = '$payment_mode',
            payment_amount = '$payment_amount',
            payment_status = '$payment_status',
            visit_date = '$visit_date',
            visit_time = '$visit_time',
            symptoms = '$symptoms',
            diagnosis = '$diagnosis',
            prescription = '$prescription'
            WHERE id = '$ticket_id'";
        
        if (mysqli_query($conn, $query)) {
            $success = true;
            // Refresh ticket data
            $result = mysqli_query($conn, "SELECT t.*, p.name as patient_name, p.uhid FROM opd_tickets t JOIN patients p ON t.patient_id = p.id WHERE t.id = '$ticket_id'");
            $ticket = mysqli_fetch_assoc($result);
        } else {
            $errors[] = "Update failed: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit OPD Ticket - <?php echo $ticket['ticket_no']; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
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
            margin-bottom: 20px;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #495057;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
        }
        .row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
        }
        .row > div {
            flex: 1;
        }
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .btn-warning {
            background: #ffc107;
            color: #212529;
        }
        .btn-warning:hover {
            background: #e0a800;
        }
        .ticket-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit OPD Ticket: <?php echo $ticket['ticket_no']; ?></h1>
        
        <div class="ticket-info">
            <p><strong>Patient:</strong> <?php echo htmlspecialchars($ticket['patient_name']); ?></p>
            <p><strong>UHID:</strong> <?php echo $ticket['uhid']; ?></p>
            <p><strong>Ticket Created:</strong> <?php echo date('d-m-Y h:i A', strtotime($ticket['created_at'])); ?></p>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                Ticket updated successfully!
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="row">
                <div class="form-group">
                    <label>Doctor</label>
                    <select name="doctor_id" required>
                        <option value="">Select Doctor</option>
                        <?php while ($doctor = mysqli_fetch_assoc($doctors_result)): ?>
                            <option value="<?php echo $doctor['id']; ?>"
                                <?php echo $ticket['doctor_id'] == $doctor['id'] ? 'selected' : ''; ?>
                                data-fee="<?php echo $doctor['consultation_fee']; ?>">
                                <?php echo htmlspecialchars($doctor['full_name']); ?> (₹<?php echo $doctor['consultation_fee']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Consultation Fee (₹)</label>
                    <input type="number" name="consultation_fee" 
                           value="<?php echo $ticket['consultation_fee']; ?>" 
                           min="100" step="1" required>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Visit Date</label>
                    <input type="date" name="visit_date" 
                           value="<?php echo $ticket['visit_date']; ?>" 
                           max="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label>Visit Time</label>
                    <input type="time" name="visit_time" 
                           value="<?php echo date('H:i', strtotime($ticket['visit_time'])); ?>" required>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Payment Mode</label>
                    <select name="payment_mode" required>
                        <option value="">Select Payment Mode</option>
                        <option value="Cash" <?php echo $ticket['payment_mode'] == 'Cash' ? 'selected' : ''; ?>>Cash</option>
                        <option value="UPI" <?php echo $ticket['payment_mode'] == 'UPI' ? 'selected' : ''; ?>>UPI</option>
                        <option value="Bank Transfer" <?php echo $ticket['payment_mode'] == 'Bank Transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                        <option value="Card" <?php echo $ticket['payment_mode'] == 'Card' ? 'selected' : ''; ?>>Card</option>
                        <option value="Others" <?php echo $ticket['payment_mode'] == 'Others' ? 'selected' : ''; ?>>Others</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Payment Amount (₹)</label>
                    <input type="number" name="payment_amount" 
                           value="<?php echo $ticket['payment_amount']; ?>" 
                           min="100" step="1" required>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Payment Status</label>
                    <select name="payment_status">
                        <option value="Paid" <?php echo $ticket['payment_status'] == 'Paid' ? 'selected' : ''; ?>>Paid</option>
                        <option value="Unpaid" <?php echo $ticket['payment_status'] == 'Unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Symptoms / Chief Complaints</label>
                <textarea name="symptoms" rows="3"><?php echo htmlspecialchars($ticket['symptoms'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Diagnosis</label>
                <textarea name="diagnosis" rows="3"><?php echo htmlspecialchars($ticket['diagnosis'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Prescription</label>
                <textarea name="prescription" rows="3"><?php echo htmlspecialchars($ticket['prescription'] ?? ''); ?></textarea>
            </div>
            
            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">Update Ticket</button>
                <a href="view_opd_ticket.php?id=<?php echo $ticket['id']; ?>" class="btn btn-secondary">Cancel</a>
                <a href="opd_tickets.php" class="btn btn-warning">Back to Tickets</a>
            </div>
        </form>
    </div>
    
    <script>
        // Auto-update consultation fee when doctor changes
        document.querySelector('select[name="doctor_id"]').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const fee = selectedOption.getAttribute('data-fee');
            if (fee) {
                document.querySelector('input[name="consultation_fee"]').value = fee;
                document.querySelector('input[name="payment_amount"]').min = Math.max(fee, 100);
            }
        });
        
        // Auto-hide success message after 3 seconds
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.display = 'none';
            }, 3000);
        }
    </script>
</body>
</html>