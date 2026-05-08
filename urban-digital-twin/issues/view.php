<?php
require_once '../config/db.php';
requireLogin();

$issue_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];
$is_admin = isAdmin();

if ($is_admin) {
    $query = "SELECT i.*, u.name as citizen_name, u.email as citizen_email 
              FROM issues i 
              JOIN users u ON i.user_id = u.id 
              WHERE i.id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $issue_id);
} else {
    $query = "SELECT * FROM issues WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $issue_id, $user_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$issue = mysqli_fetch_assoc($result);

if (!$issue) {
    header('Location: /urban-digital-twin/dashboard/citizen.php');
    exit();
}
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="issue-form-container">
    <h3>Issue Details</h3>
    
    <div class="form-group">
        <label>Issue ID</label>
        <p><strong>#<?php echo $issue['id']; ?></strong></p>
    </div>
    
    <div class="form-group">
        <label>Title</label>
        <p><?php echo htmlspecialchars($issue['title']); ?></p>
    </div>
    
    <div class="form-group">
        <label>Category</label>
        <p><?php echo htmlspecialchars($issue['category']); ?></p>
    </div>
    
    <div class="form-group">
        <label>Description</label>
        <p><?php echo nl2br(htmlspecialchars($issue['description'])); ?></p>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label>Latitude</label>
            <p><?php echo $issue['latitude']; ?></p>
        </div>
        
        <div class="form-group">
            <label>Longitude</label>
            <p><?php echo $issue['longitude']; ?></p>
        </div>
    </div>
    
    <div class="form-group">
        <label>Status</label>
        <p>
            <span class="status-badge status-<?php echo $issue['status']; ?>">
                <?php echo ucfirst($issue['status']); ?>
            </span>
        </p>
    </div>
    
    <?php if ($issue['image_path']): ?>
    <div class="form-group">
        <label>Image</label>
        <div>
            <img src="/urban-digital-twin/<?php echo $issue['image_path']; ?>" 
                 style="max-width: 100%; max-height: 400px;">
        </div>
    </div>
    <?php endif; ?>
    
    <div class="form-group">
        <label>Reported On</label>
        <p><?php echo date('F d, Y h:i A', strtotime($issue['created_at'])); ?></p>
    </div>
    
    <div class="form-group">
        <label>Last Updated</label>
        <p><?php echo date('F d, Y h:i A', strtotime($issue['updated_at'])); ?></p>
    </div>
    
    <div id="map" style="height: 400px;"></div>
    
    <div class="mt-3">
        <a href="javascript:history.back()" class="btn btn-secondary">Go Back</a>
        <?php if ($is_admin): ?>
            <a href="/urban-digital-twin/issues/manage.php" class="btn btn-primary">Manage Issues</a>
        <?php endif; ?>
    </div>
</div>

<script>
function initMap() {
    const map = L.map('map').setView([<?php echo $issue['latitude']; ?>, <?php echo $issue['longitude']; ?>], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([<?php echo $issue['latitude']; ?>, <?php echo $issue['longitude']; ?>]).addTo(map)
        .bindPopup('<?php echo htmlspecialchars($issue['title']); ?>')
        .openPopup();
}
</script>

<?php include '../includes/footer.php'; ?>