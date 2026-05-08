<?php
require_once '../config/db.php';

// If already logged in, redirect to appropriate dashboard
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
$selected_role = 'citizen'; // Default role

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $selected_role = sanitize($_POST['role']); // Get selected role from form
    
    // Query to get user details
    $query = "SELECT id, name, email, password, role FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($user = mysqli_fetch_assoc($result)) {
        // Verify password using password_verify() - FIXED
        if (password_verify($password, $user['password'])) {
            // Check if role matches the selected role
            if ($user['role'] !== $selected_role) {
                $error = "This account is registered as " . ucfirst($user['role']) . ". Please select the correct role.";
            } else {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['login_time'] = time();
                
                // Role-based redirection
                if ($user['role'] === 'admin') {
                    header('Location: /urban-digital-twin/dashboard/admin.php');
                    exit();
                } elseif ($user['role'] === 'citizen') {
                    header('Location: /urban-digital-twin/dashboard/citizen.php');
                    exit();
                } else {
                    header('Location: /urban-digital-twin/index.php');
                    exit();
                }
            }
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    } else {
        $error = 'Invalid email or password. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Urban Digital Twin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --admin-color: #f44336;
            --citizen-color: #4caf50;
            --dark-color: #1a1a2e;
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
            overflow-x: hidden;
        }

        /* Navigation Header Styles */
        .main-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .navbar-custom {
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-link-custom {
            text-decoration: none;
            color: #555;
            font-weight: 500;
            transition: all 0.3s;
            padding: 8px 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link-custom:hover {
            color: var(--primary-color);
            background: rgba(67, 97, 238, 0.1);
            transform: translateY(-2px);
        }

        .nav-link-custom.active {
            color: var(--primary-color);
            background: rgba(67, 97, 238, 0.15);
        }

        .btn-nav {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white !important;
            padding: 8px 20px;
            border-radius: 25px;
        }

        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
        }

        .mobile-menu-btn {
            display: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--primary-color);
        }

        /* Auth Container - Adjusted for fixed header */
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 20px 20px;
        }

        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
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
            padding: 30px;
            text-align: center;
        }

        .auth-header i {
            font-size: 45px;
            margin-bottom: 10px;
        }

        .auth-header h2 {
            margin: 0;
            font-size: 24px;
        }

        .auth-header p {
            margin: 10px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }

        .auth-body {
            padding: 35px;
        }

        /* Role Toggle Styles */
        .role-toggle {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            background: #f0f0f0;
            padding: 8px;
            border-radius: 50px;
        }

        .role-option {
            flex: 1;
            text-align: center;
            padding: 12px 20px;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .role-option i {
            font-size: 18px;
        }

        .role-option.admin {
            color: #666;
            background: transparent;
        }

        .role-option.admin.active {
            background: linear-gradient(135deg, #f44336, #d32f2f);
            color: white;
            box-shadow: 0 5px 15px rgba(244, 67, 54, 0.3);
        }

        .role-option.citizen {
            color: #666;
            background: transparent;
        }

        .role-option.citizen.active {
            background: linear-gradient(135deg, #4caf50, #45a049);
            color: white;
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
        }

        .role-option:hover:not(.active) {
            background: rgba(0,0,0,0.05);
            transform: scale(1.02);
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
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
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
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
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

        .role-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 5px;
        }

        .role-admin {
            background: #f44336;
            color: white;
        }

        .role-citizen {
            background: #4caf50;
            color: white;
        }

        .demo-credentials {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .demo-credentials p {
            margin: 5px 0;
            font-size: 13px;
        }

        .demo-credentials strong {
            color: var(--primary-color);
        }

        .quick-fill {
            font-size: 12px;
            color: var(--primary-color);
            cursor: pointer;
            margin-top: 5px;
            display: inline-block;
        }

        .quick-fill:hover {
            text-decoration: underline;
        }

        footer {
            background: rgba(26, 26, 46, 0.95);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        .social-links a {
            transition: all 0.3s;
            display: inline-block;
        }

        .social-links a:hover {
            transform: translateY(-3px);
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .navbar-custom {
                padding: 1rem;
            }
            
            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                gap: 10px;
                margin-top: 15px;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .auth-body {
                padding: 25px;
            }
            
            .role-option {
                padding: 8px 12px;
                font-size: 14px;
            }
            
            .role-option i {
                font-size: 14px;
            }
            
            .logo-text {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Header -->
    <header class="main-header">
        <div class="navbar-custom">
            <div class="logo-area">
                <div class="logo-icon">
                    <i class="fas fa-city"></i>
                </div>
                <div class="logo-text">Urban Digital Twin</div>
            </div>
            
            <div class="mobile-menu-btn" onclick="toggleMobileMenu()">
                <i class="fas fa-bars"></i>
            </div>
            
            <div class="nav-links" id="navLinks">
                <a href="/urban-digital-twin/index.php" class="nav-link-custom">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="/urban-digital-twin/auth/login.php" class="nav-link-custom active">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="/urban-digital-twin/auth/register.php" class="nav-link-custom">
                    <i class="fas fa-user-plus"></i> Register
                </a>
                <a href="/urban-digital-twin/auth/forgot-password.php" class="nav-link-custom">
                    <i class="fas fa-key"></i> Forgot Password
                </a>
                <a href="/urban-digital-twin/maps/live-map.php" class="nav-link-custom">
                    <i class="fas fa-map-marked-alt"></i> Live Map
                </a>
                <a href="#features" class="nav-link-custom">
                    <i class="fas fa-star"></i> Features
                </a>
                <a href="#contact" class="nav-link-custom btn-nav">
                    <i class="fas fa-headset"></i> Support
                </a>
            </div>
        </div>
    </header>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <i class="fas fa-sign-in-alt"></i>
                <h2>Welcome Back!</h2>
                <p>Login to access your dashboard</p>
            </div>
            <div class="auth-body">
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
                
                <form method="POST" action="" id="loginForm">
                    <!-- Role Selection Toggle -->
                    <div class="role-toggle">
                        <div class="role-option citizen <?php echo ($selected_role == 'citizen') ? 'active' : ''; ?>" 
                             data-role="citizen"
                             onclick="selectRole('citizen')">
                            <i class="fas fa-user"></i>
                            <span>Citizen</span>
                        </div>
                        <div class="role-option admin <?php echo ($selected_role == 'admin') ? 'active' : ''; ?>" 
                             data-role="admin"
                             onclick="selectRole('admin')">
                            <i class="fas fa-user-shield"></i>
                            <span>Administrator</span>
                        </div>
                    </div>
                    
                    <!-- Hidden input to store selected role -->
                    <input type="hidden" name="role" id="selectedRole" value="<?php echo $selected_role; ?>">
                    
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Email Address
                        </label>
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="Enter your email" required>
                        <small class="quick-fill" onclick="fillDemoCredentials()">
                            <i class="fas fa-magic"></i> Quick fill demo credentials
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Enter your password" required>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="rememberMe"> Remember Me
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="loginBtn">
                        <i class="fas fa-sign-in-alt"></i> Login as <span id="roleText">Citizen</span>
                    </button>
                </form>
                
                <div class="demo-credentials">
                    <p><strong>📋 Demo Credentials:</strong></p>
                    <div id="adminCredentials" style="display: none;">
                        <p>
                            <i class="fas fa-user-shield"></i> <strong>Admin:</strong> 
                            admin@gmail.com / admin123 
                            <span class="role-badge role-admin">ADMIN</span>
                        </p>
                    </div>
                    <div id="citizenCredentials" style="display: block;">
                        <p>
                            <i class="fas fa-user"></i> <strong>Citizen:</strong> 
                            citizen@example.com / citizen123
                            <span class="role-badge role-citizen">CITIZEN</span>
                        </p>
                    </div>
                    <p class="text-muted small mt-2 mb-0">
                        <i class="fas fa-info-circle"></i> Select your role above before logging in
                    </p>
                </div>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="register.php">Register here</a></p>
                    <p><a href="forgot-password.php" class="text-muted">Forgot Password?</a></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Urban Digital Twin - Smart City Management Platform. All rights reserved.</p>
            <div class="social-links">
                <a href="#" style="color: white; margin: 0 10px;"><i class="fab fa-facebook"></i></a>
                <a href="#" style="color: white; margin: 0 10px;"><i class="fab fa-twitter"></i></a>
                <a href="#" style="color: white; margin: 0 10px;"><i class="fab fa-linkedin"></i></a>
                <a href="#" style="color: white; margin: 0 10px;"><i class="fab fa-github"></i></a>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('active');
        }
        
        // Select role function
        function selectRole(role) {
            // Update hidden input
            document.getElementById('selectedRole').value = role;
            
            // Update UI
            const citizenOption = document.querySelector('.role-option.citizen');
            const adminOption = document.querySelector('.role-option.admin');
            const roleText = document.getElementById('roleText');
            const adminCredentials = document.getElementById('adminCredentials');
            const citizenCredentials = document.getElementById('citizenCredentials');
            const loginBtn = document.getElementById('loginBtn');
            
            if (role === 'citizen') {
                citizenOption.classList.add('active');
                adminOption.classList.remove('active');
                roleText.textContent = 'Citizen';
                citizenCredentials.style.display = 'block';
                adminCredentials.style.display = 'none';
                
                // Change button color effect
                loginBtn.style.background = 'linear-gradient(135deg, #4caf50, #45a049)';
            } else {
                adminOption.classList.add('active');
                citizenOption.classList.remove('active');
                roleText.textContent = 'Administrator';
                adminCredentials.style.display = 'block';
                citizenCredentials.style.display = 'none';
                
                // Change button color effect
                loginBtn.style.background = 'linear-gradient(135deg, #f44336, #d32f2f)';
            }
            
            // Clear any previous error messages
            const errorAlert = document.querySelector('.alert-danger');
            if (errorAlert) {
                errorAlert.style.display = 'none';
            }
        }
        
        // Fill demo credentials based on selected role
        function fillDemoCredentials() {
            const selectedRole = document.getElementById('selectedRole').value;
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            
            if (selectedRole === 'admin') {
                emailInput.value = 'admin@gmail.com';
                passwordInput.value = 'admin123';
                showTempMessage('Admin credentials filled!', 'info');
            } else {
                emailInput.value = 'citizen@example.com';
                passwordInput.value = 'citizen123';
                showTempMessage('Citizen credentials filled!', 'info');
            }
        }
        
        // Show temporary message
        function showTempMessage(message, type) {
            const authBody = document.querySelector('.auth-body');
            const existingAlert = document.querySelector('.temp-alert');
            if (existingAlert) existingAlert.remove();
            
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} temp-alert`;
            alertDiv.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
            alertDiv.style.animation = 'slideIn 0.3s ease';
            
            authBody.insertBefore(alertDiv, authBody.firstChild);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 2000);
        }
        
        // Form validation before submit
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const role = document.getElementById('selectedRole').value;
            
            if (!email || !password) {
                e.preventDefault();
                showTempMessage('Please enter both email and password', 'danger');
                return false;
            }
            
            // Show loading state
            const submitBtn = document.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
            submitBtn.disabled = true;
            
            // Re-enable after timeout (form will submit anyway)
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }, 3000);
        });
        
        // Add floating animation to card
        const card = document.querySelector('.auth-card');
        if (card) {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.transition = 'all 0.3s ease';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        }
        
        // Password show/hide toggle
        const passwordInput = document.getElementById('password');
        if (passwordInput) {
            const togglePassword = document.createElement('i');
            togglePassword.className = 'fas fa-eye';
            togglePassword.style.cssText = `
                position: absolute;
                right: 10px;
                top: 50%;
                transform: translateY(-50%);
                cursor: pointer;
                color: #6c757d;
                z-index: 10;
            `;
            
            const parentDiv = passwordInput.parentElement;
            parentDiv.style.position = 'relative';
            parentDiv.appendChild(togglePassword);
            
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye-slash');
            });
        }
        
        // Auto-fill based on URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        const roleParam = urlParams.get('role');
        if (roleParam && (roleParam === 'admin' || roleParam === 'citizen')) {
            selectRole(roleParam);
        }
        
        // Remember Me functionality
        if (localStorage.getItem('rememberedEmail')) {
            document.getElementById('email').value = localStorage.getItem('rememberedEmail');
            document.getElementById('rememberMe').checked = true;
        }
        
        document.getElementById('rememberMe').addEventListener('change', function() {
            if (this.checked) {
                localStorage.setItem('rememberedEmail', document.getElementById('email').value);
            } else {
                localStorage.removeItem('rememberedEmail');
            }
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const navLinks = document.getElementById('navLinks');
            const menuBtn = document.querySelector('.mobile-menu-btn');
            if (navLinks && menuBtn && !navLinks.contains(event.target) && !menuBtn.contains(event.target) && navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
            }
        });
    </script>
</body>
</html>