<?php
require_once './config/database.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Initialize variables
$errors = [];
$success = false;
$ticket_no = '';
$patient_id = '';
$consultation_fee = 100; // Minimum fee

// Generate ticket number
function generate_ticket_no() {
    global $conn;
    
    $query = "SELECT last_number FROM opd_ticket_sequence FOR UPDATE";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $last_number = $row['last_number'] + 1;
    
    $update_query = "UPDATE opd_ticket_sequence SET last_number = $last_number";
    mysqli_query($conn, $update_query);
    
    // Format: OPD-YYYYMMDD-0001
    return 'OPD-' . date('Ymd') . '-' . str_pad($last_number, 4, '0', STR_PAD_LEFT);
}

// Get all active doctors
$doctors_query = "SELECT * FROM doctors  ORDER BY full_name";
$doctors_result = mysqli_query($conn, $doctors_query);

// Search patients
$patients = [];
if (isset($_GET['search_patient'])) {
    $search_term = clean_input($_GET['search_patient']);
    $patient_query = "SELECT * FROM patients WHERE status = 'Active' AND 
                     (name LIKE '%$search_term%' OR 
                      uhid LIKE '%$search_term%' OR 
                      mobile_number LIKE '%$search_term%' OR 
                      aadhar_number LIKE '%$search_term%') 
                     LIMIT 20";
    $patient_result = mysqli_query($conn, $patient_query);
    while ($row = mysqli_fetch_assoc($patient_result)) {
        $patients[] = $row;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = clean_input($_POST['patient_id']);
    $doctor_id = clean_input($_POST['doctor_id']);
    $symptoms = clean_input($_POST['symptoms']);
    $payment_mode = clean_input($_POST['payment_mode']);
    $payment_amount = clean_input($_POST['payment_amount']);
    
    // Get consultation fee from doctor
    $doctor_fee_query = "SELECT consultation_fee FROM doctors WHERE id = '$doctor_id'";
    $doctor_fee_result = mysqli_query($conn, $doctor_fee_query);
    $doctor_fee = mysqli_fetch_assoc($doctor_fee_result);
    $consultation_fee = max($doctor_fee['consultation_fee'], 100); // Minimum 100
    
    // Validation
    if (empty($patient_id)) $errors[] = "Please select a patient";
    if (empty($doctor_id)) $errors[] = "Please select a doctor";
    if (empty($payment_mode)) $errors[] = "Please select payment mode";
    if (empty($payment_amount) || $payment_amount < $consultation_fee) {
        $errors[] = "Payment amount must be at least ₹" . $consultation_fee;
    }
    
    if (empty($errors)) {
        $ticket_no = generate_ticket_no();
        $visit_date = date('Y-m-d');
        $visit_time = date('H:i:s');
        $payment_status = 'Paid';
        
        $query = "INSERT INTO opd_tickets (
            ticket_no, patient_id, doctor_id, consultation_fee, 
            payment_mode, payment_status, payment_amount, 
            visit_date, visit_time, symptoms
        ) VALUES (
            '$ticket_no', '$patient_id', '$doctor_id', '$consultation_fee',
            '$payment_mode', '$payment_status', '$payment_amount',
            '$visit_date', '$visit_time', '$symptoms'
        )";
        
        if (mysqli_query($conn, $query)) {
            $success = true;
            // Store for PDF generation
            $_SESSION['last_ticket_id'] = mysqli_insert_id($conn);
        } else {
            $errors[] = "Registration failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPD Registration - HighTech Medical</title>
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
        h1 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .form-section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .form-section h3 {
            color: #007bff;
            margin-top: 0;
        }
        .form-group {
            margin-bottom: 15px;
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
            box-sizing: border-box;
            font-size: 14px;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }
        .required::after {
            content: " *";
            color: red;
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
            margin-right: 10px;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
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
        .search-box {
            margin-bottom: 20px;
            padding: 15px;
            background: #e9ecef;
            border-radius: 5px;
        }
        .patient-results {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .patient-item {
            padding: 10px 15px;
            border-bottom: 1px solid #dee2e6;
            cursor: pointer;
            transition: background 0.2s;
        }
        .patient-item:hover {
            background: #f8f9fa;
        }
        .patient-item.selected {
            background: #cce5ff;
            border-left: 4px solid #007bff;
        }
        .patient-item .uhid {
            color: #28a745;
            font-weight: bold;
            font-size: 12px;
        }
        .patient-item .mobile {
            color: #6c757d;
            font-size: 12px;
        }
        .fee-display {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
        }
        .ticket-success {
            text-align: center;
            padding: 30px;
            background: #d4edda;
            border-radius: 5px;
            margin: 20px 0;
        }
        .ticket-no {
            font-size: 28px;
            color: #155724;
            font-weight: bold;
            margin: 15px 0;
        }
        .action-buttons {
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>OPD Registration</h1>
        
        <?php if ($success): ?>
            <div class="ticket-success">
                <h2>✅ OPD Registration Successful!</h2>
                <div class="ticket-no"><?php echo $ticket_no; ?></div>
                <p>Patient has been registered for OPD consultation.</p>
                <div class="action-buttons">
                    <a href="opd_pdf.php?ticket_id=<?php echo $_SESSION['last_ticket_id']; ?>" target="_blank" class="btn btn-primary">
                         Generate OPD Ticket (PDF)
                    </a>
                    <a href="opd_registration.php" class="btn btn-secondary">
                         New Registration
                    </a>
                    <a href="opd_tickets.php" class="btn btn-success">
                     View All OPD Tickets
                    </a>
                </div>
            </div>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <!-- Patient Search Section -->
            <div class="form-section">
                <h3>1. Search & Select Patient</h3>
                <div class="search-box">
                    <form method="GET" action="">
                        <div class="row">
                            <div class="form-group" style="flex: 3;">
                                <label>Search Patient (by Name, UHID, Mobile, or Aadhar)</label>
                                <input type="text" name="search_patient" 
                                       value="<?php echo $_GET['search_patient'] ?? ''; ?>" 
                                       placeholder="Enter search term...">
                            </div>
                            <div class="form-group" style="flex: 1; align-self: flex-end;">
                                <button type="submit" class="btn btn-primary">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <?php if (isset($_GET['search_patient'])): ?>
                    <?php if (empty($patients)): ?>
                        <div class="alert alert-error">No patients found. Try different search terms.</div>
                    <?php else: ?>
                        <div class="patient-results">
                            <?php foreach ($patients as $patient): ?>
                                <div class="patient-item" 
                                     onclick="selectPatient(<?php echo $patient['id']; ?>, '<?php echo htmlspecialchars($patient['name']); ?>', '<?php echo $patient['uhid']; ?>')"
                                     id="patient-<?php echo $patient['id']; ?>">
                                    <strong><?php echo htmlspecialchars($patient['name']); ?></strong>
                                    <div class="uhid">UHID: <?php echo $patient['uhid']; ?></div>
                                    <div class="mobile"> <?php echo $patient['mobile_number']; ?> | 
                                    👤 <?php echo $patient['gender']; ?>, <?php echo date('d-m-Y', strtotime($patient['dob'])); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                
                <form method="POST" action="" id="opdForm">
                    <input type="hidden" name="patient_id" id="patient_id" value="<?php echo $patient_id; ?>">
                    <div class="form-group">
                        <label>Selected Patient</label>
                        <input type="text" id="selected_patient_display" 
                               value="<?php echo isset($_POST['patient_name']) ? $_POST['patient_name'] : 'No patient selected'; ?>" 
                               readonly style="background: #e9ecef;">
                    </div>
            </div>
            
            <!-- Doctor Selection -->
            <div class="form-section">
                <h3>2. Select Doctor</h3>
                <div class="form-group">
                    <label class="required">Consulting Doctor</label>
                    <select name="doctor_id" id="doctor_id" required onchange="updateConsultationFee()">
                        <option value="">-- Select Doctor --</option>
                        <?php while ($doctor = mysqli_fetch_assoc($doctors_result)): ?>
                            <option value="<?php echo $doctor['id']; ?>" 
                                    data-fee="<?php echo $doctor['consultation_fee']; ?>">
                                <?php echo htmlspecialchars($doctor['full_name']); ?> 
                                (<?php echo $doctor['specialization']; ?>) - 
                                ₹<?php echo $doctor['consultation_fee']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <!-- Consultation & Payment -->
            <div class="form-section">
                <h3>3. Consultation & Payment</h3>
                
                <div id="feeDisplay" class="fee-display" style="display: none;">
                    <div class="row">
                        <div class="form-group">
                            <label>Consultation Fee</label>
                            <input type="text" id="consultation_fee_display" readonly 
                                   style="font-weight: bold; color: #856404; background: #fff3cd;">
                        </div>
                        <div class="form-group">
                            <label>Minimum Fee</label>
                            <input type="text" value="₹100" readonly 
                                   style="color: #155724; background: #d4edda;">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="required">Payment Mode</label>
                    <select name="payment_mode" required>
                        <option value="">-- Select Payment Mode --</option>
                        <option value="Cash">Cash</option>
                        <option value="UPI">UPI</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Card">Card</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="required">Payment Amount (₹)</label>
                    <input type="number" name="payment_amount" id="payment_amount" 
                           min="100" step="1" required 
                           placeholder="Enter amount">
                    <small id="amountHelp" style="color: #6c757d;">Minimum: ₹100</small>
                </div>
                
                <div class="form-group">
                    <label>Symptoms / Chief Complaints</label>
                    <textarea name="symptoms" rows="3" placeholder="Enter patient symptoms"></textarea>
                </div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary" style="padding: 15px 40px; font-size: 18px;">
                     Register & Generate OPD Ticket
                </button>
                <button type="reset" class="btn btn-secondary">Reset Form</button>
            </div>
            </form>
        <?php endif; ?>
    </div>

    <script>
         function selectPatient(patientId, patientName, uhid) {
            
            document.querySelectorAll('.patient-item').forEach(item => {
                item.classList.remove('selected');
            });
            
             document.getElementById('patient-' + patientId).classList.add('selected');
            
             document.getElementById('patient_id').value = patientId;
            document.getElementById('selected_patient_display').value = 
                patientName + ' [UHID: ' + uhid + ']';
        }
        
         function updateConsultationFee() {
            const doctorSelect = document.getElementById('doctor_id');
            const selectedOption = doctorSelect.options[doctorSelect.selectedIndex];
            const fee = selectedOption.getAttribute('data-fee');
            const feeDisplay = document.getElementById('feeDisplay');
            const consultationFeeInput = document.getElementById('consultation_fee_display');
            const paymentAmountInput = document.getElementById('payment_amount');
            
            if (fee) {
                feeDisplay.style.display = 'block';
                consultationFeeInput.value = '₹' + Math.max(parseFloat(fee), 100);
                paymentAmountInput.min = Math.max(parseFloat(fee), 100);
                paymentAmountInput.placeholder = 'Min: ₹' + Math.max(parseFloat(fee), 100);
                document.getElementById('amountHelp').textContent = 
                    'Minimum: ₹' + Math.max(parseFloat(fee), 100);
            } else {
                feeDisplay.style.display = 'none';
                paymentAmountInput.min = 100;
                paymentAmountInput.placeholder = 'Min: ₹100';
                document.getElementById('amountHelp').textContent = 'Minimum: ₹100';
            }
        }
        
         document.getElementById('opdForm').addEventListener('submit', function(e) {
            const patientId = document.getElementById('patient_id').value;
            const doctorId = document.getElementById('doctor_id').value;
            const paymentAmount = document.getElementById('payment_amount').value;
            const minAmount = parseFloat(document.getElementById('payment_amount').min) || 100;
            
            if (!patientId) {
                e.preventDefault();
                alert('Please select a patient first.');
                return false;
            }
            
            if (!doctorId) {
                e.preventDefault();
                alert('Please select a doctor.');
                return false;
            }
            
            if (parseFloat(paymentAmount) < minAmount) {
                e.preventDefault();
                alert('Payment amount must be at least ₹' + minAmount);
                return false;
            }
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="search_patient"]');
            if (searchInput) searchInput.focus();
        });
    </script>
</body>
</html>