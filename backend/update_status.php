<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $report_id = $_POST['report_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $resolved_at = ($status == 'resolved') ? date('Y-m-d H:i:s') : NULL;
    
    $query = "UPDATE reports SET status = ?, resolved_at = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssi", $status, $resolved_at, $report_id);
    
    if(mysqli_stmt_execute($stmt)) {
        // Create notification
        $query = "SELECT user_id FROM reports WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $report_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $report = mysqli_fetch_assoc($result);
        
        $message = "Your report #$report_id status has been updated to " . ucfirst(str_replace('_', ' ', $status));
        $query = "INSERT INTO notifications (user_id, report_id, message) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "iis", $report['user_id'], $report_id, $message);
        mysqli_stmt_execute($stmt);
        
        $_SESSION['success'] = "Report status updated successfully!";
    } else {
        $_SESSION['error'] = "Failed to update status.";
    }
    
    header("Location: ../view_reports.php?id=" . $report_id);
    exit();
} else {
    header("Location: ../view_reports.php");
    exit();
}
?>