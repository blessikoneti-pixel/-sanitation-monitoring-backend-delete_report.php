<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireLogin();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : NULL;
    $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : NULL;
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Handle image upload
    $image_path = NULL;
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        if(!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $file_name = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $file_name;
        
        // Check file size (5MB max)
        if($_FILES['image']['size'] <= 5 * 1024 * 1024) {
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if(in_array(strtolower($file_extension), $allowed_types)) {
                if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $image_path = "uploads/" . $file_name;
                } else {
                    $_SESSION['error'] = "Failed to upload image.";
                    header("Location: ../report_issue.php");
                    exit();
                }
            } else {
                $_SESSION['error'] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
                header("Location: ../report_issue.php");
                exit();
            }
        } else {
            $_SESSION['error'] = "File size must be less than 5MB.";
            header("Location: ../report_issue.php");
            exit();
        }
    }
    
    // Insert report
    $query = "INSERT INTO reports (user_id, location, latitude, longitude, category, description, image_path) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "isddsss", $user_id, $location, $latitude, $longitude, $category, $description, $image_path);
    
    if(mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Report submitted successfully!";
        header("Location: ../dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Failed to submit report. Please try again.";
        header("Location: ../report_issue.php");
        exit();
    }
} else {
    header("Location: ../report_issue.php");
    exit();
}
?>