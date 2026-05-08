<?php
require_once '../config/db.php';

$pending = getIssueCountByStatus('pending');
$in_progress = getIssueCountByStatus('in-progress');
$resolved = getIssueCountByStatus('resolved');
$rejected = getIssueCountByStatus('rejected');

$data = [
    'pending' => $pending,
    'inProgress' => $in_progress,
    'resolved' => $resolved,
    'rejected' => $rejected
];

header('Content-Type: application/json');
echo json_encode($data);
?>