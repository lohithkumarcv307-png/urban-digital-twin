<?php
require_once '../config/db.php';
requireAdmin();

$query = "SELECT i.*, u.name as citizen_name 
          FROM issues i 
          JOIN users u ON i.user_id = u.id 
          ORDER BY i.created_at DESC";
$issues = mysqli_query($conn, $query);
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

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
            <?php while($issue = mysqli_fetch_assoc($issues)): ?>
            <tr>
                <td>#<?php echo $issue['id']; ?></td>
                <td><?php echo htmlspecialchars($issue['citizen_name']); ?></td>
                <td><?php echo htmlspecialchars($issue['title']); ?></td>
                <td><?php echo htmlspecialchars($issue['category']); ?></td>
                <td>
                    <select onchange="updateIssueStatus(<?php echo $issue['id']; ?>, this.value)" 
                            class="form-control">
                        <option value="pending" <?php echo $issue['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="in-progress" <?php echo $issue['status'] == 'in-progress' ? 'selected' : ''; ?>>In Progress</option>
                        <option value="resolved" <?php echo $issue['status'] == 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                        <option value="rejected" <?php echo $issue['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </td>
                <td><?php echo date('M d, Y', strtotime($issue['created_at'])); ?></td>
                <td>
                    <a href="/urban-digital-twin/issues/view.php?id=<?php echo $issue['id']; ?>" 
                       class="btn btn-sm btn-primary">View</a>
                    <button onclick="confirmDelete(<?php echo $issue['id']; ?>)" 
                            class="btn btn-sm btn-danger">Delete</button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>