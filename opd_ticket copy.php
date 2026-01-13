<?php
require_once './config/database.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$format = $_GET['format'] ?? 'excel';

// Get filtered data (same query as opd_tickets.php)
$where = "WHERE 1=1";
// ... (same filter logic as opd_tickets.php)

$query = "SELECT t.ticket_no, t.visit_date, t.visit_time, 
          p.name as patient_name, p.uhid, p.mobile_number,
          d.full_name as doctor_name, d.specialization,
          t.consultation_fee, t.payment_mode, t.payment_amount, t.payment_status
          FROM opd_tickets t 
          JOIN patients p ON t.patient_id = p.id 
          JOIN doctors d ON t.doctor_id = d.id 
          $where 
          ORDER BY t.visit_date DESC, t.visit_time DESC";

$result = mysqli_query($conn, $query);

if ($format == 'excel') {
    // Excel Export
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="opd_tickets_' . date('Ymd') . '.xls"');
    
    echo "<table border='1'>";
    echo "<tr>
            <th>Ticket No</th>
            <th>Date</th>
            <th>Time</th>
            <th>Patient Name</th>
            <th>UHID</th>
            <th>Mobile</th>
            <th>Doctor</th>
            <th>Specialization</th>
            <th>Consultation Fee</th>
            <th>Payment Mode</th>
            <th>Amount Paid</th>
            <th>Status</th>
          </tr>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['ticket_no'] . "</td>";
        echo "<td>" . $row['visit_date'] . "</td>";
        echo "<td>" . $row['visit_time'] . "</td>";
        echo "<td>" . $row['patient_name'] . "</td>";
        echo "<td>" . $row['uhid'] . "</td>";
        echo "<td>" . $row['mobile_number'] . "</td>";
        echo "<td>" . $row['doctor_name'] . "</td>";
        echo "<td>" . $row['specialization'] . "</td>";
        echo "<td>" . $row['consultation_fee'] . "</td>";
        echo "<td>" . $row['payment_mode'] . "</td>";
        echo "<td>" . $row['payment_amount'] . "</td>";
        echo "<td>" . $row['payment_status'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
// For PDF export, you can use TCPDF as shown earlier