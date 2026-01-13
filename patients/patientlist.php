<?php
require_once '../config/database.php';  

if (!is_logged_in()) {
    redirect('login.php');
}

// Search functionality
$search = '';
$patients = [];
$where = "WHERE status = 'Active'";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = clean_input($_GET['search']);
    $where .= " AND (name LIKE '%$search%' 
              OR uhid LIKE '%$search%' 
              OR mobile_number LIKE '%$search%'
              OR aadhar_number LIKE '%$search%')";
}

$query = "SELECT * FROM patients $where ORDER BY registration_date DESC LIMIT 100";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patients List - HighTech Medical</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .search-box {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h1>Registered Patients</h1>
    
    <div class="search-box">
        <form method="GET">
            <input type="text" name="search" placeholder="Search by name, UHID, mobile or Aadhar" 
                   value="<?php echo $search; ?>" style="width: 300px; padding: 8px;">
            <button type="submit">Search</button>
            <a href="patient_registration.php" style="float: right;">+ New Registration</a>
        </form>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>UHID</th>
                <th>Name</th>
                <th>DOB</th>
                <th>Gender</th>
                <th>Mobile</th>
                <th>Aadhar</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['uhid']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo date('d-m-Y', strtotime($row['dob'])); ?></td>
                <td><?php echo $row['gender']; ?></td>
                <td><?php echo $row['mobile_number']; ?></td>
                <td><?php echo $row['aadhar_number']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td>
                    <a href="view_patient.php?id=<?php echo $row['id']; ?>">View</a> |
                    <a href="edit_patient.php?id=<?php echo $row['id']; ?>">Edit</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>