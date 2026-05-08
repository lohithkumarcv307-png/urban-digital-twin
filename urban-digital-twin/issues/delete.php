<?php
require_once '../config/db.php';
requireAdmin();

if (isset($_GET['id'])) {
    $issue_id = intval($_GET['id']);
    
    // Get image path to delete file
    $query = "SELECT image_path FROM issues WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $issue_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $issue = mysqli_fetch_assoc($result);
    
    if ($issue && $issue['image_path']) {
        $image_file = '../' . $issue['image_path'];
        if (file_exists($image_file)) {
            unlink($image_file);
        }
    }
    
    // Delete issue
    $delete_query = "DELETE FROM issues WHERE id = ?";
    $delete_stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($delete_stmt, "i", $issue_id);
    
    if (mysqli_stmt_execute($delete_stmt)) {
        header('Location: manage.php?deleted=1');
    } else {
        header('Location: manage.php?error=1');
    }
} else {
    header('Location: manage.php');
}
?>