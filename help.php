<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Placements & Colleges · Help</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Roboto, sans-serif; }
    body { background: #f4f7fc; display: flex; flex-direction: column; min-height: 100vh; }
    .navbar {
      background: #0b2b4f; color: white; padding: 0.9rem 2rem;
      display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;
    }
    .logo { font-size: 1.8rem; font-weight: 600; }
    .logo i { color: #ffc107; margin-right: 6px; }
    .nav-links { display: flex; gap: 2rem; flex-wrap: wrap; align-items: center; }
    .nav-links a {
      color: #e0e9f5; text-decoration: none; font-weight: 500; font-size: 1.1rem;
      padding: 0.5rem 0; border-bottom: 2px solid transparent; transition: 0.2s;
      display: inline-flex; align-items: center; gap: 8px;
    }
    .nav-links a:hover, .nav-links a.active { color: white; border-bottom-color: #ffc107; }
    
    /* Auth Buttons */
    .auth-buttons {
      display: flex;
      gap: 1rem;
      margin-left: 1rem;
    }
    .btn-login, .btn-register, .btn-logout, .btn-profile {
      padding: 0.5rem 1.2rem;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-login {
      background: transparent;
      color: white;
      border: 2px solid #ffc107;
    }
    .btn-login:hover {
      background: #ffc107;
      color: #0b2b4f;
    }
    .btn-register {
      background: #ffc107;
      color: #0b2b4f;
    }
    .btn-register:hover {
      background: #ffd54f;
      transform: translateY(-2px);
    }
    .btn-logout {
      background: #dc3545;
      color: white;
    }
    .btn-logout:hover {
      background: #c82333;
    }
    .btn-profile {
      background: #28a745;
      color: white;
    }
    .btn-profile:hover {
      background: #218838;
    }
    
    .welcome-message {
      background: linear-gradient(135deg, #ffc107 0%, #ffd54f 100%);
      color: #0b2b4f;
      padding: 0.5rem 1.5rem;
      border-radius: 30px;
      font-weight: 600;
      margin-right: 1rem;
    }
    
    .page-container { flex: 1; max-width: 1300px; width: 100%; margin: 2rem auto; padding: 0 2rem; }
    .page-card {
      background: white; border-radius: 32px; padding: 2.5rem 2.8rem;
      box-shadow: 0 20px 35px -8px rgba(0,35,65,0.15);
    }
    h1 { 
      font-size: 2.4rem; font-weight: 600; color: #0b2b4f; margin-bottom: 1rem; 
      display: flex; align-items: center; gap: 12px; 
    }
    h1 i { color: #2a6b9c; }
    h2 { color: #1f4a7a; font-weight: 500; margin: 1.5rem 0 1rem 0; font-size: 1.8rem; }
    
    .help-search {
      background: #deecf9; border-radius: 100px; padding: 0.2rem 0.2rem 0.2rem 2rem;
      display: flex; justify-content: space-between; margin: 2rem 0;
      border: 2px solid #c0d4eb;
    }
    .help-search input {
      background: transparent; border: none; flex: 1; font-size: 1.1rem; outline: none;
      padding: 0.8rem 0;
    }
    .help-search button {
      background: #0b2b4f; color: white; border: none; border-radius: 60px; 
      padding: 0.8rem 2rem; font-weight: 600; cursor: pointer;
      transition: background 0.3s;
    }
    .help-search button:hover {
      background: #ffc107;
      color: #0b2b4f;
    }
    
    .faq-item {
      background: #f2f8ff; border-radius: 30px; padding: 1.2rem 2rem; margin: 1rem 0;
      border-left: 5px solid #ffc107;
      transition: transform 0.2s;
    }
    .faq-item:hover {
      transform: translateX(10px);
      background: #e8f0fe;
    }
    .faq-item i {
      color: #0b2b4f;
      margin-right: 10px;
    }
    
    .contact-box {
      background: linear-gradient(135deg, #e5eff9 0%, #d4e4f5 100%);
      border-radius: 30px; 
      margin-top: 2rem; 
      padding: 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .contact-box i {
      font-size: 2rem;
      color: #0b2b4f;
    }
    .contact-info {
      display: flex;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
    }
    .live-chat-btn {
      background: #0b2b4f;
      color: white;
      padding: 0.8rem 2rem;
      border-radius: 40px;
      text-decoration: none;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: background 0.3s;
    }
    .live-chat-btn:hover {
      background: #ffc107;
      color: #0b2b4f;
    }
    
    .category-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin: 1.5rem 0;
    }
    .category-card {
      background: #f8fdff;
      border-radius: 20px;
      padding: 1.5rem;
      text-align: center;
      border: 1px solid #d7e5f5;
      transition: all 0.3s;
    }
    .category-card:hover {
      background: #0b2b4f;
      color: white;
      transform: translateY(-5px);
    }
    .category-card:hover i,
    .category-card:hover h3 {
      color: white;
    }
    .category-card i {
      font-size: 2.5rem;
      color: #0b2b4f;
      margin-bottom: 1rem;
    }
    .category-card h3 {
      color: #1f4a7a;
    }
    
    @media (max-width: 768px) { 
      .navbar { flex-direction: column; gap: 0.8rem; } 
      .nav-links { justify-content: center; }
      .auth-buttons { margin-left: 0; }
      .page-card { padding: 1.8rem; } 
      .contact-box { flex-direction: column; text-align: center; }
    }
  </style>
</head>
<body>
  <header>
    <div class="navbar">
      <div class="logo"><i class="fas fa-briefcase"></i> Placements <span style="color:#ffc107;">& Colleges</span></div>
      <div class="nav-links">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <a href="search.php"><i class="fas fa-search"></i> Search</a>
        <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
        <a href="services.php"><i class="fas fa-handshake"></i> Services</a>
        <a href="help.php" class="active"><i class="fas fa-question-circle"></i> Help</a>
        
        <!-- Auth Buttons based on session -->
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="welcome-message">
            <i class="fas fa-user"></i> Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
          </span>
          <a href="profile.php" class="btn-profile"><i class="fas fa-user-edit"></i> Profile</a>
          <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        <?php else: ?>
          <div class="auth-buttons">
            <a href="login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="register.php" class="btn-register"><i class="fas fa-user-plus"></i> Register</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </header>
  
  <main class="page-container">
    <section class="page-card">
      <h1><i class="fas fa-circle-question"></i> help center</h1>
      
      <?php if (isset($_SESSION['user_id'])): ?>
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 40px; margin: 1rem 0;">
          <i class="fas fa-check-circle"></i> Need assistance, <?php echo htmlspecialchars($_SESSION['username']); ?>? We're here to help!
        </div>
      <?php endif; ?>
      
      <!-- Search Bar -->
      <div class="help-search">
        <input type="text" id="helpSearch" placeholder="how can we help? (try: reset password, apply, resume)" value="reset password">
        <button onclick="searchHelp()"><i class="fas fa-search"></i> search</button>
      </div>
      
      <!-- Help Categories -->
      <h2><i class="fas fa-th-large"></i> help categories</h2>
      <div class="category-grid">
        <div class="category-card">
          <i class="fas fa-user-graduate"></i>
          <h3>Student Guide</h3>
          <p style="color: #666; font-size: 0.9rem;">Getting started</p>
        </div>
        <div class="category-card">
          <i class="fas fa-briefcase"></i>
          <h3>Placements</h3>
          <p style="color: #666; font-size: 0.9rem;">Application process</p>
        </div>
        <div class="category-card">
          <i class="fas fa-file-alt"></i>
          <h3>Resume & Docs</h3>
          <p style="color: #666; font-size: 0.9rem;">Guidelines</p>
        </div>
        <div class="category-card">
          <i class="fas fa-lock"></i>
          <h3>Account</h3>
          <p style="color: #666; font-size: 0.9rem;">Login & security</p>
        </div>
      </div>
      
      <!-- Frequently Asked Questions -->
      <h2><i class="fas fa-star"></i> frequent questions</h2>
      
      <div class="faq-item" id="faq1">
        <i class="fas fa-chevron-right"></i> 
        <strong>How do I apply for a job?</strong> – 
        <span>Visit the <a href="search.php" style="color: #0b2b4f; font-weight: 600;">Search page</a>, browse available positions, click on any result and fill the application form. Make sure your profile is complete before applying.</span>
      </div>
      
      <div class="faq-item" id="faq2">
        <i class="fas fa-chevron-right"></i> 
        <strong>My placement coordinator isn't responding</strong> – 
        <span>Raise a support ticket through your dashboard, or contact us directly via live chat. Our team typically responds within 24 hours.</span>
      </div>
      
      <div class="faq-item" id="faq3">
        <i class="fas fa-chevron-right"></i> 
        <strong>Can I edit my resume after submission?</strong> – 
        <span>Yes, you can update your resume before the application deadline. After submission, please contact your placement coordinator for any changes.</span>
      </div>
      
      <div class="faq-item" id="faq4">
        <i class="fas fa-chevron-right"></i> 
        <strong>I forgot my password</strong> – 
        <span>Use the "Forgot Password" link on the <a href="login.php" style="color: #0b2b4f; font-weight: 600;">Login page</a>. You'll receive an email with instructions to reset your password.</span>
      </div>
      
      <div class="faq-item" id="faq5">
        <i class="fas fa-chevron-right"></i> 
        <strong>How do I update my profile information?</strong> – 
        <span>After logging in, go to your <a href="profile.php" style="color: #0b2b4f; font-weight: 600;">Profile page</a> where you can update your personal information, email, and password.</span>
      </div>
      
      <!-- Contact Section -->
      <div class="contact-box">
        <div class="contact-info">
          <i class="fas fa-headset"></i>
          <div>
            <h3 style="color: #0b2b4f;">Still need help?</h3>
            <p style="color: #2b4e72;">Our support team is ready to assist you</p>
          </div>
        </div>
        <div>
          <a href="#" onclick="alert('Live chat demo - This would connect to a real chat system')" class="live-chat-btn">
            <i class="fas fa-comment-dots"></i> Live Chat
          </a>
          <a href="mailto:support@placementscolleges.edu" style="margin-left: 1rem; color: #0b2b4f;">
            <i class="fas fa-envelope"></i> Email
          </a>
        </div>
      </div>
      
      <!-- Contact Information -->
      <div style="display: flex; flex-wrap: wrap; gap: 2rem; margin-top: 2rem; padding: 1rem; background: #f0f6ff; border-radius: 30px;">
        <div style="flex: 1; min-width: 200px;">
          <i class="fas fa-phone-alt" style="color: #0b2b4f;"></i>
          <h4 style="color: #1f4a7a;">Phone Support</h4>
          <p>+91 123-456-7890</p>
          <p style="font-size: 0.9rem; color: #666;">Mon-Fri, 9AM-6PM</p>
        </div>
        <div style="flex: 1; min-width: 200px;">
          <i class="fas fa-envelope" style="color: #0b2b4f;"></i>
          <h4 style="color: #1f4a7a;">Email</h4>
          <p>support@placementscolleges.edu</p>
          <p style="font-size: 0.9rem; color: #666;">24/7 support</p>
        </div>
        <div style="flex: 1; min-width: 200px;">
          <i class="fas fa-map-marker-alt" style="color: #0b2b4f;"></i>
          <h4 style="color: #1f4a7a;">Office</h4>
          <p>Visakhapatnam, Andhra Pradesh</p>
          <p style="font-size: 0.9rem; color: #666;">India</p>
        </div>
      </div>
      
    </section>
  </main>
  
  <footer style="background:#dde6f2; padding:1.2rem; text-align:center; color:#2b4e72;">
    <i class="fas fa-copyright"></i> <?php echo date('Y'); ?> Placements & Colleges · Help Center
  </footer>

  <script>
    // Simple search functionality
    function searchHelp() {
      const searchTerm = document.getElementById('helpSearch').value.toLowerCase();
      const faqItems = document.querySelectorAll('.faq-item');
      
      let found = false;
      faqItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
          item.style.display = 'block';
          item.style.background = '#fff3cd';
          item.style.borderLeft = '5px solid #ffc107';
          found = true;
          
          // Highlight the matching text (simple version)
          setTimeout(() => {
            item.style.background = '#f2f8ff';
          }, 2000);
        } else {
          item.style.display = 'none';
        }
      });
      
      if (!found) {
        alert('No results found. Please try different keywords or contact support.');
        // Reset display
        faqItems.forEach(item => {
          item.style.display = 'block';
          item.style.background = '#f2f8ff';
        });
      }
    }
    
    // Handle enter key in search
    document.getElementById('helpSearch').addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        searchHelp();
      }
    });
  </script>
</body>
</html>