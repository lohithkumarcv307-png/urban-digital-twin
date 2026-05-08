<?php
header('Content-Type: application/json');
require_once '../config/db.php';

// Query to get all issues with citizen names
$query = "SELECT i.*, u.name as citizen_name 
          FROM issues i 
          JOIN users u ON i.user_id = u.id 
          ORDER BY i.created_at DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode(['error' => 'Database query failed: ' . mysqli_error($conn)]);
    exit;
}

$issues = [];
while ($row = mysqli_fetch_assoc($result)) {
    $issues[] = [
        'id' => (int)$row['id'],
        'title' => htmlspecialchars($row['title']),
        'description' => htmlspecialchars($row['description']),
        'category' => htmlspecialchars($row['category']),
        'latitude' => (float)$row['latitude'],
        'longitude' => (float)$row['longitude'],
        'status' => $row['status'],
        'citizen_name' => htmlspecialchars($row['citizen_name']),
        'created_at' => $row['created_at'],
        'image_path' => $row['image_path']
    ];
}

echo json_encode($issues);
?>