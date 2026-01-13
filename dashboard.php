<?php
require_once './config/database.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

$username = $_SESSION['username'];

// Fetch quick statistics
$stats = [
    'patients' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM patients WHERE status != 'Deleted'"))['total'],
    'today_patients' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM patients WHERE DATE(registration_date) = CURDATE()"))['total'],
    'doctors' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM doctors "))['total'],
    'opd_today' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM opd_tickets WHERE visit_date = CURDATE()"))['total'],
    'opd_total' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM opd_tickets"))['total'],
    'revenue_today' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(payment_amount) as total FROM opd_tickets WHERE visit_date = CURDATE()"))['total'] ?: 0,
];

// Get recent patients
$recent_patients = mysqli_query($conn, "SELECT uhid, name, mobile_number FROM patients ORDER BY registration_date DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - HighTech Medical ERP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: #007bff;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .welcome {
            font-size: 24px;
            margin: 0;
        }
        .user-info {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 5px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 4px solid;
        }
        .stat-card.patients { border-left-color: #28a745; }
        .stat-card.doctors { border-left-color: #17a2b8; }
        .stat-card.opd { border-left-color: #ffc107; }
        .stat-card.revenue { border-left-color: #dc3545; }
        .stat-value {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .action-btn {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
        }
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-color: #007bff;
        }
        .action-btn i {
            font-size: 24px;
            color: #007bff;
            margin-bottom: 10px;
            display: block;
        }
        .section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .section-title {
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #007bff;
        }
        .patient-list {
            list-style: none;
            padding: 0;
        }
        .patient-list li {
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .patient-list li:last-child {
            border-bottom: none;
        }
        .patient-name {
            font-weight: bold;
        }
        .patient-uhid {
            color: #28a745;
            font-size: 12px;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        .logout-btn:hover {
            background: #c82333;
        }
        @media (max-width: 768px) {
            .stats-grid, .actions-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1 class="welcome">Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
            <div class="user-info">
                User ID: <?php echo $_SESSION['user_id']; ?> | 
                Session Active | 
                Today: <?php echo date('d M, Y'); ?>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card patients">
                <div class="stat-value"><?php echo $stats['patients']; ?></div>
                <div class="stat-label">Total Patients</div>
                <small><?php echo $stats['today_patients']; ?> registered today</small>
            </div>
            
            <div class="stat-card doctors">
                <div class="stat-value"><?php echo $stats['doctors']; ?></div>
                <div class="stat-label">Active Doctors</div>
                <small>Available for consultation</small>
            </div>
            
            <div class="stat-card opd">
                <div class="stat-value"><?php echo $stats['opd_total']; ?></div>
                <div class="stat-label">OPD Tickets</div>
                <small><?php echo $stats['opd_today']; ?> today</small>
            </div>
            
            <div class="stat-card revenue">
                <div class="stat-value">₹<?php echo number_format($stats['revenue_today'], 2); ?></div>
                <div class="stat-label">Today's Revenue</div>
                <small>OPD collections</small>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="section">
            <h2 class="section-title">Quick Actions</h2>
            <div class="actions-grid">
                <a href="patients/register.php" class="action-btn">
                    <i class="fas fa-user-plus"></i>
                    <span>New Patient</span>
                </a>
                
                <a href="opd_registration.php" class="action-btn">
                    <i class="fas fa-file-medical-alt"></i>
                    <span>OPD Registration</span>
                </a>
                
                <a href="patients/patientlist.php" class="action-btn">
                    <i class="fas fa-users"></i>
                    <span>Patient List</span>
                </a>
                
                <a href="opd_tickets.php" class="action-btn">
                    <i class="fas fa-ticket-alt"></i>
                    <span>OPD Tickets</span>
                </a>
                
              
                
            </div>
        </div>
        
        <!-- Recent Patients -->
        <div class="section">
            <h2 class="section-title">Recent Patients</h2>
            <ul class="patient-list">
                <?php while($patient = mysqli_fetch_assoc($recent_patients)): ?>
                <li>
                    <div>
                        <div class="patient-name"><?php echo htmlspecialchars($patient['name']); ?></div>
                        <div class="patient-uhid">UHID: <?php echo $patient['uhid']; ?></div>
                    </div>
                    <div> <?php echo $patient['mobile_number']; ?></div>
                </li>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($recent_patients) == 0): ?>
                <li>No recent patients found.</li>
                <?php endif; ?>
            </ul>
            <a href="patients/patientlist.php" style="display: block; text-align: right; margin-top: 10px; color: #007bff; text-decoration: none;">
                View All Patients →
            </a>
        </div>
        
      
       
    </div>
    
    <script>
        // Auto-refresh dashboard every 60 seconds
        setTimeout(() => {
            if (!document.hidden) {
                location.reload();
            }
        }, 60000);
        
        // Add click animation to stat cards
        document.querySelectorAll('.stat-card').forEach(card => {
            card.style.cursor = 'pointer';
            card.addEventListener('click', function() {
                const type = this.classList[1];
                switch(type) {
                    case 'patients':
                        window.location.href = 'patients/patientlist.php';
                        break;
                    case 'doctors':
                        window.location.href = 'doctors/list.php';
                        break;
                    case 'opd':
                        window.location.href = 'opd_tickets.php';
                        break;
                    case 'revenue':
                        window.location.href = 'reports/daily_report.php';
                        break;
                }
            });
        });
    </script>
</body>
</html>