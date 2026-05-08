<?php
require_once '../config/db.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: /urban-digital-twin/dashboard/admin.php');
    } else {
        header('Location: /urban-digital-twin/dashboard/citizen.php');
    }
    exit();
}

$error = '';
$success = '';
$step = 1; // 1: email form, 2: verification code, 3: reset password

// Start session for storing verification code
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Step 1: Request password reset
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'send_code') {
        $email = sanitize($_POST['email']);
        
        // Check if email exists
        $query = "SELECT id, name FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            // Generate 6-digit verification code
            $verification_code = sprintf("%06d", mt_rand(1, 999999));
            
            // Store in session
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_code'] = $verification_code;
            $_SESSION['reset_code_expiry'] = time() + 900; // 15 minutes expiry
            $_SESSION['reset_user_id'] = $user['id'];
            $_SESSION['reset_user_name'] = $user['name'];
            
            // In a real application, you would send email here
            // For demo purposes, we'll display the code on screen
            $_SESSION['demo_code'] = $verification_code;
            
            $step = 2;
            $success = "A verification code has been sent to your email address.";
        } else {
            $error = "Email address not found in our records.";
        }
    }
    
    // Step 2: Verify code
    elseif ($_POST['action'] === 'verify_code') {
        $verification_code = sanitize($_POST['verification_code']);
        
        if (!isset($_SESSION['reset_code']) || !isset($_SESSION['reset_code_expiry'])) {
            $error = "Session expired. Please try again.";
            $step = 1;
        } elseif (time() > $_SESSION['reset_code_expiry']) {
            $error = "Verification code has expired. Please request a new one.";
            $step = 1;
            unset($_SESSION['reset_code'], $_SESSION['reset_code_expiry']);
        } elseif ($verification_code == $_SESSION['reset_code']) {
            $step = 3;
            $success = "Code verified! Please enter your new password.";
        } else {
            $error = "Invalid verification code. Please try again.";
        }
    }
    
    // Step 3: Reset password
    elseif ($_POST['action'] === 'reset_password') {
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (strlen($new_password) < 6) {
            $error = "Password must be at least 6 characters long.";
        } elseif ($new_password !== $confirm_password) {
            $error = "Passwords do not match.";
        } elseif (!isset($_SESSION['reset_user_id'])) {
            $error = "Session expired. Please try again.";
            $step = 1;
        } else {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $user_id = $_SESSION['reset_user_id'];
            
            $query = "UPDATE users SET password = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "si", $hashed_password, $user_id);
            
            if (mysqli_stmt_execute($stmt)) {
                // Clear session variables
                unset($_SESSION['reset_email'], $_SESSION['reset_code'], $_SESSION['reset_code_expiry'], 
                      $_SESSION['reset_user_id'], $_SESSION['reset_user_name'], $_SESSION['demo_code']);
                
                $success = "Password reset successfully! Redirecting to login...";
                header('refresh:3;url=login.php');
            } else {
                $error = "Failed to reset password. Please try again.";
            }
        }
    }
    
    // Resend code
    elseif ($_POST['action'] === 'resend_code') {
        if (isset($_SESSION['reset_email'])) {
            $new_code = sprintf("%06d", mt_rand(1, 999999));
            $_SESSION['reset_code'] = $new_code;
            $_SESSION['reset_code_expiry'] = time() + 900;
            $_SESSION['demo_code'] = $new_code;
            
            $success = "New verification code has been sent!";
            $step = 2;
        } else {
            $error = "Session expired. Please start over.";
            $step = 1;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Urban Digital Twin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #7c3aed;
            --success-color: #10b981;
            --dark-color: #0f172a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 480px;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .auth-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 40px;
            text-align: center;
        }

        .auth-header i {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .auth-header h2 {
            margin: 0;
            font-size: 28px;
        }

        .auth-header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }

        .auth-body {
            padding: 40px;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .step-indicator::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: #e0e0e0;
            z-index: 1;
        }

        .step {
            text-align: center;
            z-index: 2;
            background: white;
            flex: 1;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            background: #e0e0e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            font-weight: bold;
            color: #666;
            transition: all 0.3s;
        }

        .step.active .step-circle {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .step.completed .step-circle {
            background: var(--success-color);
            color: white;
        }

        .step-label {
            font-size: 12px;
            color: #666;
        }

        .step.active .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
            width: 100%;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-link {
            background: none;
            color: var(--primary-color);
            box-shadow: none;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .demo-code {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-top: 20px;
        }

        .demo-code h5 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .demo-code-value {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 5px;
            color: var(--dark-color);
            background: white;
            padding: 10px;
            border-radius: 8px;
            display: inline-block;
            font-family: monospace;
        }

        .password-requirements {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .auth-body {
                padding: 25px;
            }
            
            .step-label {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <i class="fas fa-key"></i>
                <h2>Forgot Password?</h2>
                <p>Reset your password in 3 easy steps</p>
            </div>
            <div class="auth-body">
                <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step <?php echo $step >= 1 ? 'active' : ''; ?> <?php echo $step > 1 ? 'completed' : ''; ?>">
                        <div class="step-circle">1</div>
                        <div class="step-label">Email</div>
                    </div>
                    <div class="step <?php echo $step >= 2 ? 'active' : ''; ?> <?php echo $step > 2 ? 'completed' : ''; ?>">
                        <div class="step-circle">2</div>
                        <div class="step-label">Verify Code</div>
                    </div>
                    <div class="step <?php echo $step >= 3 ? 'active' : ''; ?>">
                        <div class="step-circle">3</div>
                        <div class="step-label">Reset Password</div>
                    </div>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <!-- Step 1: Email Form -->
                <?php if ($step == 1): ?>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="send_code">
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i> Email Address
                            </label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="Enter your registered email" required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Reset Code
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p><a href="login.php" class="text-decoration-none">
                            <i class="fas fa-arrow-left"></i> Back to Login
                        </a></p>
                    </div>
                <?php endif; ?>

                <!-- Step 2: Verification Code Form -->
                <?php if ($step == 2): ?>
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="verify_code">
                        <div class="form-group">
                            <label for="verification_code">
                                <i class="fas fa-shield-alt"></i> Verification Code
                            </label>
                            <input type="text" class="form-control" id="verification_code" name="verification_code" 
                                   placeholder="Enter 6-digit code" maxlength="6" required>
                            <small class="text-muted">Enter the 6-digit code sent to your email</small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check"></i> Verify Code
                        </button>
                    </form>
                    
                    <form method="POST" action="" class="mt-3">
                        <input type="hidden" name="action" value="resend_code">
                        <button type="submit" class="btn btn-link">
                            <i class="fas fa-redo"></i> Resend Code
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p><a href="login.php" class="text-decoration-none">
                            <i class="fas fa-arrow-left"></i> Back to Login
                        </a></p>
                    </div>
                    
                    <!-- Demo Code Display (for testing without email) -->
                    <?php if (isset($_SESSION['demo_code'])): ?>
                        <div class="demo-code">
                            <h5><i class="fas fa-code"></i> Demo Mode</h5>
                            <p>Your verification code is:</p>
                            <div class="demo-code-value"><?php echo $_SESSION['demo_code']; ?></div>
                            <p class="text-muted small mt-2">(This is for demo purposes. In production, this would be sent via email.)</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Step 3: Reset Password Form -->
                <?php if ($step == 3): ?>
                    <form method="POST" action="" id="resetForm">
                        <input type="hidden" name="action" value="reset_password">
                        <div class="form-group">
                            <label for="new_password">
                                <i class="fas fa-lock"></i> New Password
                            </label>
                            <input type="password" class="form-control" id="new_password" name="new_password" 
                                   placeholder="Enter new password" required>
                            <div class="password-requirements">
                                <i class="fas fa-info-circle"></i> Password must be at least 6 characters
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">
                                <i class="fas fa-check-circle"></i> Confirm Password
                            </label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Confirm new password" required>
                            <div id="passwordMatchMsg" style="font-size: 12px; margin-top: 5px;"></div>
                        </div>
                        <button type="submit" class="btn btn-primary" id="resetBtn">
                            <i class="fas fa-save"></i> Reset Password
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p><a href="login.php" class="text-decoration-none">
                            <i class="fas fa-arrow-left"></i> Back to Login
                        </a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Password match validation for step 3
        <?php if ($step == 3): ?>
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('confirm_password');
        const matchMsg = document.getElementById('passwordMatchMsg');
        
        function checkPasswordMatch() {
            if (confirmPassword.value.length === 0) {
                matchMsg.innerHTML = '';
                return;
            }
            
            if (newPassword.value === confirmPassword.value) {
                matchMsg.innerHTML = '<span style="color: #10b981;"><i class="fas fa-check-circle"></i> Passwords match!</span>';
            } else {
                matchMsg.innerHTML = '<span style="color: #ef4444;"><i class="fas fa-exclamation-circle"></i> Passwords do not match!</span>';
            }
        }
        
        newPassword.addEventListener('keyup', checkPasswordMatch);
        confirmPassword.addEventListener('keyup', checkPasswordMatch);
        
        // Form validation
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            if (newPassword.value.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
                return false;
            }
            
            if (newPassword.value !== confirmPassword.value) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            // Show loading state
            const btn = document.getElementById('resetBtn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Resetting...';
            btn.disabled = true;
        });
        <?php endif; ?>
        
        // Auto-focus on first input
        document.querySelector('input')?.focus();
        
        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>