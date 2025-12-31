<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Murang'a Workers Payment System</title>
    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <div class="header-container">
            <div class="logo-section">
                <img src="images/download.png" alt="Murang'a County Logo" class="logo">
                <h1 class="title">Murang'a <span>Workers Payment System</span> 💼</h1>
            </div>
            
            <button class="toggle-btn" id="toggleBtn">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <nav>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="index.html" class="nav-link active">🏠 Home</a></li>
                    <li><a href="login.php" class="nav-link">🔐 Login</a></li>
                    <li><a href="contact.html" class="nav-link">📞 Contact</a></li>
                    <li><a href="services.html" class="nav-link">🛠️ Services</a></li>
                    <li><a href="blog.html" class="nav-link">📝 Blog</a></li>
                    <li><a href="faqs.html" class="nav-link">❓ FAQs</a></li>
                    <li><a href="about.html" class="nav-link">ℹ️ About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h2>Streamlined Salary Processing <span>for Murang'a County</span></h2>
            <p>Efficient, transparent, and timely payment system for all county employees</p>
            <div class="hero-buttons">
                <a href="login.html" class="btn btn-primary">Employee Login</a>
                <a href="services.html" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="floating-card">
                <i class="fas fa-money-bill-wave"></i>
                <h4>Payroll Processed</h4>
                <p>KSh 28.5M</p>
            </div>
            <div class="floating-card">
                <i class="fas fa-users"></i>
                <h4>Employees</h4>
                <p>1,247</p>
            </div>
            <div class="floating-card">
                <i class="fas fa-clock"></i>
                <h4>Processing Time</h4>
                <p>2 Days</p>
            </div>
        </div>
    </section>

    <!-- Dashboard Section -->
    <section class="dashboard">
        <div class="dashboard-header">
            <h2>Employee Dashboard <i class="fas fa-chart-line"></i></h2>
            <p>Real-time insights into salary processing and workforce analytics</p>
        </div>

        <div class="dashboard-grid">
            <!-- Statistics Cards -->
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>1,247</h3>
                    <p>Total Employees</p>
                </div>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i> 5.2%
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <h3>KSh 28.5M</h3>
                    <p>Monthly Payroll</p>
                </div>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i> 3.8%
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>2 Days</h3>
                    <p>Payroll Processing</p>
                </div>
                <div class="stat-trend down">
                    <i class="fas fa-arrow-down"></i> 1.5%
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>98.7%</h3>
                    <p>Payment Accuracy</p>
                </div>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i> 0.8%
                </div>
            </div>
        </div>

        <!-- Analytics Section -->
       

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3>Quick Actions <i class="fas fa-bolt"></i></h3>
            <div class="action-buttons">
                <button class="action-btn">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Process Payroll</span>
                </button>
                <button class="action-btn">
                    <i class="fas fa-user-plus"></i>
                    <span>Add Employee</span>
                </button>
                <button class="action-btn">
                    <i class="fas fa-chart-bar"></i>
                    <span>Generate Reports</span>
                </button>
                <button class="action-btn">
                    <i class="fas fa-cog"></i>
                    <span>System Settings</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2>Why Choose Our System? <i class="fas fa-star"></i></h2>
            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Secure & Compliant</h3>
                    <p>Bank-level security with full compliance to government regulations and data protection laws.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Fast Processing</h3>
                    <p>Automated workflows reduce processing time from weeks to just days with 99.9% accuracy.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3>Detailed Analytics</h3>
                    <p>Comprehensive reports and insights for better financial planning and decision making.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>24/7 Support</h3>
                    <p>Round-the-clock customer support to assist with any issues or questions you may have.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <div class="footer-logo">
                    <img src="images/download.png" alt="Murang'a County Logo" class="logo">
                    <h3>Murang'a Workers Payment System</h3>
                </div>
                <p>Streamlining salary processing for Murang'a County employees with transparency, efficiency, and accuracy.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php">Services</a></li>
                    <li><a href="index.php">About Us</a></li>
                    <li><a href="index.php">Contact</a></li>
                    <li><a href="index.php">FAQs</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Contact Info</h4>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> Murang'a County Headquarters, Murang'a Town</p>
                    <p><i class="fas fa-phone"></i> +254 20 123 4567</p>
                    <p><i class="fas fa-envelope"></i> info@murangapayments.go.ke</p>
                    <p><i class="fas fa-clock"></i> Mon - Fri: 8:00 AM - 5:00 PM</p>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Newsletter</h4>
                <p>Subscribe to our newsletter for the latest updates</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2023 Murang'a County Government. All rights reserved. | Worker Payment System</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>