<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Placements & Colleges · About</title>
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
    h3 { color: #0b2b4f; margin: 1.2rem 0 0.8rem; }
    
    .about-hero {
      background: linear-gradient(135deg, #e3efff, #f0f7ff);
      border-radius: 40px;
      padding: 2.5rem;
      margin-bottom: 2rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 2rem;
    }
    .hero-text { flex: 2; min-width: 280px; }
    .hero-text p { font-size: 1.2rem; line-height: 1.6; color: #2b3f54; margin: 1rem 0; }
    .hero-stats {
      flex: 1; background: white; border-radius: 40px; padding: 1.8rem; text-align: center;
      box-shadow: 0 10px 20px rgba(0,20,40,0.1);
    }
    .hero-stats .big-number { font-size: 3.2rem; font-weight: 800; color: #0b2b4f; line-height: 1; }
    .hero-stats .stat-label { color: #4a6f94; font-weight: 500; margin-top: 0.3rem; }
    
    .mission-section {
      background: #f0f8ff; border-radius: 40px; padding: 2rem; margin: 2rem 0;
      border-left: 8px solid #ffc107;
    }
    
    .impact-grid {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin: 2rem 0;
    }
    .impact-card {
      background: #ecf3fa; border-radius: 30px; padding: 1.8rem 1rem; text-align: center;
      transition: transform 0.3s;
    }
    .impact-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,35,65,0.1);
    }
    .impact-card i {
      font-size: 2.8rem; color: #0b2b4f; background: white; padding: 1rem; border-radius: 60px;
      margin-bottom: 1rem; box-shadow: 0 5px 10px rgba(0,0,0,0.05);
    }
    .impact-card .number { font-size: 2.2rem; font-weight: 800; color: #0b2b4f; }
    
    .team-grid {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem; margin: 2.5rem 0;
    }
    .team-member {
      background: #f5faff; border-radius: 40px; padding: 2rem 1.5rem; text-align: center;
      border: 1px solid #d7e5f5;
      transition: all 0.3s;
    }
    .team-member:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(11,43,79,0.15);
    }
    .member-photo {
      width: 140px; height: 140px; background: #cbdae9; border-radius: 50%; margin: 0 auto 1.2rem;
      display: flex; align-items: center; justify-content: center; border: 4px solid #ffc107;
      overflow: hidden;
    }
    .member-photo i { font-size: 5rem; color: #0b2b4f; opacity: 0.8; }
    .team-member .role {
      color: #ffc107; font-weight: 600; background: #0b2b4f; display: inline-block;
      padding: 0.3rem 1.2rem; border-radius: 40px; font-size: 0.9rem; margin: 0.5rem 0;
    }
    .bio {
      color: #4a6f94;
      font-size: 0.95rem;
      line-height: 1.5;
    }
    
    .partner-strip {
      background: #ecf3fa; border-radius: 60px; padding: 1.5rem; margin: 2rem 0;
      display: flex; flex-wrap: wrap; align-items: center; justify-content: space-around; gap: 1.5rem;
    }
    .partner-item { 
      display: flex; flex-direction: column; align-items: center;
      transition: transform 0.2s;
    }
    .partner-item:hover {
      transform: scale(1.1);
    }
    .partner-item i { 
      font-size: 2.5rem; 
      color: #0b2b4f;
      transition: color 0.2s;
    }
    .partner-item:hover i {
      color: #ffc107;
    }
    .partner-item span {
      font-weight: 500;
      color: #1f4973;
    }
    
    .success-story {
      background: linear-gradient(135deg, #f9f1e0 0%, #fff4e5 100%);
      border-radius: 40px;
      padding: 2rem;
      margin: 2rem 0;
      border-right: 8px solid #0b2b4f;
    }
    
    hr { border: none; height: 2px; background: linear-gradient(90deg, #c7dff7, #b0c9e0, transparent); margin: 2rem 0; }
    
    .cta-button {
      display: inline-block;
      background: #0b2b4f;
      color: white;
      padding: 1rem 2.5rem;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      margin-top: 1rem;
      transition: all 0.3s;
    }
    .cta-button:hover {
      background: #ffc107;
      color: #0b2b4f;
      transform: translateY(-2px);
    }
    
    @media (max-width: 768px) { 
      .navbar { flex-direction: column; gap: 0.8rem; } 
      .nav-links { justify-content: center; }
      .auth-buttons { margin-left: 0; }
      .page-card { padding: 1.8rem; } 
      .about-hero { flex-direction: column; }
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
        <a href="about.php" class="active"><i class="fas fa-info-circle"></i> About</a>
        <a href="services.php"><i class="fas fa-handshake"></i> Services</a>
        <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
        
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
      <h1><i class="fas fa-users"></i> about placements & colleges</h1>
      
      <?php if (isset($_SESSION['user_id'])): ?>
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 40px; margin: 1rem 0;">
          <i class="fas fa-check-circle"></i> Thanks for being part of our community, <?php echo htmlspecialchars($_SESSION['username']); ?>!
        </div>
      <?php endif; ?>
      
      <div class="about-hero">
        <div class="hero-text">
          <h2 style="margin-top:0;">India's most trusted placement platform</h2>
          <p>Founded in 2020, we've grown from a small idea to a movement that connects <strong>1,20,000+ students</strong> with <strong>500+ recruiters</strong> across the country. Our mission is to make campus placements transparent, data-driven, and accessible to every student.</p>
        </div>
        <div class="hero-stats">
          <div class="big-number">94%</div><div class="stat-label">Overall placement rate</div>
          <hr style="margin:1rem 0; opacity:0.2;">
          <div style="display:flex; justify-content:space-around;">
            <div><span class="big-number" style="font-size:2rem;">500+</span><br><span class="stat-label">recruiters</span></div>
            <div><span class="big-number" style="font-size:2rem;">80+</span><br><span class="stat-label">colleges</span></div>
          </div>
        </div>
      </div>
      
      <div class="mission-section">
        <h2><i class="fas fa-bullseye"></i> our mission</h2>
        <p style="font-size:1.3rem;">"To bridge the gap between academic excellence and industry expectations by providing a seamless placement management ecosystem."</p>
      </div>
      
      <h2><i class="fas fa-chart-bar"></i> placement impact (<?php echo date('Y'); ?>)</h2>
      <div class="impact-grid">
        <div class="impact-card"><i class="fas fa-briefcase"></i><div class="number">12,450+</div><div>job offers made</div></div>
        <div class="impact-card"><i class="fas fa-building"></i><div class="number">₹42.5L</div><div>highest package</div></div>
        <div class="impact-card"><i class="fas fa-graduation-cap"></i><div class="number">8,900+</div><div>students placed</div></div>
        <div class="impact-card"><i class="fas fa-chart-line"></i><div class="number">₹8.2L</div><div>average package</div></div>
      </div>
      
      <h2><i class="fas fa-users-gear"></i> meet our leadership team</h2>
      <div class="team-grid">
        <div class="team-member">
          <div class="member-photo"><i class="fas fa-user-tie"></i></div>
          <h3>Anjali Sharma</h3>
          <div class="role">Founder & CEO</div>
          <p class="bio">Ex-placement head at IIT Delhi with 15+ years of experience.</p>
        </div>
        <div class="team-member">
          <div class="member-photo"><i class="fas fa-user-graduate"></i></div>
          <h3>Rahul Mehta</h3>
          <div class="role">Director of Placements</div>
          <p class="bio">Former TPO at BITS Pilani, placed 5,000+ students.</p>
        </div>
        <div class="team-member">
          <div class="member-photo"><i class="fas fa-user-cog"></i></div>
          <h3>Neha Kapoor</h3>
          <div class="role">Head of Operations</div>
          <p class="bio">MBA from XLRI, expert in college-corporate partnerships.</p>
        </div>
        <div class="team-member">
          <div class="member-photo"><i class="fas fa-user-astronaut"></i></div>
          <h3>Dr. Suresh Kumar</h3>
          <div class="role">Chief Advisor</div>
          <p class="bio">Former Director of IIT Tirupati, pioneer in placement reforms.</p>
        </div>
      </div>
      
      <h2><i class="fas fa-handshake"></i> our partner institutions</h2>
      <div class="partner-strip">
        <div class="partner-item"><i class="fas fa-university"></i><span>IIT Tirupati</span></div>
        <div class="partner-item"><i class="fas fa-university"></i><span>Andhra University</span></div>
        <div class="partner-item"><i class="fas fa-university"></i><span>NIT Andhra</span></div>
        <div class="partner-item"><i class="fas fa-university"></i><span>KL University</span></div>
        <div class="partner-item"><i class="fas fa-university"></i><span>GITAM</span></div>
        <div class="partner-item"><i class="fas fa-university"></i><span>SRM AP</span></div>
      </div>
      
      <div class="success-story">
        <h2><i class="fas fa-star"></i> success story: <?php echo date('Y'); ?> batch</h2>
        <p style="font-size:1.2rem;"><i class="fas fa-quote-left" style="color:#ffc107;"></i> Through Placements & Colleges, our students received 450+ offers from 80+ companies. The highest package reached ₹52 LPA at Microsoft. <i class="fas fa-quote-right" style="color:#ffc107;"></i></p>
        <p><strong>— Prof. V. Reddy</strong>, Placement Officer, IIT Tirupati</p>
      </div>
      
      <h2><i class="fas fa-building"></i> top recruiters</h2>
      <div class="partner-strip">
        <div class="partner-item"><i class="fab fa-microsoft"></i><span>Microsoft</span></div>
        <div class="partner-item"><i class="fab fa-google"></i><span>Google</span></div>
        <div class="partner-item"><i class="fab fa-amazon"></i><span>Amazon</span></div>
        <div class="partner-item"><i class="fab fa-apple"></i><span>Apple</span></div>
        <div class="partner-item"><i class="fas fa-landmark"></i><span>Goldman</span></div>
        <div class="partner-item"><i class="fas fa-briefcase"></i><span>TCS</span></div>
      </div>
      
      <hr>
      
      <!-- Call to Action -->
      <div style="text-align: center; padding: 2rem;">
        <p style="font-size:1.2rem; margin-bottom:1.5rem;">Join 80+ colleges and 500+ companies transforming campus placements.</p>
        
        <?php if (!isset($_SESSION['user_id'])): ?>
          <a href="register.php" class="cta-button">
            <i class="fas fa-user-plus"></i> Join Our Community Today
          </a>
        <?php else: ?>
          <a href="profile.php" class="cta-button">
            <i class="fas fa-arrow-right"></i> Complete Your Profile
          </a>
        <?php endif; ?>
      </div>
      
    </section>
  </main>
  
  <footer style="background:#dde6f2; padding:1.2rem; text-align:center; color:#2b4e72;">
    <i class="fas fa-copyright"></i> <?php echo date('Y'); ?> Placements & Colleges · About Us
  </footer>
</body>
</html>