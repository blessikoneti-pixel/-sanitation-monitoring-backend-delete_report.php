<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $report_id = $_POST['report_id'];
    
    // Get image path to delete file
    $query = "SELECT image_path FROM reports WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $report_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $report = mysqli_fetch_assoc($result);
    
    // Delete image file if exists
    if($report['image_path'] && file_exists("../" . $report['image_path'])) {
        unlink("../" . $report['image_path']);
    }
    
    // Delete report
    $query = "DELETE FROM reports WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $report_id);
    
    if(mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Report deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete report.";
    }
    
    header("Location: ../view_reports.php");
    exit();
} else {
    header("Location: ../view_reports.php");
    exit();
}
?>