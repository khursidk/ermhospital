<?php
require_once './config/database.php';

if (!is_logged_in()) {
    redirect('login.php');
}

if (!isset($_GET['ticket_id']) || empty($_GET['ticket_id'])) {
    redirect('opd_tickets.php');
}

$ticket_id = clean_input($_GET['ticket_id']);

// Update payment status
$query = "UPDATE opd_tickets SET payment_status = 'Paid' WHERE id = '$ticket_id'";
if (mysqli_query($conn, $query)) {
    header("Location: view_opd_ticket.php?id=$ticket_id&status=paid");
} else {
    echo "Error: " . mysqli_error($conn);
}