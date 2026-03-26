<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Get specific report if ID is provided
if(isset($_GET['id'])) {
    $report_id = $_GET['id'];
    
    if($user_role == 'admin') {
        $query = "SELECT r.*, u.name as user_name, u.email, u.phone 
                  FROM reports r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $report_id);
    } else {
        $query = "SELECT * FROM reports WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $report_id, $user_id);
    }
    
    mysqli_stmt_execute($stmt);
    $report = mysqli_stmt_get_result($stmt);
    
    if(mysqli_num_rows($report) == 0) {
        header("Location: view_reports.php");
        exit();
    }
    
    $report = mysqli_fetch_assoc($report);
    $single_view = true;
} else {
    // Get all reports
    if($user_role == 'admin') {
        $query = "SELECT r.*, u.name as user_name FROM reports r 
                  JOIN users u ON r.user_id = u.id 
                  ORDER BY r.created_at DESC";
        $result = mysqli_query($conn, $query);
    } else {
        $query = "SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }
    $single_view = false;
}

include 'includes/header.php';
?>

<?php if($single_view): ?>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Report Details #<?php echo $report['id']; ?></h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Location:</strong>
                            <p><?php echo htmlspecialchars($report['location']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <strong>Category:</strong>
                            <p><span class="badge bg-info"><?php echo ucfirst(str_replace('_', ' ', $report['category'])); ?></span></p>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Status:</strong>
                        <p><span class="status-badge status-<?php echo $report['status']; ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $report['status'])); ?>
                        </span></p>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Description:</strong>
                        <p><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                    </div>
                    
                    <?php if($report['image_path']): ?>
                        <div class="mb-3">
                            <strong>Image:</strong>
                            <div class="mt-2">
                                <img src="<?php echo $report['image_path']; ?>" class="img-fluid rounded" style="max-height: 300px;">
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Reported On:</strong>
                            <p><?php echo date('F d, Y h:i A', strtotime($report['created_at'])); ?></p>
                        </div>
                        <?php if($report['resolved_at']): ?>
                            <div class="col-md-6">
                                <strong>Resolved On:</strong>
                                <p><?php echo date('F d, Y h:i A', strtotime($report['resolved_at'])); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if($user_role == 'admin'): ?>
                        <div class="mb-3">
                            <strong>Reported By:</strong>
                            <p><?php echo htmlspecialchars($report['user_name']); ?><br>
                            <small><?php echo $report['email']; ?> | <?php echo $report['phone']; ?></small></p>
                        </div>
                        
                        <form action="backend/update_status.php" method="POST" class="mt-3">
                            <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                            <div class="row">
                                <div class="col-md-8">
                                    <label for="status" class="form-label">Update Status</label>
                                    <select class="form-select" name="status" id="status">
                                        <option value="pending" <?php echo $report['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="assigned" <?php echo $report['status'] == 'assigned' ? 'selected' : ''; ?>>Assigned</option>
                                        <option value="in_progress" <?php echo $report['status'] == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="resolved" <?php echo $report['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                        <option value="rejected" <?php echo $report['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary mt-4">Update Status</button>
                                </div>
                            </div>
                        </form>
                        
                        <form action="backend/delete_report.php" method="POST" class="mt-3" onsubmit="return confirm('Are you sure you want to delete this report?');">
                            <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                            <button type="submit" class="btn btn-danger">Delete Report</button>
                        </form>
                    <?php endif; ?>
                    
                    <div class="mt-3">
                        <a href="view_reports.php" class="btn btn-secondary">Back to Reports</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">My Reports</h5>
                </div>
                <div class="card-body">
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Location</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($report = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td>#<?php echo $report['id']; ?></td>
                                            <td><?php echo htmlspecialchars(substr($report['location'], 0, 40)); ?></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <?php echo ucfirst(str_replace('_', ' ', $report['category'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="status-badge status-<?php echo $report['status']; ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $report['status'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
                                            <td>
                                                <a href="view_reports.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-info">View</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No reports found.</p>
                        <div class="text-center">
                            <a href="report_issue.php" class="btn btn-primary">Report Your First Issue</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>