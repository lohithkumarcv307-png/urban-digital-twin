<?php
require_once '../config/db.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Get all user issues
$query = "SELECT * FROM issues WHERE user_id = ? ORDER BY created_at DESC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$my_issues = mysqli_stmt_get_result($stmt);

// Get statistics
$total_issues = mysqli_num_rows($my_issues);

// Reset pointer to use again
mysqli_data_seek($my_issues, 0);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-flag-checkered"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Reports</h3>
                    <div class="stat-number"><?php echo $total_issues; ?></div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #4caf50, #45a049);">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Resolved</h3>
                    <div class="stat-number">
                        <?php
                        $resolved_query = "SELECT COUNT(*) as count FROM issues WHERE user_id = ? AND status = 'resolved'";
                        $stmt_resolved = mysqli_prepare($conn, $resolved_query);
                        mysqli_stmt_bind_param($stmt_resolved, "i", $user_id);
                        mysqli_stmt_execute($stmt_resolved);
                        $result_resolved = mysqli_stmt_get_result($stmt_resolved);
                        $resolved = mysqli_fetch_assoc($result_resolved);
                        echo $resolved['count'];
                        ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #ff9800, #f57c00);">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="stat-info">
                    <h3>In Progress</h3>
                    <div class="stat-number">
                        <?php
                        $progress_query = "SELECT COUNT(*) as count FROM issues WHERE user_id = ? AND status = 'in-progress'";
                        $stmt_progress = mysqli_prepare($conn, $progress_query);
                        mysqli_stmt_bind_param($stmt_progress, "i", $user_id);
                        mysqli_stmt_execute($stmt_progress);
                        $result_progress = mysqli_stmt_get_result($stmt_progress);
                        $progress = mysqli_fetch_assoc($result_progress);
                        echo $progress['count'];
                        ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f44336, #d32f2f);">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>Pending</h3>
                    <div class="stat-number">
                        <?php
                        $pending_query = "SELECT COUNT(*) as count FROM issues WHERE user_id = ? AND status = 'pending'";
                        $stmt_pending = mysqli_prepare($conn, $pending_query);
                        mysqli_stmt_bind_param($stmt_pending, "i", $user_id);
                        mysqli_stmt_execute($stmt_pending);
                        $result_pending = mysqli_stmt_get_result($stmt_pending);
                        $pending = mysqli_fetch_assoc($result_pending);
                        echo $pending['count'];
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Report New Issue Button -->
    <div class="text-center mb-4">
        <a href="/urban-digital-twin/issues/create.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Report New Issue
        </a>
    </div>
    
    <!-- Issues Table -->
    <div class="data-table">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Reported Date</th>
                    <th>Last Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($my_issues) > 0): ?>
                    <?php while($issue = mysqli_fetch_assoc($my_issues)): ?>
                    <tr>
                        <td>#<?php echo $issue['id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($issue['title']); ?></strong>
                            <br>
                            <small class="text-muted"><?php echo substr(htmlspecialchars($issue['description']), 0, 50); ?>...</small>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                <?php echo htmlspecialchars($issue['category']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $issue['status']; ?>">
                                <?php 
                                $status_labels = [
                                    'pending' => 'Pending',
                                    'in-progress' => 'In Progress',
                                    'resolved' => 'Resolved',
                                    'rejected' => 'Rejected'
                                ];
                                echo $status_labels[$issue['status']];
                                ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y h:i A', strtotime($issue['created_at'])); ?></td>
                        <td><?php echo date('M d, Y', strtotime($issue['updated_at'])); ?></td>
                        <td>
                            <a href="/urban-digital-twin/issues/view.php?id=<?php echo $issue['id']; ?>" 
                               class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle"></i> 
                                You haven't reported any issues yet.
                                <br>
                                <a href="/urban-digital-twin/issues/create.php" class="btn btn-primary mt-2">
                                    Report Your First Issue
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.container-fluid {
    padding: 20px;
}

.stat-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #4361ee, #3f37c9);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
}

.stat-icon i {
    font-size: 24px;
    color: white;
}

.stat-info h3 {
    font-size: 14px;
    color: #6c757d;
    margin-bottom: 5px;
}

.stat-number {
    font-size: 28px;
    font-weight: bold;
    color: #1a1a2e;
}

.table {
    margin-bottom: 0;
}

.table th {
    background: linear-gradient(135deg, #4361ee, #3f37c9);
    color: white;
    border: none;
    padding: 15px;
}

.table td {
    padding: 15px;
    vertical-align: middle;
}

.badge {
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 12px;
}

.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-in-progress {
    background: #cce5ff;
    color: #004085;
}

.status-resolved {
    background: #d4edda;
    color: #155724;
}

.status-rejected {
    background: #f8d7da;
    color: #721c24;
}

.btn-primary {
    background: linear-gradient(135deg, #4361ee, #3f37c9);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #3f37c9, #4361ee);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
}

@media (max-width: 768px) {
    .table {
        font-size: 12px;
    }
    
    .table td, .table th {
        padding: 10px;
    }
    
    .btn-sm {
        padding: 3px 8px;
        font-size: 11px;
    }
}
</style>

<?php include '../includes/footer.php'; ?>