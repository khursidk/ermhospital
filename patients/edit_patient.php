<?php
require_once '../config/database.php'; 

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

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = clean_input($_POST['name'] ?? '');
    $father_name = clean_input($_POST['father_name'] ?? '');
    $dob = clean_input($_POST['dob'] ?? '');
    $gender = clean_input($_POST['gender'] ?? '');
    $aadhar = clean_input($_POST['aadhar_number'] ?? '');
    $pan = clean_input($_POST['pan_number'] ?? '');
    $abha = clean_input($_POST['abha_number'] ?? '');
    $mobile = clean_input($_POST['mobile_number'] ?? '');
    $ration_card = clean_input($_POST['ration_card'] ?? '');
    $address = clean_input($_POST['address'] ?? '');
    $pin_code = clean_input($_POST['pin_code'] ?? '');
    $status = clean_input($_POST['status'] ?? 'Active');

    // Validation (similar to registration but skip duplicate check for same patient)
    if (empty($name)) $errors[] = "Name is required";
    if (empty($dob)) $errors[] = "Date of Birth is required";
    if (empty($gender)) $errors[] = "Gender is required";
    if (empty($aadhar)) $errors[] = "Aadhar number is required";
    if (!preg_match('/^\d{12}$/', $aadhar)) $errors[] = "Aadhar must be 12 digits";
    if (empty($mobile)) $errors[] = "Mobile number is required";
    if (!preg_match('/^\d{10}$/', $mobile)) $errors[] = "Mobile must be 10 digits";
    if (!empty($pan) && !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', $pan)) $errors[] = "Invalid PAN format";
    if (!empty($abha) && !preg_match('/^\d{2}-\d{4}-\d{4}-\d{4}$/', $abha)) $errors[] = "Invalid ABHA format (XX-XXXX-XXXX-XXXX)";
    if (!empty($pin_code) && !preg_match('/^\d{6}$/', $pin_code)) $errors[] = "PIN code must be 6 digits";

    // Check Aadhar uniqueness (excluding current patient)
    if (empty($errors)) {
        $check_aadhar = "SELECT id FROM patients WHERE aadhar_number = '$aadhar' AND id != '$id'";
        $result = mysqli_query($conn, $check_aadhar);
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Aadhar number already registered for another patient";
        }
    }

    // Update if no errors
    if (empty($errors)) {
        $query = "UPDATE patients SET
            name = '$name',
            father_name = '$father_name',
            dob = '$dob',
            gender = '$gender',
            aadhar_number = '$aadhar',
            pan_number = '$pan',
            abha_number = '$abha',
            mobile_number = '$mobile',
            ration_card = '$ration_card',
            address = '$address',
            pin_code = '$pin_code',
            status = '$status'
            WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            $success = true;
            // Refresh patient data
            $query = "SELECT * FROM patients WHERE id = '$id'";
            $result = mysqli_query($conn, $query);
            $patient = mysqli_fetch_assoc($result);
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
    <title>Edit Patient - <?php echo $patient['name']; ?> - HighTech Medical</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .uhid-display {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 16px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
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
        .btn-save {
            background: #28a745;
            color: white;
        }
        .btn-save:hover {
            background: #218838;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
        .btn-cancel:hover {
            background: #5a6268;
        }
        .btn-reset {
            background: #ffc107;
            color: #212529;
        }
        .btn-reset:hover {
            background: #e0a800;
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
        .action-buttons {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        .readonly-field {
            background-color: #e9ecef;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>
            Edit Patient Details
            <span class="uhid-display"><?php echo $patient['uhid']; ?></span>
        </h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                Patient details updated successfully!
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
            <!-- Personal Information -->
            <div class="form-group">
                <h3 style="color: #007bff; margin-bottom: 15px;">Personal Information</h3>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label class="required">Patient Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($patient['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Father's Name</label>
                    <input type="text" name="father_name" value="<?php echo htmlspecialchars($patient['father_name'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label class="required">Date of Birth</label>
                    <input type="date" name="dob" value="<?php echo $patient['dob']; ?>" required max="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label class="required">Gender</label>
                    <select name="gender" required>
                        <option value="">Select</option>
                        <option value="Male" <?php echo $patient['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo $patient['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo $patient['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="form-group">
                <h3 style="color: #007bff; margin-bottom: 15px;">Contact Information</h3>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label class="required">Mobile Number</label>
                    <input type="tel" name="mobile_number" pattern="\d{10}" 
                           title="10-digit mobile number" value="<?php echo $patient['mobile_number']; ?>" required>
                </div>
                <div class="form-group">
                    <label>PIN Code</label>
                    <input type="text" name="pin_code" pattern="\d{6}" 
                           title="6-digit PIN code" value="<?php echo $patient['pin_code'] ?? ''; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3"><?php echo htmlspecialchars($patient['address'] ?? ''); ?></textarea>
            </div>
            
            <!-- Identification Documents -->
            <div class="form-group">
                <h3 style="color: #007bff; margin-bottom: 15px;">Identification Documents</h3>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label class="required">Aadhar Number</label>
                    <input type="text" name="aadhar_number" pattern="\d{12}" 
                           title="12-digit Aadhar number" value="<?php echo $patient['aadhar_number']; ?>" required>
                </div>
                <div class="form-group">
                    <label>PAN Number</label>
                    <input type="text" name="pan_number" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}"
                           title="Format: ABCDE1234F" value="<?php echo htmlspecialchars($patient['pan_number'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>ABHA Number</label>
                    <input type="text" name="abha_number" pattern="\d{2}-\d{4}-\d{4}-\d{4}"
                           title="Format: XX-XXXX-XXXX-XXXX" value="<?php echo htmlspecialchars($patient['abha_number'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Ration Card Number</label>
                    <input type="text" name="ration_card" value="<?php echo htmlspecialchars($patient['ration_card'] ?? ''); ?>">
                </div>
            </div>
            
            <!-- Status -->
            <div class="row">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="Active" <?php echo $patient['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo $patient['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>UHID (Read-only)</label>
                    <input type="text" value="<?php echo $patient['uhid']; ?>" class="readonly-field" readonly>
                </div>
            </div>
            
            <!-- Read-only fields -->
            <div class="row">
                <div class="form-group">
                    <label>Registration Date</label>
                    <input type="text" value="<?php echo date('d-m-Y h:i A', strtotime($patient['registration_date'])); ?>" 
                           class="readonly-field" readonly>
                </div>
                <div class="form-group">
                    <label>Patient ID</label>
                    <input type="text" value="<?php echo $patient['id']; ?>" class="readonly-field" readonly>
                </div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-save">Save Changes</button>
                <button type="reset" class="btn btn-reset">Reset Form</button>
                <button type="button" class="btn btn-cancel" onclick="window.location.href='view_patient.php?id=<?php echo $patient['id']; ?>'">Cancel</button>
            </div>
        </form>
    </div>

    <script>
        // Auto-formatting and validation
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-format Aadhar
            const aadharInput = document.querySelector('input[name="aadhar_number"]');
            if (aadharInput) {
                aadharInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 12) value = value.substr(0, 12);
                    e.target.value = value;
                });
            }
            
            // Auto-format Mobile
            const mobileInput = document.querySelector('input[name="mobile_number"]');
            if (mobileInput) {
                mobileInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 10) value = value.substr(0, 10);
                    e.target.value = value;
                });
            }
            
            // Auto-format PAN to uppercase
            const panInput = document.querySelector('input[name="pan_number"]');
            if (panInput) {
                panInput.addEventListener('input', function(e) {
                    e.target.value = e.target.value.toUpperCase();
                });
            }
            
            // Auto-format ABHA
            const abhaInput = document.querySelector('input[name="abha_number"]');
            if (abhaInput) {
                abhaInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 14) value = value.substr(0, 14);
                    // Format: XX-XXXX-XXXX-XXXX
                    if (value.length > 10) {
                        value = value.substr(0, 2) + '-' + value.substr(2, 4) + '-' + value.substr(6, 4) + '-' + value.substr(10);
                    } else if (value.length > 6) {
                        value = value.substr(0, 2) + '-' + value.substr(2, 4) + '-' + value.substr(6);
                    } else if (value.length > 2) {
                        value = value.substr(0, 2) + '-' + value.substr(2);
                    }
                    e.target.value = value;
                });
            }
            
            // Show success message for 3 seconds then hide
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                setTimeout(() => {
                    successAlert.style.transition = 'opacity 0.5s';
                    successAlert.style.opacity = '0';
                    setTimeout(() => successAlert.style.display = 'none', 500);
                }, 3000);
            }
            
            // Confirm before leaving if changes were made
            let formChanged = false;
            const form = document.querySelector('form');
            const formInputs = form.querySelectorAll('input, select, textarea');
            
            formInputs.forEach(input => {
                input.addEventListener('change', () => {
                    formChanged = true;
                });
                input.addEventListener('keyup', () => {
                    formChanged = true;
                });
            });
            
            window.addEventListener('beforeunload', (e) => {
                if (formChanged) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        });
    </script>
</body>
</html>