<?php
require_once '../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Urban Digital Twin</title>
    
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

        .nav-link.active {
            color: var(--primary-color);
            background: rgba(37, 99, 235, 0.12);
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
        }

        .btn-nav-success {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white !important;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
        }

        .mobile-toggle {
            display: none;
            font-size: 1.8rem;
            cursor: pointer;
            color: var(--primary-color);
            background: none;
            border: none;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            color: white;
            padding: 150px 0 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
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

        .page-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .page-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        /* Mission & Vision Cards */
        .mission-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .mission-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .mission-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .mission-icon i {
            font-size: 40px;
            color: white;
        }

        /* Team Section */
        .team-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-align: center;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .team-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .team-info {
            padding: 20px;
        }

        .team-name {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .team-role {
            color: var(--primary-color);
            font-weight: 500;
            margin-bottom: 10px;
        }

        /* Values Section */
        .value-card {
            text-align: center;
            padding: 25px;
            background: white;
            border-radius: 15px;
            transition: all 0.3s ease;
            height: 100%;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .value-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding: 20px 0;
        }

        .timeline-item {
            padding: 20px;
            background: white;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            position: relative;
            transition: all 0.3s ease;
        }

        .timeline-item:hover {
            transform: translateX(10px);
        }

        .timeline-year {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary-color);
        }

        /* Footer */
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
            
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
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
            <a href="/urban-digital-twin/index.php" class="nav-link">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="/urban-digital-twin/dashboard/citizen.php" class="nav-link">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="/urban-digital-twin/issues/create.php" class="nav-link">
                <i class="fas fa-plus-circle"></i> Report Issue
            </a>
            <a href="/urban-digital-twin/maps/live-map.php" class="nav-link">
                <i class="fas fa-map-marked-alt"></i> Live Map
            </a>
            <a href="/urban-digital-twin/analytics/analytics.php" class="nav-link">
                <i class="fas fa-chart-line"></i> Analytics
            </a>
            <a href="/urban-digital-twin/pages/about.php" class="nav-link active">
                <i class="fas fa-info-circle"></i> About
            </a>
            <a href="/urban-digital-twin/auth/login.php" class="nav-link btn-nav-primary">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            <a href="/urban-digital-twin/auth/register.php" class="nav-link btn-nav-success">
                <i class="fas fa-user-plus"></i> Register
            </a>
        </div>
    </div>
</nav>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title" data-aos="fade-up">About Urban Digital Twin</h1>
        <p class="page-subtitle" data-aos="fade-up" data-aos-delay="100">
            Transforming cities into smarter, more livable spaces through innovative technology
        </p>
    </div>
</section>

<!-- Mission & Vision Section -->
<section style="padding: 80px 0;">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-right">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 15px;">Our Mission</h3>
                    <p style="color: #666; line-height: 1.8;">
                        To empower citizens and city administrators with a seamless digital platform that bridges communication gaps, 
                        accelerates issue resolution, and creates more responsive, efficient, and livable urban environments 
                        through innovative technology solutions.
                    </p>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 15px;">Our Vision</h3>
                    <p style="color: #666; line-height: 1.8;">
                        To become the world's leading smart city management platform, enabling every city to harness the power 
                        of digital twins for better urban planning, resource allocation, and citizen engagement, ultimately 
                        creating sustainable and thriving communities.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Story Section -->
<section style="padding: 80px 0; background: #f8fafc;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=600&h=400&fit=crop" 
                     alt="Our Story" style="width: 100%; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1.5rem;">Our Story</h2>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #475569;">
                    Founded in 2024, Urban Digital Twin emerged from a simple yet powerful idea: cities should work for everyone. 
                    We recognized that civic issues often go unreported or unresolved due to communication gaps between citizens 
                    and city administrators.
                </p>
                <p style="font-size: 1.1rem; line-height: 1.8; color: #475569; margin-top: 1rem;">
                    Our platform bridges this gap by providing an intuitive, real-time system for reporting, tracking, and 
                    resolving civic issues. Today, we're proud to be at the forefront of smart city innovation, helping 
                    communities worldwide become more responsive and efficient.
                </p>
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle" style="color: var(--success-color); font-size: 1.5rem;"></i>
                            <div>
                                <strong>500+</strong>
                                <p class="mb-0">Cities Reached</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle" style="color: var(--success-color); font-size: 1.5rem;"></i>
                            <div>
                                <strong>50K+</strong>
                                <p class="mb-0">Issues Resolved</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section style="padding: 80px 0;">
    <div class="container">
        <h2 class="text-center mb-5" style="font-size: 2.5rem; font-weight: 700;" data-aos="fade-up">
            Our Core Values
        </h2>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Innovation</h4>
                    <p>Continuously pushing boundaries to create cutting-edge solutions for urban challenges.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Integrity</h4>
                    <p>Building trust through transparency, honesty, and ethical practices in everything we do.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Collaboration</h4>
                    <p>Working together with citizens, administrators, and partners for collective success.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Excellence</h4>
                    <p>Striving for the highest quality in our platform, service, and support.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h4>Sustainability</h4>
                    <p>Promoting environmentally conscious urban development and resource optimization.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Empathy</h4>
                    <p>Understanding and addressing the real needs of citizens and communities.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Journey Timeline -->
<section style="padding: 80px 0; background: #f8fafc;">
    <div class="container">
        <h2 class="text-center mb-5" style="font-size: 2.5rem; font-weight: 700;" data-aos="fade-up">
            Our Journey
        </h2>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="timeline" data-aos="fade-up">
                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <h4>Platform Launch</h4>
                        <p>Urban Digital Twin platform officially launched with core features for issue reporting and tracking.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <h4>Live Map Integration</h4>
                        <p>Integrated interactive maps for real-time visual tracking of civic issues across the city.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <h4>Analytics Dashboard</h4>
                        <p>Launched comprehensive analytics dashboard for data-driven urban management decisions.</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2025</div>
                        <h4>AI-Powered Insights</h4>
                        <p>Coming soon: AI-powered predictive analytics and automated issue categorization.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section style="padding: 80px 0;">
    <div class="container">
        <h2 class="text-center mb-5" style="font-size: 2.5rem; font-weight: 700;" data-aos="fade-up">
            Meet Our Leadership
        </h2>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="team-card">
                    <img src="../images/lohithnew2.jpeg" alt="Team Member" class="team-image">
                    <div class="team-info">
                        <h4 class="team-name">C.V.Lohith Kumar</h4>
                        <p class="team-role">CEO & Founder</p>
                        <p style="color: #666; font-size: 0.9rem;">20+ years in smart city technology</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="team-card">
                    <img src="../images/mani.jpeg" alt="Team Member" class="team-image">
                    <div class="team-info">
                        <h4 class="team-name">Y.Mani Surya</h4>
                        <p class="team-role">CTO</p>
                        <p style="color: #666; font-size: 0.9rem;">Expert in urban planning systems</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="team-card">
                    <img src="../images/guru.jpeg" alt="Team Member" class="team-image">
                    <div class="team-info">
                        <h4 class="team-name">K.Guru Charan</h4>
                        <p class="team-role">Head of Operations</p>
                        <p style="color: #666; font-size: 0.9rem;">Former city administrator</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="padding: 80px 0; background: linear-gradient(135deg, #0f172a, #1e1b4b); color: white;">
    <div class="container text-center">
        <h2 data-aos="fade-up" style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">
            Join Us in Building Smarter Cities
        </h2>
        <p data-aos="fade-up" style="font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.9;">
            Be part of the revolution in urban management and citizen engagement.
        </p>
        <div data-aos="fade-up">
            <a href="/urban-digital-twin/auth/register.php" class="btn btn-primary-custom btn-custom" style="background: white; color: var(--primary-color); padding: 12px 30px; border-radius: 50px; font-weight: 600; margin: 0 10px;">
                <i class="fas fa-rocket"></i> Get Started
            </a>
            <a href="/urban-digital-twin/pages/contact.php" class="btn btn-outline-custom btn-custom" style="border: 2px solid white; color: white; padding: 12px 30px; border-radius: 50px; font-weight: 600; margin: 0 10px;">
                <i class="fas fa-envelope"></i> Contact Us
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
                    <li><a href="/urban-digital-twin/dashboard/citizen.php">Dashboard</a></li>
                    <li><a href="/urban-digital-twin/issues/create.php">Report Issue</a></li>
                    <li><a href="/urban-digital-twin/maps/live-map.php">Live Map</a></li>
                    <li><a href="/urban-digital-twin/analytics/analytics.php">Analytics</a></li>
                </ul>
            </div>
            <div class="col-lg-4 mb-4">
                <h5>Get in Touch</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-envelope"></i> <a href="mailto:support@urbandigitaltwin.com">support@urbandigitaltwin.com</a></li>
                    <li><i class="fas fa-phone"></i> <a href="tel:+15551234567">+1 (555) 123-4567</a></li>
                    <li><i class="fas fa-map-marker-alt"></i> Smart City Innovation Hub, CA</li>
                </ul>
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
</script>
</body>
</html>