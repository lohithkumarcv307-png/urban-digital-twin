<?php
require_once '../config/db.php';
requireAdmin();

// Get statistics for different time periods
$total_issues = getIssueCountByStatus();

// Get category distribution
$category_query = "SELECT category, COUNT(*) as count FROM issues GROUP BY category";
$category_result = mysqli_query($conn, $category_query);
$categories = [];
while ($row = mysqli_fetch_assoc($category_result)) {
    $categories[] = $row;
}

// Get monthly trends
$monthly_query = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
                  FROM issues 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                  GROUP BY month 
                  ORDER BY month DESC";
$monthly_result = mysqli_query($conn, $monthly_query);
$monthly_data = [];
while ($row = mysqli_fetch_assoc($monthly_result)) {
    $monthly_data[] = $row;
}

// Get status distribution
$pending = getIssueCountByStatus('pending');
$in_progress = getIssueCountByStatus('in-progress');
$resolved = getIssueCountByStatus('resolved');
$rejected = getIssueCountByStatus('rejected');

// Calculate resolution rate
$resolved_rate = $total_issues > 0 ? round(($resolved / $total_issues) * 100, 2) : 0;
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-chart-pie"></i>
        </div>
        <div class="stat-info">
            <h3>Resolution Rate</h3>
            <div class="stat-number"><?php echo $resolved_rate; ?>%</div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ff9800, #f57c00);">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>Open Issues</h3>
            <div class="stat-number"><?php echo $pending + $in_progress; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #4caf50, #45a049);">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>Completed</h3>
            <div class="stat-number"><?php echo $resolved; ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #2196f3, #1976d2);">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <h3>Avg. Response Time</h3>
            <div class="stat-number">3.5 days</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="data-table" style="padding: 20px;">
            <h4>Issue Status Distribution</h4>
            <canvas id="statusChart" style="height: 300px;"></canvas>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="data-table" style="padding: 20px;">
            <h4>Category Distribution</h4>
            <canvas id="categoryChart" style="height: 300px;"></canvas>
        </div>
    </div>
</div>

<div class="data-table mt-4" style="padding: 20px;">
    <h4>Monthly Issue Trends (Last 6 Months)</h4>
    <canvas id="trendsChart" style="height: 300px;"></canvas>
</div>

<script>
// Status Distribution Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'In Progress', 'Resolved', 'Rejected'],
        datasets: [{
            data: [<?php echo $pending; ?>, <?php echo $in_progress; ?>, <?php echo $resolved; ?>, <?php echo $rejected; ?>],
            backgroundColor: ['#ff9800', '#2196f3', '#4caf50', '#f44336'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Category Distribution Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryLabels = <?php echo json_encode(array_column($categories, 'category')); ?>;
const categoryCounts = <?php echo json_encode(array_column($categories, 'count')); ?>;

new Chart(categoryCtx, {
    type: 'bar',
    data: {
        labels: categoryLabels,
        datasets: [{
            label: 'Number of Issues',
            data: categoryCounts,
            backgroundColor: '#4361ee',
            borderRadius: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Monthly Trends Chart
const trendsCtx = document.getElementById('trendsChart').getContext('2d');
const monthlyLabels = <?php echo json_encode(array_reverse(array_column($monthly_data, 'month'))); ?>;
const monthlyCounts = <?php echo json_encode(array_reverse(array_column($monthly_data, 'count'))); ?>;

new Chart(trendsCtx, {
    type: 'line',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Issues Reported',
            data: monthlyCounts,
            borderColor: '#4361ee',
            backgroundColor: 'rgba(67, 97, 238, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>