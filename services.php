<?php
// Start session to track user login status
session_start();

// For testing - set a demo user (remove this when you have actual login)
// Uncomment the line below to test logged-in state
// $_SESSION['user_id'] = 1;
// $_SESSION['username'] = 'Test User';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']) || isset($_SESSION['username']);

// Handle logout action
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_unset();
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get current page name for active links
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Placements & Colleges · Services</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Roboto, sans-serif;
    }
    
    body {
      background: #f4f7fc;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    
    /* Navbar Styles */
    .navbar {
      background: #0b2b4f;
      color: white;
      padding: 0.9rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    
    .logo {
      font-size: 1.8rem;
      font-weight: 600;
    }
    
    .logo i {
      color: #ffc107;
      margin-right: 6px;
    }
    
    .nav-links {
      display: flex;
      gap: 2rem;
      flex-wrap: wrap;
    }
    
    .nav-links a {
      color: #e0e9f5;
      text-decoration: none;
      font-weight: 500;
      font-size: 1.1rem;
      padding: 0.5rem 0;
      border-bottom: 2px solid transparent;
      transition: 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    
    .nav-links a:hover {
      color: white;
      border-bottom-color: #ffc107;
    }
    
    .nav-links a.active {
      color: white;
      border-bottom-color: #ffc107;
    }
    
    /* Auth Buttons */
    .auth-buttons {
      display: flex;
      gap: 1rem;
      align-items: center;
    }
    
    .login-btn {
      background: transparent;
      border: 2px solid #ffc107;
      color: white;
      padding: 0.5rem 1.5rem;
      border-radius: 50px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }
    
    .login-btn:hover {
      background: #ffc107;
      color: #0b2b4f;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
    }
    
    .register-btn {
      background: transparent;
      border: 2px solid #28a745;
      color: white;
      padding: 0.5rem 1.5rem;
      border-radius: 50px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }
    
    .register-btn:hover {
      background: #28a745;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .logout-btn {
      background: #dc3545;
      border: none;
      color: white;
      padding: 0.5rem 1.5rem;
      border-radius: 50px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }
    
    .logout-btn:hover {
      background: #c82333;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }
    
    .user-badge {
      background: rgba(255, 255, 255, 0.1);
      padding: 0.4rem 1rem;
      border-radius: 50px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.9rem;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .user-badge i {
      color: #ffc107;
    }
    
    /* Main Content */
    .page-container {
      flex: 1;
      max-width: 1300px;
      width: 100%;
      margin: 2rem auto;
      padding: 0 2rem;
    }
    
    .page-card {
      background: white;
      border-radius: 32px;
      padding: 2.5rem 2.8rem;
      box-shadow: 0 20px 35px -8px rgba(0,35,65,0.15);
    }
    
    h1 {
      font-size: 2.4rem;
      font-weight: 600;
      color: #0b2b4f;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    
    h1 i {
      color: #2a6b9c;
    }
    
    /* Welcome Message */
    .welcome-message {
      background: #e8f4ff;
      padding: 1rem 2rem;
      border-radius: 50px;
      margin-bottom: 2rem;
      display: flex;
      align-items: center;
      gap: 10px;
      color: #0b2b4f;
      border: 1px solid #bed9f0;
    }
    
    /* Pricing Table */
    .pricing-table {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      margin: 2.2rem 0;
    }
    
    .plan {
      background: #f1f9ff;
      border-radius: 40px;
      padding: 2rem;
      flex: 1 1 240px;
      border: 1px solid #bed9f0;
      transition: transform 0.3s ease;
    }
    
    .plan:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(11, 43, 79, 0.1);
    }
    
    .plan .price {
      font-size: 2.2rem;
      font-weight: 700;
      color: #003056;
    }
    
    .plan h3 {
      color: #0b2b4f;
      margin: 0.5rem 0;
      text-transform: capitalize;
    }
    
    .plan ul {
      margin-top: 1.2rem;
      list-style: none;
    }
    
    .plan li {
      margin: 0.8rem 0;
      display: flex;
      align-items: center;
    }
    
    .plan li i {
      color: #1e7e34;
      margin-right: 12px;
    }
    
    .login-prompt {
      margin-top: 1rem;
      font-size: 0.9rem;
      color: #666;
      text-align: center;
      padding-top: 1rem;
      border-top: 1px dashed #bed9f0;
    }
    
    .login-prompt a {
      color: #0b2b4f;
      font-weight: bold;
      text-decoration: none;
    }
    
    .login-prompt a:hover {
      text-decoration: underline;
    }
    
    .service-btn {
      margin-top: 1rem;
      text-align: center;
    }
    
    .service-btn a {
      background: #0b2b4f;
      color: white;
      padding: 0.5rem 1rem;
      border-radius: 25px;
      text-decoration: none;
      display: inline-block;
      transition: background 0.3s;
    }
    
    .service-btn a:hover {
      background: #1a4a7a;
    }
    
    .pro-btn a {
      background: #ffc107;
      color: #0b2b4f;
      font-weight: bold;
    }
    
    .pro-btn a:hover {
      background: #e0a800;
    }
    
    .institution-btn a {
      background: #28a745;
      color: white;
    }
    
    .institution-btn a:hover {
      background: #218838;
    }
    
    hr {
      border: none;
      height: 2px;
      background: linear-gradient(90deg, #c7dff7, #b0c9e0, transparent);
      margin: 1.5rem 0;
    }
    
    /* Footer */
    footer {
      background: #dde6f2;
      padding: 1.2rem;
      text-align: center;
      color: #2b4e72;
      margin-top: auto;
    }
    
    footer a {
      color: #2b4e72;
      text-decoration: none;
      margin: 0 5px;
    }
    
    footer a:hover {
      text-decoration: underline;
    }
    
    /* Member Benefits */
    .member-benefits {
      margin-top: 2rem;
      padding: 1.5rem;
      background: #f1f9ff;
      border-radius: 20px;
    }
    
    .member-benefits h3 {
      color: #0b2b4f;
      margin-bottom: 1rem;
    }
    
    .benefits-list {
      display: flex;
      gap: 1.5rem;
      flex-wrap: wrap;
    }
    
    .benefits-list span {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .benefits-list i {
      color: #0b2b4f;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        gap: 1rem;
        padding: 1rem;
      }
      
      .nav-links {
        justify-content: center;
        gap: 1rem;
      }
      
      .auth-buttons {
        width: 100%;
        justify-content: center;
      }
      
      .page-card {
        padding: 1.5rem;
      }
      
      .pricing-table {
        gap: 1rem;
      }
      
      .plan {
        flex: 1 1 100%;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="navbar">
      <div class="logo">
        <i class="fas fa-briefcase"></i> Placements <span style="color:#ffc107;">& Colleges</span>
      </div>
      
      <div class="nav-links">
        <a href="index.php" <?php echo $current_page == 'index.php' ? 'class="active"' : ''; ?>>
          <i class="fas fa-home"></i> Home
        </a>
        <a href="search.php" <?php echo $current_page == 'search.php' ? 'class="active"' : ''; ?>>
          <i class="fas fa-search"></i> Search
        </a>
        <a href="about.php" <?php echo $current_page == 'about.php' ? 'class="active"' : ''; ?>>
          <i class="fas fa-info-circle"></i> About
        </a>
        <a href="services.php" <?php echo $current_page == 'services.php' ? 'class="active"' : ''; ?>>
          <i class="fas fa-handshake"></i> Services
        </a>
        <a href="help.php" <?php echo $current_page == 'help.php' ? 'class="active"' : ''; ?>>
          <i class="fas fa-question-circle"></i> Help
        </a>
        <a href="contact.php" <?php echo $current_page == 'contact.php' ? 'class="active"' : ''; ?>>
          <i class="fas fa-envelope"></i> Contact
        </a>
      </div>
      
      <!-- AUTH BUTTONS -->
      <div class="auth-buttons">
        <?php if ($is_logged_in): ?>
          <span class="user-badge">
            <i class="fas fa-user-circle"></i> 
            <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?>
          </span>
          <a href="?action=logout" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        <?php else: ?>
          <a href="login.php" class="login-btn">
            <i class="fas fa-sign-in-alt"></i> Login
          </a>
          <a href="register.php" class="register-btn">
            <i class="fas fa-user-plus"></i> Register
          </a>
        <?php endif; ?>
      </div>
    </div>
  </header>
  
  <main class="page-container">
    <section class="page-card">
      
      <!-- WELCOME MESSAGE -->
      <?php if ($is_logged_in): ?>
        <div class="welcome-message">
          <i class="fas fa-hand-peace" style="color: #ffc107; font-size: 1.5rem;"></i>
          <span>Welcome back, <strong><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?></strong>! Check out our premium services just for you.</span>
        </div>
      <?php else: ?>
        <div class="welcome-message">
          <i class="fas fa-info-circle" style="color: #2a6b9c; font-size: 1.5rem;"></i>
          <span><a href="login.php" style="color: #0b2b4f; font-weight: bold;">Login</a> or <a href="register.php" style="color: #0b2b4f; font-weight: bold;">Register</a> to access exclusive features.</span>
        </div>
      <?php endif; ?>
      
      <h1><i class="fas fa-handshake"></i> Our Services</h1>
      
      <!-- Dynamic date -->
      <p style="color: #666; margin-bottom: 20px;">
        <i class="fas fa-calendar"></i> Services updated: <?php echo date('F j, Y'); ?>
      </p>
      
      <div class="pricing-table">
        <!-- Basic Plan -->
        <div class="plan">
          <span class="price">₹0</span><span> / student</span>
          <h3>Basic</h3>
          <ul>
            <li><i class="fas fa-check"></i> Job listings</li>
            <li><i class="fas fa-check"></i> Apply via college</li>
            <li><i class="fas fa-check"></i> Email alerts</li>
          </ul>
          <?php if (!$is_logged_in): ?>
            <div class="login-prompt">
              <i class="fas fa-lock"></i> <a href="login.php">Login</a> to access
            </div>
          <?php else: ?>
            <div class="service-btn">
              <a href="basic-services.php"><i class="fas fa-arrow-right"></i> Access Basic</a>
            </div>
          <?php endif; ?>
        </div>
        
        <!-- Pro Plan -->
        <div class="plan">
          <span class="price">₹499</span><span> / student</span>
          <h3>Pro</h3>
          <ul>
            <li><i class="fas fa-check"></i> Resume review</li>
            <li><i class="fas fa-check"></i> Mock tests</li>
            <li><i class="fas fa-check"></i> Company preps</li>
          </ul>
          <?php if (!$is_logged_in): ?>
            <div class="login-prompt">
              <i class="fas fa-lock"></i> <a href="login.php">Login</a> to access
            </div>
          <?php else: ?>
            <div class="service-btn pro-btn">
              <a href="pro-services.php"><i class="fas fa-crown"></i> Subscribe Now</a>
            </div>
          <?php endif; ?>
        </div>
        
        <!-- Institution Plan -->
        <div class="plan">
          <span class="price">College</span><span> Suite</span>
          <h3>Institution</h3>
          <ul>
            <li><i class="fas fa-check"></i> CRM for TPO</li>
            <li><i class="fas fa-check"></i> Analytics</li>
            <li><i class="fas fa-check"></i> Bulk student upload</li>
          </ul>
          <?php if (!$is_logged_in): ?>
            <div class="login-prompt">
              <i class="fas fa-lock"></i> <a href="login.php">Login</a> to access
            </div>
          <?php else: ?>
            <div class="service-btn institution-btn">
              <a href="institution-services.php"><i class="fas fa-building"></i> Contact Sales</a>
            </div>
          <?php endif; ?>
        </div>
      </div>
      
      <hr>
      
      <!-- Contact Information with links -->
      <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap; justify-content: space-between;">
        <p style="display: flex; align-items: center; gap: 10px;">
          <i class="fas fa-phone-alt" style="color: #0b2b4f;"></i> 
          Custom placement drives & training – 
          <a href="contact.php" style="color: #0b2b4f; text-decoration: underline;">Contact us</a>
          <span style="color: #666;">(<?php echo date('Y'); ?>)</span>
        </p>
        
        <div style="display: flex; gap: 15px;">
          <a href="faq.php" style="color: #0b2b4f;"><i class="fas fa-question-circle"></i> FAQ</a>
          <a href="support.php" style="color: #0b2b4f;"><i class="fas fa-headset"></i> Support</a>
        </div>
      </div>
      
      <!-- Member Benefits for Logged-in Users -->
      <?php if ($is_logged_in): ?>
        <div class="member-benefits">
          <h3><i class="fas fa-star" style="color: #ffc107;"></i> Exclusive Member Benefits</h3>
          <div class="benefits-list">
            <span><i class="fas fa-gem"></i> Early access to jobs</span>
            <span><i class="fas fa-gem"></i> Priority support</span>
            <span><i class="fas fa-gem"></i> Free resume templates</span>
            <span><i class="fas fa-gem"></i> Webinar recordings</span>
          </div>
        </div>
      <?php endif; ?>
      
    </section>
  </main>
  
  <footer>
    <div>
      <i class="fas fa-copyright"></i> <?php echo date('Y'); ?> Placements & Colleges
    </div>
    <div style="margin-top: 10px;">
      <a href="about.php">About</a> |
      <a href="services.php">Services</a> |
      <a href="privacy.php">Privacy Policy</a> |
      <a href="terms.php">Terms of Service</a> |
      <a href="contact.php">Contact Us</a> |
      <a href="sitemap.php">Sitemap</a>
    </div>
    <div style="margin-top: 10px; font-size: 0.8rem;">
      Follow us: 
      <a href="#"><i class="fab fa-facebook"></i></a>
      <a href="#"><i class="fab fa-twitter"></i></a>
      <a href="#"><i class="fab fa-linkedin"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
    </div>
  </footer>
</body>
</html>