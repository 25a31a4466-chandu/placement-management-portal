<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Placements & Colleges · Search</title>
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
    
    .search-box { 
      display: flex; 
      gap: 1rem; 
      flex-wrap: wrap; 
      margin: 2rem 0 1rem; 
      position: relative;
    }
    .search-box input {
      flex: 2 1 300px; padding: 1rem 1.5rem; border: 2px solid #cbd6e4; border-radius: 60px;
      font-size: 1.1rem; background: white; transition: border-color 0.3s;
    }
    .search-box input:focus {
      outline: none;
      border-color: #0b2b4f;
    }
    .search-box button {
      background: #0b2b4f; border: none; color: white; padding: 0.8rem 2.5rem; border-radius: 60px;
      font-size: 1.2rem; font-weight: 600; display: inline-flex; align-items: center; gap: 12px;
      cursor: pointer; box-shadow: 0 8px 14px rgba(0,50,90,0.25);
      transition: all 0.3s;
    }
    .search-box button:hover {
      background: #ffc107;
      color: #0b2b4f;
      transform: translateY(-2px);
    }
    
    .filter-tags { 
      display: flex; 
      flex-wrap: wrap; 
      gap: 0.8rem; 
      margin: 1.8rem 0 2rem; 
    }
    .filter-tags span {
      background: #e4edf5; 
      padding: 0.6rem 1.5rem; 
      border-radius: 40px; 
      font-weight: 500; 
      color: #1e3f60;
      display: inline-flex; 
      align-items: center; 
      gap: 6px;
      cursor: pointer;
      transition: all 0.2s;
      border: 1px solid transparent;
    }
    .filter-tags span:hover {
      background: #0b2b4f;
      color: white;
      transform: translateY(-2px);
    }
    .filter-tags span i {
      font-size: 0.9rem;
    }
    
    .college-search-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 1.5rem;
      margin: 2rem 0;
    }
    .college-detail-card {
      background: #f0f6ff;
      border-radius: 30px;
      padding: 1.5rem;
      border: 1px solid #d0e2f5;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
    }
    .college-detail-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: linear-gradient(90deg, #ffc107, #0b2b4f);
      opacity: 0;
      transition: opacity 0.3s;
    }
    .college-detail-card:hover::before {
      opacity: 1;
    }
    .college-detail-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 30px rgba(11,43,79,0.15);
    }
    .college-header {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 1rem;
    }
    .college-rank-badge {
      background: #0b2b4f;
      color: #ffc107;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 1.3rem;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .college-header h3 {
      font-size: 1.3rem;
      color: #0b2b4f;
      font-weight: 700;
    }
    .college-stats {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin: 1rem 0;
    }
    .stat-badge {
      background: white;
      border-radius: 40px;
      padding: 0.6rem 1rem;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.03);
      border: 1px solid #e0eaf5;
    }
    .stat-label {
      font-size: 0.75rem;
      color: #4a6f94;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .stat-value {
      font-weight: 700;
      color: #0b2b4f;
      font-size: 1.1rem;
    }
    .placement-rate {
      background: #e0f7e9;
      color: #1f6e43;
      font-weight: 600;
      padding: 0.4rem 1rem;
      border-radius: 40px;
      display: inline-block;
      margin-top: 0.5rem;
    }
    .college-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 1rem;
      border-top: 1px dashed #b8d1e8;
      padding-top: 1rem;
    }
    .highest-package {
      background: #ffecbf;
      padding: 0.3rem 1rem;
      border-radius: 40px;
      font-weight: 600;
      color: #8a6400;
      display: flex;
      align-items: center;
      gap: 5px;
    }
    .location-tag {
      display: flex;
      align-items: center;
      gap: 4px;
      color: #1f4973;
      font-size: 0.9rem;
      background: white;
      padding: 0.3rem 1rem;
      border-radius: 30px;
    }
    
    .job-result-card {
      background: #f1f6fb; 
      border-radius: 28px; 
      padding: 1.5rem 2rem; 
      margin: 1.2rem 0;
      display: flex; 
      flex-wrap: wrap; 
      align-items: center; 
      justify-content: space-between;
      border-left: 5px solid #0b2b4f;
      transition: all 0.3s;
    }
    .job-result-card:hover {
      transform: translateX(10px);
      background: #e8f0fe;
    }
    .job-result-card i {
      color: #0b2b4f;
      margin-right: 8px;
    }
    
    .badge { 
      background: #1f6e43; 
      color: white; 
      border-radius: 40px; 
      padding: 0.3rem 1.2rem; 
      font-weight: 600;
      font-size: 0.9rem;
    }
    .badge.closing {
      background: #dc3545;
    }
    .badge.new {
      background: #0b2b4f;
    }
    
    .view-more {
      margin-top: 2rem; 
      font-style: italic; 
      color: #2b5f8a;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 1rem;
      background: #f0f6ff;
      border-radius: 40px;
    }
    
    hr { border: none; height: 2px; background: linear-gradient(90deg, #c7dff7, #b0c9e0, transparent); margin: 2rem 0; }
    
    .search-stats {
      background: #e3effa;
      border-radius: 40px;
      padding: 0.5rem 1.5rem;
      display: inline-block;
      margin-bottom: 1rem;
    }
    
    @media (max-width: 768px) { 
      .navbar { flex-direction: column; gap: 0.8rem; } 
      .nav-links { justify-content: center; }
      .auth-buttons { margin-left: 0; }
      .page-card { padding: 1.8rem; } 
      .college-search-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header>
    <div class="navbar">
      <div class="logo"><i class="fas fa-briefcase"></i> Placements <span style="color:#ffc107;">& Colleges</span></div>
      <div class="nav-links">
        <a href="index.php"><i class="fas fa-home"></i> Home</a>
        <a href="search.php" class="active"><i class="fas fa-search"></i> Search</a>
        <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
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
      <h1><i class="fas fa-magnifying-glass"></i> search colleges & placements</h1>
      
      <?php if (isset($_SESSION['user_id'])): ?>
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 40px; margin: 1rem 0;">
          <i class="fas fa-check-circle"></i> Hi <?php echo htmlspecialchars($_SESSION['username']); ?>, you can save your searches and get alerts!
        </div>
      <?php endif; ?>
      
      <!-- Search Bar with functionality -->
      <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search by college, course, location..." value="engineering colleges in AP">
        <button onclick="performSearch()"><i class="fas fa-search"></i> find</button>
      </div>
      
      <!-- Search Stats -->
      <div class="search-stats">
        <i class="fas fa-database"></i> Showing <strong>10</strong> of <strong>80+</strong> colleges
      </div>
      
      <!-- Filter Tags -->
      <div class="filter-tags">
        <span onclick="filterResults('all')"><i class="fa-solid fa-filter"></i> all filters</span>
        <span onclick="filterResults('engineering')"><i class="fas fa-graduation-cap"></i> Engineering</span>
        <span onclick="filterResults('medical')"><i class="fas fa-flask"></i> Medical</span>
        <span onclick="filterResults('iits')"><i class="fas fa-landmark"></i> IITs/NITs</span>
        <span onclick="filterResults('high-placement')"><i class="fas fa-chart-line"></i> High Placement</span>
        <span onclick="filterResults('top10')"><i class="fas fa-trophy"></i> Top 10</span>
      </div>
      
      <h2><i class="fas fa-university"></i> top colleges in Andhra Pradesh (with placement data)</h2>
      <p style="color:#2b5f8a; margin-bottom:1rem;">NIRF rankings, placement rates, and highest packages (<?php echo date('Y'); ?> estimates)</p>
      
      <div class="college-search-grid" id="collegeGrid">
        <!-- College Cards -->
        <div class="college-detail-card" data-category="engineering iits">
          <div class="college-header"><div class="college-rank-badge">#1</div><h3>IIT Tirupati</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#38</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">92%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 92% placed (<?php echo date('Y'); ?>)</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 52 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Tirupati</span></div>
        </div>
        
        <div class="college-detail-card" data-category="engineering">
          <div class="college-header"><div class="college-rank-badge">#2</div><h3>Andhra University</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#45</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">85%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 85% placed</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 38 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Visakhapatnam</span></div>
        </div>
        
        <div class="college-detail-card" data-category="engineering high-placement">
          <div class="college-header"><div class="college-rank-badge">#3</div><h3>KL University</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#63</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">88%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 88% placed</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 45 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Guntur</span></div>
        </div>
        
        <div class="college-detail-card" data-category="engineering iits">
          <div class="college-header"><div class="college-rank-badge">#4</div><h3>NIT Andhra</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#72</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">89%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 89% placed</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 41 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Tadepalligudem</span></div>
        </div>
        
        <div class="college-detail-card" data-category="engineering">
          <div class="college-header"><div class="college-rank-badge">#5</div><h3>GITAM University</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#81</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">82%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 82% placed</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 35 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Visakhapatnam</span></div>
        </div>
        
        <div class="college-detail-card" data-category="engineering">
          <div class="college-header"><div class="college-rank-badge">#6</div><h3>Sri Venkateswara Univ</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#94</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">78%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 78% placed</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 28 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Tirupati</span></div>
        </div>
        
        <div class="college-detail-card" data-category="engineering">
          <div class="college-header"><div class="college-rank-badge">#7</div><h3>JNTU Kakinada</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#101</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">76%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 76% placed</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 26 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Kakinada</span></div>
        </div>
        
        <div class="college-detail-card" data-category="engineering">
          <div class="college-header"><div class="college-rank-badge">#8</div><h3>VIT-AP University</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#112</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">81%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 81% placed</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 32 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Amaravati</span></div>
        </div>
        
        <div class="college-detail-card" data-category="engineering">
          <div class="college-header"><div class="college-rank-badge">#9</div><h3>SRM University AP</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#128</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">79%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 79% placed</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 29 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Amaravati</span></div>
        </div>
        
        <div class="college-detail-card" data-category="engineering">
          <div class="college-header"><div class="college-rank-badge">#10</div><h3>Vignan University</h3></div>
          <div class="college-stats"><div class="stat-badge"><span class="stat-label">NIRF Rank</span><div class="stat-value">#135</div></div><div class="stat-badge"><span class="stat-label">Placement %</span><div class="stat-value">74%</div></div></div>
          <div class="placement-rate"><i class="fas fa-chart-line"></i> 74% placed</div>
          <div class="college-footer"><span class="highest-package"><i class="fas fa-rupee-sign"></i> 24 LPA</span><span class="location-tag"><i class="fas fa-map-marker-alt"></i> Guntur</span></div>
        </div>
      </div>
      
      <hr>
      
      <h2><i class="fas fa-briefcase"></i> placement job listings</h2>
      
      <div class="job-result-card">
        <div><i class="fas fa-building"></i> <strong>Microsoft</strong> – SDE 1 (Bangalore)</div>
        <div class="badge new"><i class="fas fa-clock"></i> new</div>
      </div>
      
      <div class="job-result-card">
        <div><i class="fas fa-building"></i> <strong>Amazon</strong> – frontend intern (remote)</div>
        <div class="badge closing"><i class="fas fa-exclamation-circle"></i> closes soon</div>
      </div>
      
      <div class="job-result-card">
        <div><i class="fas fa-building"></i> <strong>Goldman Sachs</strong> – summer analyst</div>
        <div class="badge"><i class="fas fa-check-circle"></i> ppt held</div>
      </div>
      
      <div class="job-result-card">
        <div><i class="fas fa-building"></i> <strong>TCS</strong> – ninja / digital</div>
        <div class="badge new"><i class="fas fa-registered"></i> register</div>
      </div>
      
      <div class="view-more">
        <i class="fas fa-arrow-right"></i> 24 more job listings — use filters to narrow down
        <?php if (!isset($_SESSION['user_id'])): ?>
          <span style="margin-left: auto;">
            <a href="register.php" style="color: #0b2b4f; font-weight: 600;">Login to apply</a>
          </span>
        <?php endif; ?>
      </div>
      
    </section>
  </main>
  
  <footer style="background:#dde6f2; padding:1.2rem; text-align:center; color:#2b4e72;">
    <i class="fas fa-copyright"></i> <?php echo date('Y'); ?> Placements & Colleges · Search Jobs & Colleges
  </footer>

  <script>
    // Search functionality
    function performSearch() {
      const searchTerm = document.getElementById('searchInput').value.toLowerCase();
      const collegeCards = document.querySelectorAll('.college-detail-card');
      
      let visibleCount = 0;
      
      collegeCards.forEach(card => {
        const collegeName = card.querySelector('h3').textContent.toLowerCase();
        const location = card.querySelector('.location-tag').textContent.toLowerCase();
        
        if (collegeName.includes(searchTerm) || location.includes(searchTerm)) {
          card.style.display = 'block';
          visibleCount++;
          
          // Highlight matching cards
          card.style.background = '#fff3cd';
          setTimeout(() => {
            card.style.background = '#f0f6ff';
          }, 1000);
        } else {
          card.style.display = 'none';
        }
      });
      
      // Update search stats
      const statsDiv = document.querySelector('.search-stats');
      if (statsDiv) {
        statsDiv.innerHTML = `<i class="fas fa-database"></i> Showing <strong>${visibleCount}</strong> of <strong>${collegeCards.length}</strong> colleges`;
      }
      
      if (visibleCount === 0) {
        alert('No colleges found matching your search. Try different keywords.');
        // Reset display
        collegeCards.forEach(card => {
          card.style.display = 'block';
        });
      }
    }
    
    // Filter functionality
    function filterResults(category) {
      const collegeCards = document.querySelectorAll('.college-detail-card');
      
      if (category === 'all') {
        collegeCards.forEach(card => {
          card.style.display = 'block';
        });
        return;
      }
      
      collegeCards.forEach(card => {
        const categories = card.getAttribute('data-category');
        if (categories && categories.includes(category)) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    }
    
    // Handle enter key in search
    document.getElementById('searchInput').addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        performSearch();
      }
    });
    
    // Highlight active filter
    document.querySelectorAll('.filter-tags span').forEach(tag => {
      tag.addEventListener('click', function() {
        document.querySelectorAll('.filter-tags span').forEach(t => {
          t.style.background = '#e4edf5';
          t.style.color = '#1e3f60';
        });
        this.style.background = '#0b2b4f';
        this.style.color = 'white';
      });
    });
  </script>
</body>
</html>