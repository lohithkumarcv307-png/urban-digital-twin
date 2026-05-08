<?php
require_once '../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issue_id = intval($_POST['id']);
    $status = sanitize($_POST['status']);
    
    $query = "UPDATE issues SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $status, $issue_id);
    
    if (mysqli_stmt_execute($stmt)) {
        header('Location: manage.php?success=1');
    } else {
        header('Location: manage.php?error=1');
    }
}
?>