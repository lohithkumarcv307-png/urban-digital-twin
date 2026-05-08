<?php
require_once '../config/db.php';

// Only allow local access for security
$errors = [];
$success = [];

// Reset admin password
$admin_email = 'admin@gmail.com';
$admin_password = 'admin123';
$hashed_admin = password_hash($admin_password, PASSWORD_DEFAULT);

$check_admin = "SELECT id FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $check_admin);
mysqli_stmt_bind_param($stmt, "s", $admin_email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    $update_admin = "UPDATE users SET password = ? WHERE email = ?";
    $update_stmt = mysqli_prepare($conn, $update_admin);
    mysqli_stmt_bind_param($update_stmt, "ss", $hashed_admin, $admin_email);
    if (mysqli_stmt_execute($update_stmt)) {
        $success[] = "Admin password reset successfully!";
    } else {
        $errors[] = "Failed to reset admin password.";
    }
} else {
    // Insert admin if not exists
    $insert_admin = "INSERT INTO users (name, email, password, role) VALUES ('Admin User', ?, ?, 'admin')";
    $insert_stmt = mysqli_prepare($conn, $insert_admin);
    mysqli_stmt_bind_param($insert_stmt, "ss", $admin_email, $hashed_admin);
    if (mysqli_stmt_execute($insert_stmt)) {
        $success[] = "Admin user created successfully!";
    } else {
        $errors[] = "Failed to create admin user.";
    }
}

// Reset citizen password
$citizen_email = 'citizen@example.com';
$citizen_password = 'citizen123';
$hashed_citizen = password_hash($citizen_password, PASSWORD_DEFAULT);

$check_citizen = "SELECT id FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $check_citizen);
mysqli_stmt_bind_param($stmt, "s", $citizen_email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    $update_citizen = "UPDATE users SET password = ? WHERE email = ?";
    $update_stmt = mysqli_prepare($conn, $update_citizen);
    mysqli_stmt_bind_param($update_stmt, "ss", $hashed_citizen, $citizen_email);
    if (mysqli_stmt_execute($update_stmt)) {
        $success[] = "Citizen password reset successfully!";
    } else {
        $errors[] = "Failed to reset citizen password.";
    }
} else {
    // Insert citizen if not exists
    $insert_citizen = "INSERT INTO users (name, email, password, role) VALUES ('Demo Citizen', ?, ?, 'citizen')";
    $insert_stmt = mysqli_prepare($conn, $insert_citizen);
    mysqli_stmt_bind_param($insert_stmt, "ss", $citizen_email, $hashed_citizen);
    if (mysqli_stmt_execute($insert_stmt)) {
        $success[] = "Citizen user created successfully!";
    } else {
        $errors[] = "Failed to create citizen user.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Passwords - Urban Digital Twin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 50px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .credentials {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #4361ee, #3f37c9);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Password Reset Tool</h1>
        
        <?php if (!empty($errors)): ?>
            <?php foreach($errors as $error): ?>
                <div class="alert-danger">❌ <?php echo $error; ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <?php foreach($success as $msg): ?>
                <div class="alert-success">✅ <?php echo $msg; ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <div class="credentials">
            <h4>📋 Login Credentials</h4>
            <hr>
            <p><strong>👑 Administrator:</strong></p>
            <ul>
                <li>Email: <code>admin@gmail.com</code></li>
                <li>Password: <code>admin123</code></li>
            </ul>
            <p><strong>👤 Citizen:</strong></p>
            <ul>
                <li>Email: <code>citizen@example.com</code></li>
                <li>Password: <code>citizen123</code></li>
            </ul>
        </div>
        
        <a href="login.php" class="btn" style="display: block; text-align: center;">
            🚀 Go to Login Page
        </a>
        
        <div class="text-center mt-3">
            <small class="text-muted">⚠️ For security, delete this file after use.</small>
        </div>
    </div>
</body>
</html>