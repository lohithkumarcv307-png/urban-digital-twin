<?php
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /urban-digital-twin/auth/login.php');
        exit();
    }
}

function checkAdmin() {
    checkAuth();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: /urban-digital-twin/dashboard/citizen.php');
        exit();
    }
}

function checkCitizen() {
    checkAuth();
    if ($_SESSION['role'] !== 'citizen') {
        header('Location: /urban-digital-twin/dashboard/admin.php');
        exit();
    }
}
?>