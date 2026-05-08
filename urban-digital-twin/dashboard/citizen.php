<?php
require_once '../config/db.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Get user's issues
$query = "SELECT * FROM issues WHERE user_id = ? ORDER BY created_at DESC LIMIT 10";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$my_issues = mysqli_stmt_get_result($stmt);

// Get statistics
$total_my_issues = mysqli_num_rows($my_issues);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-flag-checkered"></i>
        </div>
        <div class="stat-info">
            <h3>My Reports</h3>
            <div class="stat-number"><?php echo $total_my_issues; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #4caf50, #45a049);">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>Resolved</h3>
            <div class="stat-number">
                <?php
                $resolved_query = "SELECT COUNT(*) as count FROM issues WHERE user_id = ? AND status = 'resolved'";
                $stmt = mysqli_prepare($conn, $resolved_query);
                mysqli_stmt_bind_param($stmt, "i", $user_id);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $resolved = mysqli_fetch_assoc($result);
                echo $resolved['count'];
                ?>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ff9800, #f57c00);">
            <i class="fas fa-hourglass-half"></i>
        </div>
        <div class="stat-info">
            <h3>Pending</h3>
            <div class="stat-number">
                <?php
                $pending_query = "SELECT COUNT(*) as count FROM issues WHERE user_id = ? AND status IN ('pending', 'in-progress')";
                $stmt = mysqli_prepare($conn, $pending_query);
                mysqli_stmt_bind_param($stmt, "i", $user_id);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $pending = mysqli_fetch_assoc($result);
                echo $pending['count'];
                ?>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #9c27b0, #7b1fa2);">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <h3>Response Rate</h3>
            <div class="stat-number">
                <?php
                if ($total_my_issues > 0) {
                    $resolved_count = $resolved['count'];
                    $rate = round(($resolved_count / $total_my_issues) * 100);
                    echo $rate . '%';
                } else {
                    echo '0%';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<div class="text-center mb-4">
    <a href="/urban-digital-twin/issues/create.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Report New Issue
    </a>
</div>

<div class="data-table">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Reported Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($my_issues) > 0): ?>
                <?php while($issue = mysqli_fetch_assoc($my_issues)): ?>
                <tr>
                    <td>#<?php echo $issue['id']; ?></td>
                    <td><?php echo htmlspecialchars($issue['title']); ?></td>
                    <td><?php echo htmlspecialchars($issue['category']); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo $issue['status']; ?>">
                            <?php echo ucfirst($issue['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($issue['created_at'])); ?></td>
                    <td>
                        <a href="/urban-digital-twin/issues/view.php?id=<?php echo $issue['id']; ?>" 
                           class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">No issues reported yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>