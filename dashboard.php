<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Get statistics
if($user_role == 'admin') {
    $query = "SELECT COUNT(*) as total FROM reports";
    $result = mysqli_query($conn, $query);
    $total = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as pending FROM reports WHERE status = 'pending'";
    $result = mysqli_query($conn, $query);
    $pending = mysqli_fetch_assoc($result)['pending'];
    
    $query = "SELECT COUNT(*) as in_progress FROM reports WHERE status = 'in_progress'";
    $result = mysqli_query($conn, $query);
    $in_progress = mysqli_fetch_assoc($result)['in_progress'];
    
    $query = "SELECT COUNT(*) as resolved FROM reports WHERE status = 'resolved'";
    $result = mysqli_query($conn, $query);
    $resolved = mysqli_fetch_assoc($result)['resolved'];
    
    // Recent reports
    $query = "SELECT r.*, u.name as user_name FROM reports r 
              JOIN users u ON r.user_id = u.id 
              ORDER BY r.created_at DESC LIMIT 10";
    $recent_reports = mysqli_query($conn, $query);
} else {
    $query = "SELECT COUNT(*) as total FROM reports WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $total = mysqli_fetch_assoc($result)['total'];
    
    $query = "SELECT COUNT(*) as pending FROM reports WHERE user_id = ? AND status = 'pending'";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $pending = mysqli_fetch_assoc($result)['pending'];
    
    $query = "SELECT COUNT(*) as in_progress FROM reports WHERE user_id = ? AND status = 'in_progress'";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $in_progress = mysqli_fetch_assoc($result)['in_progress'];
    
    $query = "SELECT COUNT(*) as resolved FROM reports WHERE user_id = ? AND status = 'resolved'";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $resolved = mysqli_fetch_assoc($result)['resolved'];
    
    // Recent reports for user
    $query = "SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $recent_reports = mysqli_stmt_get_result($stmt);
}

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="text-white">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
        <p class="text-white">Dashboard Overview</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <i class="fas fa-clipboard-list text-primary"></i>
            <h3><?php echo $total; ?></h3>
            <p class="text-muted mb-0">Total Reports</p>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <i class="fas fa-clock text-warning"></i>
            <h3><?php echo $pending; ?></h3>
            <p class="text-muted mb-0">Pending</p>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <i class="fas fa-spinner text-info"></i>
            <h3><?php echo $in_progress; ?></h3>
            <p class="text-muted mb-0">In Progress</p>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="dashboard-card">
            <i class="fas fa-check-circle text-success"></i>
            <h3><?php echo $resolved; ?></h3>
            <p class="text-muted mb-0">Resolved</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Recent Reports</h5>
            </div>
            <div class="card-body">
                <?php if(mysqli_num_rows($recent_reports) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <?php if($user_role == 'admin'): ?>
                                        <th>Reported By</th>
                                    <?php endif; ?>
                                    <th>Location</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($report = mysqli_fetch_assoc($recent_reports)): ?>
                                    <tr>
                                        <td>#<?php echo $report['id']; ?></td>
                                        <?php if($user_role == 'admin'): ?>
                                            <td><?php echo htmlspecialchars($report['user_name']); ?></td>
                                        <?php endif; ?>
                                        <td><?php echo htmlspecialchars(substr($report['location'], 0, 30)); ?></td>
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
                                            <a href="view_reports.php?id=<?php echo $report['id']; ?>" class="btn btn-sm btn-info">
                                                View
                                            </a>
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

<?php include 'includes/footer.php'; ?>