<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Placements & Colleges · Home</title>
  <!-- Font Awesome Icons -->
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
      box-shadow: 0 20px 35px -8px rgba(0,35,65,0.15); border: 1px solid rgba(255,255,255,0.5);
    }
    h1 {
      font-size: 2.4rem; font-weight: 600; color: #0b2b4f; margin-bottom: 1rem;
      display: flex; align-items: center; gap: 12px;
    }
    h1 i { color: #2a6b9c; }
    h2 { color: #1f4a7a; font-weight: 500; margin: 1.5rem 0 1rem 0; font-size: 1.8rem; }
    
    .stats-grid {
      display: flex; gap: 2rem; flex-wrap: wrap; margin: 2.5rem 0 1rem;
    }
    .stat-item {
      background: #e9f0f9; border-radius: 40px; padding: 1.5rem 2rem;
      flex: 1 1 160px; text-align: center; box-shadow: inset 0 1px 5px rgba(255,255,255,0.8), 0 8px 12px rgba(0,20,40,0.08);
    }
    .stat-item i { font-size: 2.8rem; color: #0b2b4f; }
    .stat-item .number { font-size: 2.2rem; font-weight: 700; color: #003366; }
    
    .feature-grid {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 1.8rem; margin: 2rem 0;
    }
    .feat {
      background: #f8fdff; border-radius: 28px; padding: 1.5rem 1.2rem; border: 1px solid #d7e5f5;
    }
    .feat i {
      font-size: 2rem; background: #0b2b4f; color: white; padding: 12px; border-radius: 50%; margin-bottom: 0.8rem;
    }
    
    .company-strip {
      background: #ecf3fa;
      border-radius: 60px;
      padding: 1.8rem 2rem;
      margin: 2rem 0 1rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-around;
      gap: 2rem 1.5rem;
    }
    .company-logo {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      min-width: 90px;
    }
    .company-logo i {
      font-size: 3rem;
      color: #0b2b4f;
      background: white;
      padding: 12px;
      border-radius: 50%;
      box-shadow: 0 6px 12px rgba(0,30,60,0.1);
      transition: 0.2s;
    }
    .company-logo span {
      font-weight: 600;
      color: #1f4973;
      font-size: 1rem;
    }
    .company-logo:hover i {
      background: #ffc107;
      color: #0b2b4f;
      transform: scale(1.05);
    }
    
    .colleges-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 1rem;
      margin: 2rem 0 1.5rem;
    }
    .college-card {
      background: #f0f6ff;
      border-radius: 30px;
      padding: 1rem 1.2rem;
      display: flex;
      align-items: center;
      gap: 15px;
      border: 1px solid #d0e2f5;
      transition: all 0.2s;
    }
    .college-card:hover {
      background: #e3f0fd;
      transform: translateY(-3px);
      box-shadow: 0 10px 18px rgba(11,43,79,0.12);
    }
    .college-icon {
      background: #0b2b4f;
      color: #ffc107;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      font-weight: 700;
    }
    .college-details {
      flex: 1;
    }
    .college-name {
      font-weight: 700;
      color: #0b2b4f;
      font-size: 1.05rem;
      line-height: 1.3;
    }
    .college-location {
      font-size: 0.85rem;
      color: #4a6f94;
      display: flex;
      align-items: center;
      gap: 4px;
      margin-top: 4px;
    }
    .college-location i {
      font-size: 0.7rem;
      color: #ffc107;
    }
    
    hr { border: none; height: 2px; background: linear-gradient(90deg, #c7dff7, #b0c9e0, transparent); margin: 1.5rem 0; }
    
    @media (max-width: 768px) { 
      .navbar { flex-direction: column; gap: 0.8rem; } 
      .nav-links { justify-content: center; }
      .auth-buttons { margin-left: 0; }
      .page-card { padding: 1.8rem; } 
      .colleges-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header>
    <div class="navbar">
      <div class="logo"><i class="fas fa-briefcase"></i> Placements <span style="color:#ffc107;">& Colleges</span></div>
      <div class="nav-links">
        <a href="index.php" class="active"><i class="fas fa-home"></i> Home</a>
        <a href="search.php"><i class="fas fa-search"></i> Search</a>
        <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
        <a href="services.php"><i class="fas fa-handshake"></i> Services</a>
        <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
        
        <!-- Auth Buttons based on session -->
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="welcome-message">
            <i class="fas fa-user"></i> Welcome, <?php echo $_SESSION['username']; ?>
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
      <h1><i class="fas fa-building"></i> placement dashboard</h1>
      <p style="font-size:1.3rem; color:#1f4973;">Welcome to the ultimate campus placement management system.</p>
      
      <?php if (isset($_SESSION['user_id'])): ?>
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 40px; margin: 1rem 0;">
          <i class="fas fa-check-circle"></i> You are logged in as <strong><?php echo $_SESSION['username']; ?></strong>
        </div>
      <?php endif; ?>
      
      <div class="stats-grid">
        <div class="stat-item"><i class="fas fa-building"></i> <div class="number">160+</div><div>partner companies</div></div>
        <div class="stat-item"><i class="fas fa-user-graduate"></i> <div class="number">1.2k</div><div>active students</div></div>
        <div class="stat-item"><i class="fas fa-check-circle"></i> <div class="number">94%</div><div>placed this year</div></div>
      </div>
      
      <h2><i class="fas fa-star"></i> upcoming drives</h2>
      <div class="feature-grid">
        <div class="feat"><i class="fas fa-laptop-code"></i> <h3>TechCorp</h3> <span>Aug 30 - SDE, QA</span></div>
        <div class="feat"><i class="fas fa-chart-line"></i> <h3>FinServe</h3> <span>Sep 5 - analyst</span></div>
        <div class="feat"><i class="fas fa-flask"></i> <h3>BioMed</h3> <span>Sep 12 - R&D</span></div>
        <div class="feat"><i class="fas fa-pen"></i> <h3>Designy</h3> <span>Sep 18 - UI/UX</span></div>
      </div>
      
      <h2><i class="fas fa-building"></i> top recruiting partners</h2>
      <div class="company-strip">
        <div class="company-logo"><i class="fab fa-microsoft"></i><span>Microsoft</span></div>
        <div class="company-logo"><i class="fab fa-google"></i><span>Google</span></div>
        <div class="company-logo"><i class="fab fa-amazon"></i><span>Amazon</span></div>
        <div class="company-logo"><i class="fab fa-apple"></i><span>Apple</span></div>
        <div class="company-logo"><i class="fab fa-facebook"></i><span>Meta</span></div>
        <div class="company-logo"><i class="fas fa-landmark"></i><span>Goldman</span></div>
        <div class="company-logo"><i class="fas fa-briefcase"></i><span>TCS</span></div>
        <div class="company-logo"><i class="fas fa-chart-simple"></i><span>Infosys</span></div>
      </div>
      
      <h2><i class="fas fa-graduation-cap"></i> top 20 colleges in Andhra Pradesh</h2>
      <p style="color:#2b5f8a; margin-bottom:1rem;">Leading institutions based on NIRF rankings, reputation, and placement records</p>
      
      <div class="colleges-grid">
        <div class="college-card"><div class="college-icon">1</div><div class="college-details"><div class="college-name">IIT Tirupati</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Tirupati</div></div></div>
        <div class="college-card"><div class="college-icon">2</div><div class="college-details"><div class="college-name">Andhra University</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Visakhapatnam</div></div></div>
        <div class="college-card"><div class="college-icon">3</div><div class="college-details"><div class="college-name">KL University</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Guntur</div></div></div>
        <div class="college-card"><div class="college-icon">4</div><div class="college-details"><div class="college-name">NIT Andhra Pradesh</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Tadepalligudem</div></div></div>
        <div class="college-card"><div class="college-icon">5</div><div class="college-details"><div class="college-name">GITAM University</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Visakhapatnam</div></div></div>
        <div class="college-card"><div class="college-icon">6</div><div class="college-details"><div class="college-name">Sri Venkateswara University</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Tirupati</div></div></div>
        <div class="college-card"><div class="college-icon">7</div><div class="college-details"><div class="college-name">JNTU Kakinada</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Kakinada</div></div></div>
        <div class="college-card"><div class="college-icon">8</div><div class="college-details"><div class="college-name">VIT-AP University</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Amaravati</div></div></div>
        <div class="college-card"><div class="college-icon">9</div><div class="college-details"><div class="college-name">SRM University AP</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Amaravati</div></div></div>
        <div class="college-card"><div class="college-icon">10</div><div class="college-details"><div class="college-name">Vignan University</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Guntur</div></div></div>
        <div class="college-card"><div class="college-icon">11</div><div class="college-details"><div class="college-name">Acharya Nagarjuna University</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Guntur</div></div></div>
        <div class="college-card"><div class="college-icon">12</div><div class="college-details"><div class="college-name">JNTU Anantapur</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Anantapur</div></div></div>
        <div class="college-card"><div class="college-icon">13</div><div class="college-details"><div class="college-name">AU College of Engineering</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Visakhapatnam</div></div></div>
        <div class="college-card"><div class="college-icon">14</div><div class="college-details"><div class="college-name">IIM Visakhapatnam</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Visakhapatnam</div></div></div>
        <div class="college-card"><div class="college-icon">15</div><div class="college-details"><div class="college-name">AIIMS Mangalagiri</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Mangalagiri</div></div></div>
        <div class="college-card"><div class="college-icon">16</div><div class="college-details"><div class="college-name">Rashtriya Sanskrit Vidyapeetha</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Tirupati</div></div></div>
        <div class="college-card"><div class="college-icon">17</div><div class="college-details"><div class="college-name">IIIT Sri City</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Sri City</div></div></div>
        <div class="college-card"><div class="college-icon">18</div><div class="college-details"><div class="college-name">GVP College of Engineering</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Visakhapatnam</div></div></div>
        <div class="college-card"><div class="college-icon">19</div><div class="college-details"><div class="college-name">PVP Siddhartha Institute</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Vijayawada</div></div></div>
        <div class="college-card"><div class="college-icon">20</div><div class="college-details"><div class="college-name">Sri Sathya Sai Institute</div><div class="college-location"><i class="fas fa-map-marker-alt"></i> Puttaparthi</div></div></div>
      </div>
      
      <hr>
      <span style="display:inline-block; background:#e0ebf9; padding:0.5rem 2rem; border-radius:40px;">
        <i class="fas fa-calendar-alt"></i> 3 new placements recorded today
      </span>
    </section>
  </main>
  
  <footer style="background:#dde6f2; padding:1.2rem; text-align:center; color:#2b4e72;">
    <i class="fas fa-copyright"></i> <?php echo date('Y'); ?> Placements & Colleges · All rights reserved
  </footer>
</body>
</html>