<?php
require_once 'config/db.php';

// Check if user is already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: /urban-digital-twin/dashboard/admin.php');
    } else {
        header('Location: /urban-digital-twin/dashboard/citizen.php');
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Digital Twin - Smart City Management Platform</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #7c3aed;
            --accent-color: #06b6d4;
            --dark-color: #0f172a;
            --light-color: #f8fafc;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --gray-600: #475569;
            --gray-800: #1e293b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background: var(--light-color);
        }

        /* Modern Navigation Bar */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            z-index: 1000;
            padding: 0.8rem 0;
            transition: all 0.3s ease;
        }

        .top-navbar.scrolled {
            background: rgba(255, 255, 255, 1);
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 0;
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .logo-icon i {
            font-size: 22px;
            color: white;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0.6rem 1.2rem;
            color: var(--gray-600);
            font-weight: 500;
            text-decoration: none;
            border-radius: 40px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .nav-link i {
            font-size: 1rem;
        }

        .nav-link:hover {
            color: var(--primary-color);
            background: rgba(37, 99, 235, 0.08);
            transform: translateY(-2px);
        }

        .btn-nav-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white !important;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
        }

        .btn-nav-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(37, 99, 235, 0.3);
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
        }

        .btn-nav-success {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white !important;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
        }

        .btn-nav-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.3);
        }

        .mobile-toggle {
            display: none;
            font-size: 1.8rem;
            cursor: pointer;
            color: var(--primary-color);
            background: none;
            border: none;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            color: white;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            padding-top: 80px;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            padding: 100px 0 80px;
        }

        .hero-title {
            font-size: 3.8rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            animation: fadeInUp 0.8s ease;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
            line-height: 1.6;
            animation: fadeInUp 1s ease;
        }

        .btn-custom {
            padding: 14px 35px;
            border-radius: 50px;
            font-weight: 600;
            margin: 0 10px;
            transition: all 0.3s;
            animation: fadeInUp 1.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary-custom {
            background: white;
            color: var(--primary-color);
            border: none;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .btn-outline-custom {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-outline-custom:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-3px);
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gray-800);
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            border-radius: 50%;
            transform: rotateY(360deg);
        }

        .feature-icon i {
            font-size: 40px;
            color: white;
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--gray-800);
        }

        .stats-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 80px 0;
        }

        .stat-card {
            text-align: center;
            padding: 30px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: scale(1.05);
            background: rgba(255,255,255,0.2);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        .about-section {
            padding: 80px 0;
            background: white;
        }

        .about-image {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
            height: auto;
        }

        .about-list {
            list-style: none;
            padding: 0;
        }

        .about-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .about-list li i {
            color: var(--success-color);
            font-size: 1.2rem;
        }

        .step-card {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 20px;
            transition: all 0.3s ease;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }

        .step-number {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
        }

        .cta-section {
            background: linear-gradient(135deg, #0f172a, #1e1b4b);
            padding: 80px 0;
            color: white;
        }

        .footer {
            background: #0f172a;
            color: white;
            padding: 60px 0 30px;
        }

        .footer a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s;
        }

        .footer a:hover {
            color: var(--primary-color);
            transform: translateX(5px);
        }

        .social-icons a {
            display: inline-flex;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            margin: 0 5px;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-5px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @media (max-width: 992px) {
            .mobile-toggle {
                display: block;
            }
            
            .nav-menu {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: stretch;
                padding: 1rem 0;
                gap: 0.5rem;
            }
            
            .nav-menu.active {
                display: flex;
            }
            
            .nav-link {
                justify-content: center;
            }
            
            .navbar-container {
                padding: 0 1rem;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .btn-custom {
                margin: 10px;
            }
        }
    </style>
</head>
<body>

<!-- Modern Navigation Bar - Only Home, About, Login, Register -->
<nav class="top-navbar" id="topNavbar">
    <div class="navbar-container">
        <div class="logo-area" onclick="window.location.href='/urban-digital-twin/index.php'">
            <div class="logo-icon">
                <i class="fas fa-city"></i>
            </div>
            <div class="logo-text">Urban Digital Twin</div>
        </div>
        
        <button class="mobile-toggle" id="mobileToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="nav-menu" id="navMenu">
            <!-- Home Button -->
            <a href="/urban-digital-twin/index.php" class="nav-link">
                <i class="fas fa-home"></i> Home
            </a>
            
            <!-- About Button -->
            <a href="/urban-digital-twin/pages/about.php" class="nav-link">
                <i class="fas fa-info-circle"></i> About
            </a>
            
            <!-- Login Button -->
            <a href="/urban-digital-twin/auth/login.php" class="nav-link btn-nav-primary">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            
            <!-- Register Button -->
            <a href="/urban-digital-twin/auth/register.php" class="nav-link btn-nav-success">
                <i class="fas fa-user-plus"></i> Register
            </a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="hero-section">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="hero-title">Welcome to Urban Digital Twin</h1>
                <p class="hero-subtitle">
                    A revolutionary smart city management platform bridging citizens and administrators. 
                    Report civic issues, track resolution, and build a smarter, more responsive city together.
                </p>
                <div>
                    <a href="auth/register.php" class="btn btn-primary-custom btn-custom">
                        <i class="fas fa-rocket"></i> Get Started
                    </a>
                    <a href="#features" class="btn btn-outline-custom btn-custom">
                        <i class="fas fa-play"></i> Learn More
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <div class="floating">
                    <img src="images/index.png" alt="Smart City" style="width: 200%; max-width: 400px; opacity: 0.9;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<?php
$total_issues_query = "SELECT COUNT(*) as total FROM issues";
$total_result = mysqli_query($conn, $total_issues_query);
$total_issues = mysqli_fetch_assoc($total_result)['total'];

$resolved_issues_query = "SELECT COUNT(*) as total FROM issues WHERE status = 'resolved'";
$resolved_result = mysqli_query($conn, $resolved_issues_query);
$resolved_issues = mysqli_fetch_assoc($resolved_result)['total'];

$citizens_query = "SELECT COUNT(*) as total FROM users WHERE role = 'citizen'";
$citizens_result = mysqli_query($conn, $citizens_query);
$total_citizens = mysqli_fetch_assoc($citizens_result)['total'];

$pending_issues_query = "SELECT COUNT(*) as total FROM issues WHERE status = 'pending'";
$pending_result = mysqli_query($conn, $pending_issues_query);
$pending_issues = mysqli_fetch_assoc($pending_result)['total'];
?>

<section id="dashboard" class="stats-section">
    <div class="container">
        <h2 class="text-center mb-5" style="font-size: 2.5rem; font-weight: 700; color: white;">Platform Impact</h2>
        <div class="row g-4">
            <div class="col-md-3" data-aos="zoom-in">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_issues; ?>+</div>
                    <div class="stat-label">Issues Reported</div>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $resolved_issues; ?>+</div>
                    <div class="stat-label">Issues Resolved</div>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_citizens; ?>+</div>
                    <div class="stat-label">Active Citizens</div>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $pending_issues; ?></div>
                    <div class="stat-label">In Progress</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="features-section" style="padding: 80px 0; background: #f8fafc;">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">
            Smart City Features
        </h2>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="feature-title">Live Interactive Map</h3>
                    <p>View all reported issues on an interactive map powered by OpenStreetMap. Track issues in real-time across the city.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="feature-title">Real-time Analytics</h3>
                    <p>Comprehensive analytics dashboard with charts and insights about issue trends, resolution rates, and city performance.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-upload"></i>
                    </div>
                    <h3 class="feature-title">Issue Reporting</h3>
                    <p>Easily report civic issues with photos, location tracking, and detailed descriptions. Get real-time status updates.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h3 class="feature-title">Role-based Access</h3>
                    <p>Secure role-based authentication for citizens and administrators with proper access controls and permissions.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3 class="feature-title">Issue Management</h3>
                    <p>Admins can efficiently manage, update statuses, and track resolution progress of all reported issues.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3 class="feature-title">Responsive Design</h3>
                    <p>Fully responsive interface that works seamlessly on desktop, tablet, and mobile devices.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=600&h=400&fit=crop" 
                     alt="Smart City" class="about-image">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1.5rem;">About Urban Digital Twin</h2>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #475569;">
                    Urban Digital Twin is a cutting-edge smart city management platform designed to revolutionize how citizens and 
                    administrators interact to solve urban challenges. Our mission is to create more responsive, efficient, and 
                    livable cities through technology.
                </p>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #475569; margin-top: 1rem;">
                    By bridging the gap between citizens reporting issues and administrators resolving them, we create a 
                    transparent, accountable, and efficient system for urban management.
                </p>
                <ul class="about-list mt-4">
                    <li><i class="fas fa-check-circle"></i> <strong>24/7 Support</strong> - Always here to help</li>
                    <li><i class="fas fa-check-circle"></i> <strong>Real-time Updates</strong> - Instant notifications</li>
                    <li><i class="fas fa-check-circle"></i> <strong>Data Security</strong> - Your data is safe</li>
                    <li><i class="fas fa-check-circle"></i> <strong>99.9% Uptime</strong> - Reliable service</li>
                </ul>
                <a href="pages/about.php" class="btn btn-primary mt-3">Learn More About Us →</a>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section id="how-it-works" style="padding: 80px 0; background: #f8fafc;">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">
            How It Works
        </h2>
        <div class="row g-4">
            <div class="col-md-3" data-aos="flip-left" data-aos-delay="100">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h4>Register Account</h4>
                    <p>Create your free account as a citizen to start reporting issues.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="flip-left" data-aos-delay="200">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h4>Report Issue</h4>
                    <p>Submit civic issues with location, photos, and detailed description.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="flip-left" data-aos-delay="300">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h4>Admin Review</h4>
                    <p>Administrators review and assign status to reported issues.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="flip-left" data-aos-delay="400">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h4>Resolution Tracking</h4>
                    <p>Track issue resolution progress in real-time on dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container text-center">
        <h2 data-aos="fade-up" style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">
            Ready to Make Your City Smarter?
        </h2>
        <p data-aos="fade-up" style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9;">
            Join thousands of citizens who are already contributing to better urban management.
        </p>
        <div data-aos="fade-up">
            <a href="auth/register.php" class="btn btn-primary-custom btn-custom" style="background: white; color: var(--primary-color);">
                <i class="fas fa-rocket"></i> Get Started Now
            </a>
            <a href="auth/login.php" class="btn btn-outline-custom btn-custom" style="border: 2px solid white; color: white;">
                <i class="fas fa-sign-in-alt"></i> Existing User? Login
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <h4><i class="fas fa-city"></i> Urban Digital Twin</h4>
                <p style="color: #94a3b8; margin-top: 1rem;">Making cities smarter, one issue at a time.</p>
                <div class="social-icons mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="/urban-digital-twin/index.php">Home</a></li>
                    <li><a href="/urban-digital-twin/pages/about.php">About Us</a></li>
                    <li><a href="/urban-digital-twin/auth/login.php">Login</a></li>
                    <li><a href="/urban-digital-twin/auth/register.php">Register</a></li>
                </ul>
            </div>
            <div class="col-lg-4 mb-4">
                <h5>Contact Info</h5>
                <p style="color: #94a3b8;"><i class="fas fa-envelope"></i> support@urbandigitaltwin.com</p>
                <p style="color: #94a3b8;"><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                <p style="color: #94a3b8;"><i class="fas fa-map-marker-alt"></i> Smart City Innovation Hub, CA</p>
            </div>
        </div>
        <hr style="border-color: #1e293b;">
        <div class="text-center">
            <p style="color: #94a3b8;">&copy; 2024 Urban Digital Twin - Smart City Management Platform. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('topNavbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Mobile menu toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }

    // Close mobile menu when clicking a link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 992) {
                navMenu.classList.remove('active');
            }
        });
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Animate stats counter
    const observerOptions = { threshold: 0.5 };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNumbers = document.querySelectorAll('.stat-number');
                statNumbers.forEach(stat => {
                    const finalValue = parseInt(stat.innerText);
                    let currentValue = 0;
                    const increment = finalValue / 50;
                    const timer = setInterval(() => {
                        currentValue += increment;
                        if (currentValue >= finalValue) {
                            stat.innerText = finalValue;
                            clearInterval(timer);
                        } else {
                            stat.innerText = Math.ceil(currentValue);
                        }
                    }, 20);
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const statsSection = document.querySelector('.stats-section');
    if (statsSection) observer.observe(statsSection);
</script>
</body>
</html>