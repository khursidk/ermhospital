<?php
require_once './config/database.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Search and filter parameters
$search = '';
$date_filter = '';
$status_filter = '';
$doctor_filter = '';

// Build WHERE clause
$where = "WHERE 1=1";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = clean_input($_GET['search']);
    $where .= " AND (t.ticket_no LIKE '%$search%' 
              OR p.name LIKE '%$search%'
              OR p.uhid LIKE '%$search%'
              OR d.full_name LIKE '%$search%')";
}

if (isset($_GET['date']) && !empty($_GET['date'])) {
    $date_filter = clean_input($_GET['date']);
    $where .= " AND t.visit_date = '$date_filter'";
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $status_filter = clean_input($_GET['status']);
    $where .= " AND t.payment_status = '$status_filter'";
}

if (isset($_GET['doctor']) && !empty($_GET['doctor'])) {
    $doctor_filter = clean_input($_GET['doctor']);
    $where .= " AND t.doctor_id = '$doctor_filter'";
}

// Get doctors for filter
$doctors_query = "SELECT id, full_name FROM doctors ORDER BY full_name";
$doctors_result = mysqli_query($conn, $doctors_query);

// Pagination
$per_page = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// Get total count
$count_query = "SELECT COUNT(*) as total FROM opd_tickets t 
                JOIN patients p ON t.patient_id = p.id 
                JOIN doctors d ON t.doctor_id = d.id $where";
$count_result = mysqli_query($conn, $count_query);
$total_rows = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_rows / $per_page);

// Get OPD tickets
$query = "SELECT t.*, p.name as patient_name, p.uhid, d.full_name as doctor_name, 
          d.specialization, p.mobile_number 
          FROM opd_tickets t 
          JOIN patients p ON t.patient_id = p.id 
          JOIN doctors d ON t.doctor_id = d.id 
          $where 
          ORDER BY t.visit_date DESC, t.visit_time DESC 
          LIMIT $offset, $per_page";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPD Tickets - HighTech Medical</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1400px;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .filters {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
            border-left: 4px solid #007bff;
        }
        .filter-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #495057;
            font-size: 14px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn {
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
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
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-warning {
            background: #ffc107;
            color: #212529;
        }
        .btn-warning:hover {
            background: #e0a800;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        .summary-stats {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .stat-card {
            flex: 1;
            min-width: 200px;
            background: white;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #007bff;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
        .stat-label {
            color: #6c757d;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
            position: sticky;
            top: 0;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        tr:hover {
            background-color: #e9ecef;
        }
        .ticket-no {
            font-weight: bold;
            color: #28a745;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-paid {
            background: #d4edda;
            color: #155724;
        }
        .status-unpaid {
            background: #f8d7da;
            color: #721c24;
        }
        .actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .pagination {
            margin-top: 30px;
            text-align: center;
        }
        .pagination a {
            display: inline-block;
            padding: 8px 15px;
            margin: 0 2px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .pagination a.active {
            background: #0056b3;
        }
        .pagination a:hover:not(.active) {
            background: #0056b3;
        }
        .export-buttons {
            margin-top: 20px;
            text-align: right;
        }
        @media print {
            .no-print {
                display: none;
            }
            .container {
                box-shadow: none;
                padding: 0;
            }
            table {
                font-size: 12px;
            }
            th, td {
                padding: 6px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>
            OPD Tickets
            <a href="opd_registration.php" class="btn btn-success">
                <i class="fas fa-plus"></i> New OPD Registration
            </a>
        </h1>
        
        <!-- Summary Statistics -->
        <?php
        // Get today's stats
        $today = date('Y-m-d');
        $today_query = "SELECT COUNT(*) as today_count, SUM(payment_amount) as today_revenue 
                       FROM opd_tickets WHERE visit_date = '$today'";
        $today_result = mysqli_query($conn, $today_query);
        $today_stats = mysqli_fetch_assoc($today_result);
        
        // Get month stats
        $month_start = date('Y-m-01');
        $month_query = "SELECT COUNT(*) as month_count, SUM(payment_amount) as month_revenue 
                       FROM opd_tickets WHERE visit_date >= '$month_start'";
        $month_result = mysqli_query($conn, $month_query);
        $month_stats = mysqli_fetch_assoc($month_result);
        ?>
        
        <div class="summary-stats no-print">
            <div class="stat-card">
                <div class="stat-value"><?php echo number_format($total_rows); ?></div>
                <div class="stat-label">Total OPD Tickets</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $today_stats['today_count'] ?? 0; ?></div>
                <div class="stat-label">Today's Registrations</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">₹<?php echo number_format($today_stats['today_revenue'] ?? 0, 2); ?></div>
                <div class="stat-label">Today's Revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">₹<?php echo number_format($month_stats['month_revenue'] ?? 0, 2); ?></div>
                <div class="stat-label">Monthly Revenue</div>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="filters no-print">
            <form method="GET" action="">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>Search (Ticket No, Patient, Doctor)</label>
                        <input type="text" name="search" value="<?php echo $search; ?>" placeholder="Search...">
                    </div>
                    <div class="filter-group">
                        <label>Date</label>
                        <input type="date" name="date" value="<?php echo $date_filter; ?>">
                    </div>
                    <div class="filter-group">
                        <label>Payment Status</label>
                        <select name="status">
                            <option value="">All Status</option>
                            <option value="Paid" <?php echo $status_filter == 'Paid' ? 'selected' : ''; ?>>Paid</option>
                            <option value="Unpaid" <?php echo $status_filter == 'Unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Doctor</label>
                        <select name="doctor">
                            <option value="">All Doctors</option>
                            <?php 
                            mysqli_data_seek($doctors_result, 0);
                            while ($doctor = mysqli_fetch_assoc($doctors_result)): 
                            ?>
                                <option value="<?php echo $doctor['id']; ?>" 
                                    <?php echo $doctor_filter == $doctor['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($doctor['full_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="filter-row">
                    <div class="filter-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                        <a href="opd_tickets.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Clear Filters
                        </a>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Print Button -->
        <div class="export-buttons no-print">
            <button onclick="printTable()" class="btn btn-primary">
                <i class="fas fa-print"></i> Print Tickets
            </button>
            <a href="opd_export.php?<?php echo http_build_query($_GET); ?>&format=excel" class="btn btn-primary">
                <i class="fas fa-file-excel"></i> Export to Excel
            </a>
        </div>
        
        <!-- OPD Tickets Table -->
        <div style="overflow-x: auto;">
            <table id="opdTable">
                <thead>
                    <tr>
                        <th>Ticket No</th>
                        <th>Date & Time</th>
                        <th>Patient</th>
                        <th>UHID</th>
                        <th>Doctor</th>
                        <th>Consultation Fee</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th class="no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($ticket = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="ticket-no"><?php echo $ticket['ticket_no']; ?></td>
                        <td>
                            <?php echo date('d-m-Y', strtotime($ticket['visit_date'])); ?><br>
                            <small><?php echo date('h:i A', strtotime($ticket['visit_time'])); ?></small>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($ticket['patient_name']); ?></strong><br>
                            <small>📱 <?php echo $ticket['mobile_number']; ?></small>
                        </td>
                        <td><?php echo $ticket['uhid']; ?></td>
                        <td>
                            <?php echo htmlspecialchars($ticket['doctor_name']); ?><br>
                            <small><?php echo $ticket['specialization']; ?></small>
                        </td>
                        <td>₹<?php echo number_format($ticket['consultation_fee'], 2); ?></td>
                        <td>
                            ₹<?php echo number_format($ticket['payment_amount'], 2); ?><br>
                            <small><?php echo $ticket['payment_mode']; ?></small>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo strtolower($ticket['payment_status']); ?>">
                                <?php echo $ticket['payment_status']; ?>
                            </span>
                        </td>
                        <td class="no-print">
                            <div class="actions">
                                <a href="view_opd_ticket.php?id=<?php echo $ticket['id']; ?>" 
                                   class="btn btn-sm btn-primary" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="print_opd_ticket.php?ticket_id=<?php echo $ticket['id']; ?>" 
                                   target="_blank" class="btn btn-sm btn-secondary" title="Print Ticket">
                                    <i class="fas fa-print"></i>
                                </a>
                                <a href="edit_opd_ticket.php?id=<?php echo $ticket['id']; ?>" 
                                   class="btn btn-sm btn-warning" title="Edit Ticket">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($ticket['payment_status'] == 'Unpaid'): ?>
                                    <a href="mark_paid.php?ticket_id=<?php echo $ticket['id']; ?>" 
                                       class="btn btn-sm btn-success" title="Mark as Paid"
                                       onclick="return confirm('Mark this ticket as paid?')">
                                        <i class="fas fa-check"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if (mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 20px;">
                            No OPD tickets found. 
                            <a href="opd_registration.php">Register a new OPD patient</a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="pagination no-print">
            <?php if ($page > 1): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>">First</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">Prev</a>
            <?php endif; ?>
            
            <?php 
            $start = max(1, $page - 2);
            $end = min($total_pages, $page + 2);
            
            for ($i = $start; $i <= $end; $i++): 
            ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"
                   <?php echo $i == $page ? 'class="active"' : ''; ?>>
                   <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">Next</a>
                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $total_pages])); ?>">Last</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Print table function
        function printTable() {
            var printWindow = window.open('', '_blank');
            printWindow.document.write('<html><head><title>OPD Tickets Report</title>');
            printWindow.document.write('<style>');
            printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
            printWindow.document.write('h1 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }');
            printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
            printWindow.document.write('th, td { border: 1px solid #dee2e6; padding: 8px; text-align: left; }');
            printWindow.document.write('th { background-color: #007bff; color: white; }');
            printWindow.document.write('tr:nth-child(even) { background-color: #f8f9fa; }');
            printWindow.document.write('.ticket-no { font-weight: bold; color: #28a745; }');
            printWindow.document.write('.status-badge { padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: bold; }');
            printWindow.document.write('.status-paid { background: #d4edda; color: #155724; }');
            printWindow.document.write('.status-unpaid { background: #f8d7da; color: #721c24; }');
            printWindow.document.write('@media print { @page { size: landscape; } }');
            printWindow.document.write('</style>');
            printWindow.document.write('</head><body>');
            
            // Header
            printWindow.document.write('<h1>OPD Tickets Report</h1>');
            printWindow.document.write('<p><strong>Generated on:</strong> ' + new Date().toLocaleString() + '</p>');
            printWindow.document.write('<p><strong>Total Tickets:</strong> <?php echo $total_rows; ?></p>');
            
            // Clone table without action column
            var table = document.getElementById('opdTable').cloneNode(true);
            var actionCells = table.querySelectorAll('td.no-print, th.no-print');
            actionCells.forEach(cell => cell.remove());
            
            printWindow.document.write(table.outerHTML);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }
        
        // Auto-submit form when date changes
        document.querySelector('input[name="date"]')?.addEventListener('change', function() {
            if (this.value) {
                this.form.submit();
            }
        });
        
        // Auto-refresh page every 60 seconds for live updates
        setTimeout(() => {
            if (!document.hidden) {
                location.reload();
            }
        }, 60000);
    </script>
</body>
</html>