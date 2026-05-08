<?php
require_once '../config/db.php';
requireAdmin();

// Get statistics
$total_issues = getIssueCountByStatus();
$pending_issues = getIssueCountByStatus('pending');
$in_progress_issues = getIssueCountByStatus('in-progress');
$resolved_issues = getIssueCountByStatus('resolved');

// Get recent issues
$query = "SELECT i.*, u.name as citizen_name 
          FROM issues i 
          JOIN users u ON i.user_id = u.id 
          ORDER BY i.created_at DESC 
          LIMIT 10";
$recent_issues = mysqli_query($conn, $query);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-info">
            <h3>Total Issues</h3>
            <div class="stat-number"><?php echo $total_issues; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ff9800, #f57c00);">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>Pending Issues</h3>
            <div class="stat-number"><?php echo $pending_issues; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #2196f3, #1976d2);">
            <i class="fas fa-spinner"></i>
        </div>
        <div class="stat-info">
            <h3>In Progress</h3>
            <div class="stat-number"><?php echo $in_progress_issues; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #4caf50, #45a049);">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>Resolved Issues</h3>
            <div class="stat-number"><?php echo $resolved_issues; ?></div>
        </div>
    </div>
</div>

<div class="data-table">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Citizen</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Reported Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($issue = mysqli_fetch_assoc($recent_issues)): ?>
            <tr>
                <td>#<?php echo $issue['id']; ?></td>
                <td><?php echo htmlspecialchars($issue['citizen_name']); ?></td>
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
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>