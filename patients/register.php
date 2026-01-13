<?php
require_once '../config/database.php';  
if (!is_logged_in()) {
    redirect('login.php');
}

 function generate_uhid() {
    global $conn;
    
    $query = "SELECT last_number FROM uhid_sequence FOR UPDATE";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $last_number = $row['last_number'] + 1;
    
     $update_query = "UPDATE uhid_sequence SET last_number = $last_number";
    mysqli_query($conn, $update_query);
    
     return 'HMH-BBS-' . str_pad($last_number, 6, '0', STR_PAD_LEFT);
}

$errors = [];
$success = false;
$uhid = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    
    // Validation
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
    
    // Check Aadhar uniqueness
    if (empty($errors)) {
        $check_aadhar = "SELECT id FROM patients WHERE aadhar_number = '$aadhar'";
        $result = mysqli_query($conn, $check_aadhar);
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Aadhar number already registered";
        }
    }
    
     if (empty($errors)) {
        $uhid = generate_uhid();
        
        $query = "INSERT INTO patients (
            uhid, name, father_name, dob, gender, 
            aadhar_number, pan_number, abha_number, 
            mobile_number, ration_card, address, pin_code
        ) VALUES (
            '$uhid', '$name', '$father_name', '$dob', '$gender',
            '$aadhar', '$pan', '$abha', '$mobile', 
            '$ration_card', '$address', '$pin_code'
        )";
        
        if (mysqli_query($conn, $query)) {
            $success = true;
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
    <title>Patient Registration - HighTech Medical</title>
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
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .required::after {
            content: " *";
            color: red;
        }
        .row {
            display: flex;
            gap: 15px;
        }
        .row > div {
            flex: 1;
        }
        .btn {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background: #0056b3;
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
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
        .uhid-display {
            text-align: center;
            font-size: 24px;
            color: #007bff;
            margin: 20px 0;
            padding: 15px;
            background: #e7f3ff;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Patient Registration</h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                Registration successful!
            </div>
            <div class="uhid-display">
                <strong>UHID:</strong> <?php echo $uhid; ?>
            </div>
            <div style="text-align: center;">
                <button onclick="window.location.href='patient_registration.php'" class="btn">
                    Register Another Patient
                </button>
                <button onclick="window.location.href='dashboard.php'" class="btn" style="background: #28a745;">
                    Go to Dashboard
                </button>
            </div>
        <?php else: ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="row">
                    <div class="form-group">
                        <label class="required">Patient Name</label>
                        <input type="text" name="name" value="<?php echo $_POST['name'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Father's Name</label>
                        <input type="text" name="father_name" value="<?php echo $_POST['father_name'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label class="required">Date of Birth</label>
                        <input type="date" name="dob" value="<?php echo $_POST['dob'] ?? ''; ?>" required max="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label class="required">Gender</label>
                        <select name="gender" required>
                            <option value="">Select</option>
                            <option value="Male" <?php echo ($_POST['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($_POST['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo ($_POST['gender'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label class="required">Aadhar Number</label>
                        <input type="text" name="aadhar_number" pattern="\d{12}" 
                               title="12-digit Aadhar number" value="<?php echo $_POST['aadhar_number'] ?? ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>PAN Number</label>
                        <input type="text" name="pan_number" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}"
                               title="Format: ABCDE1234F" value="<?php echo $_POST['pan_number'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="form-group">
                        <label>ABHA Number</label>
                        <input type="text" name="abha_number" pattern="\d{2}-\d{4}-\d{4}-\d{4}"
                               title="Format: XX-XXXX-XXXX-XXXX" value="<?php echo $_POST['abha_number'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="required">Mobile Number</label>
                        <input type="tel" name="mobile_number" pattern="\d{10}"
                               title="10-digit mobile number" value="<?php echo $_POST['mobile_number'] ?? ''; ?>" required>
                    </div>
                </div> 
                
                <div class="form-group">
                    <label>Ration Card Number</label>
                    <input type="text" name="ration_card" value="<?php echo $_POST['ration_card'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" rows="3"><?php echo $_POST['address'] ?? ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>PIN Code</label>
                    <input type="text" name="pin_code" pattern="\d{6}" 
                           title="6-digit PIN code" value="<?php echo $_POST['pin_code'] ?? ''; ?>">
                </div>
                
                <div style="text-align: center;">
                    <button type="submit" class="btn">Register Patient</button>
                    <button type="reset" class="btn" style="background: #6c757d;">Reset</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
    
    <script>
         document.querySelector('input[name="aadhar_number"]')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 12) value = value.substr(0, 12);
            e.target.value = value;
        });
        
         document.querySelector('input[name="mobile_number"]')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 10) value = value.substr(0, 10);
            e.target.value = value;
        });
        
         document.querySelector('input[name="pan_number"]')?.addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });
    </script>
</body>
</html>