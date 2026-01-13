<?php
require_once '../config/database.php';  

if (!is_logged_in()) {
    redirect('login.php');
}

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    redirect('patients_list.php');
}

$id = clean_input($_GET['id']);
$status = clean_input($_GET['status']);

// Validate status
$allowed_statuses = ['Active', 'Inactive', 'Deleted'];
if (!in_array($status, $allowed_statuses)) {
    die("Invalid status");
}

// Update status
$query = "UPDATE patients SET status = '$status' WHERE id = '$id'";

if (mysqli_query($conn, $query)) {
    // Redirect back to view page
    header("Location: view_patient.php?id=$id&status=updated");
} else {
    echo "Error updating status: " . mysqli_error($conn);
}