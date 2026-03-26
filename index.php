<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
include 'includes/header.php';
?>

<div class="row">
    <div class="col-lg-8 mx-auto text-center mb-5">
        <h1 class="display-4 text-white mb-4">Welcome to Sanitation Monitoring System</h1>
        <p class="lead text-white">Report sanitation issues in your area and help us keep our community clean and healthy</p>
        <?php if(!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-primary btn-lg me-3">Get Started</a>
            <a href="login.php" class="btn btn-outline-light btn-lg">Login</a>
        <?php else: ?>
            <a href="report_issue.php" class="btn btn-primary btn-lg">Report an Issue</a>
        <?php endif; ?>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-trash-alt fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Report Issues</h5>
                <p class="card-text">Easily report garbage, drainage, or other sanitation issues in your neighborhood</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                <h5 class="card-title">Track Progress</h5>
                <p class="card-text">Monitor the status of your reported issues and see real-time updates</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-users fa-3x text-info mb-3"></i>
                <h5 class="card-title">Community Driven</h5>
                <p class="card-text">Join hands with your community to maintain cleanliness and hygiene</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">How It Works</h5>
            </div>
            <div class="card-body">
                <div class="d-flex mb-3">
                    <div class="me-3">
                        <i class="fas fa-1-circle fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6>Register an Account</h6>
                        <p class="text-muted">Create your free account to start reporting issues</p>
                    </div>
                </div>
                <div class="d-flex mb-3">
                    <div class="me-3">
                        <i class="fas fa-2-circle fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6>Report Sanitation Issues</h6>
                        <p class="text-muted">Submit details, location, and photos of the problem</p>
                    </div>
                </div>
                <div class="d-flex mb-3">
                    <div class="me-3">
                        <i class="fas fa-3-circle fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6>Track Resolution Status</h6>
                        <p class="text-muted">Monitor progress until the issue is resolved</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <?php
                $totalReports = getTotalReports();
                $resolvedReports = getReportCountByStatus('resolved');
                $pendingReports = getReportCountByStatus('pending');
                ?>
                <div class="mb-3">
                    <h6>Total Reports: <?php echo $totalReports; ?></h6>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: <?php echo $totalReports > 0 ? ($resolvedReports/$totalReports)*100 : 0; ?>%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <h6>Resolved: <?php echo $resolvedReports; ?></h6>
                </div>
                <div class="mb-3">
                    <h6>Pending: <?php echo $pendingReports; ?></h6>
                </div>
                <p class="text-muted mt-3">Join our community in making our city cleaner and healthier</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>