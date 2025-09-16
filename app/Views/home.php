<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Onyx Food Ordering</title>
  <link rel="stylesheet" href="styles.css" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100vh;
      margin: 0;
      padding: 0;
      font-family: 'Inter', sans-serif;
      background: rgba(255, 255, 255, 0.95);
      overflow: hidden;
      width: 100vw;
      box-sizing: border-box;
    }

    .homepage-wrapper {
      height: 100vh;
      width: 100vw;
      display: flex;
      flex-direction: column;
      background: rgba(255, 255, 255, 0.95);
      overflow: hidden;
      box-sizing: border-box;
    }

    .hero-section {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      height: calc(100vh - 80px);
      margin-top: 80px;
      background: rgba(255, 255, 255, 0.95);
      overflow: hidden;
      box-sizing: border-box;
    }

    .split-layout {
      display: flex;
      width: 100%;
      height: 100%;
      max-width: 1600px;
      margin: 0 auto;
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
      box-sizing: border-box;
    }

    .image-side {
      flex: 1;
      background: url('assets/background.jpg') center/cover no-repeat;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 0;
      border-radius: 50%;
      margin: 2rem;
      margin-top: 47px;
      aspect-ratio: 1;
      width: 600px;
      height: 600px;
      max-width: 600px;
      max-height: 700px;
      box-sizing: border-box;
    }

    .image-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.1) 100%);
      border-radius: 50%;
    }

    .content-side {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 4rem;
      background: rgba(255, 255, 255, 0.95);
      position: relative;
      min-height: 0;
      box-sizing: border-box;
    }

    .hero-content {
      text-align: center;
      color: #333;
      max-width: 500px;
      z-index: 2;
      position: relative;
    }

    .hero-title {
      font-size: clamp(2.5rem, 4vw, 3.5rem);
      font-weight: 700;
      margin-bottom: 1rem;
      line-height: 1.2;
      color: #ff6b35;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }

    .hero-subtitle {
      font-size: clamp(1.1rem, 2vw, 1.3rem);
      margin-bottom: 2.5rem;
      font-weight: 400;
      color: #666;
      line-height: 1.6;
    }

    .hero-buttons {
      display: flex;
      gap: 1rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 180px;
      height: 56px;
      text-align: center;
      background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
      color: #fff;
      padding: 0 2rem;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.1rem;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
      position: relative;
      overflow: hidden;
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .btn:hover::before {
      left: 100%;
    }

    .btn i {
      margin-right: 10px;
      font-size: 1.2rem;
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
      background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    }

    .btn.admin-btn {
      background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .btn.admin-btn:hover {
      box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
      background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    }

    /* Modal Styles */
    .modal-overlay {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(5px);
      align-items: center;
      justify-content: center;
      animation: fadeIn 0.3s ease;
    }

    .modal-content {
      background: #fff;
      border-radius: 16px;
      max-width: 400px;
      width: 90%;
      padding: 2rem;
      position: relative;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
      animation: slideUp 0.3s ease;
    }

    .modal-close {
      position: absolute;
      top: 1rem;
      right: 1.5rem;
      background: none;
      border: none;
      font-size: 1.8rem;
      cursor: pointer;
      color: #6b7280;
      transition: color 0.3s ease;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
    }

    .modal-close:hover {
      color: #ef4444;
      background: #fef2f2;
    }

    .modal-title {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      color: #1f2937;
      text-align: center;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 600;
      color: #374151;
      font-size: 0.95rem;
    }

    .form-input {
      width: 100%;
      padding: 0.875rem 1rem;
      border-radius: 8px;
      border: 2px solid #e5e7eb;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: #f9fafb;
    }

    .form-input:focus {
      outline: none;
      border-color: #2563eb;
      background: #fff;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-submit {
      width: 100%;
      background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 0.875rem 0;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .form-submit:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
      background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes slideUp {
      from { 
        opacity: 0;
        transform: translateY(30px);
      }
      to { 
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
      .split-layout {
        flex-direction: column;
        max-width: 90%;
        margin: 2rem auto;
      }

      .image-side {
        min-height: 300px;
      }

      .content-side {
        padding: 2rem;
      }
    }

    @media (max-width: 768px) {
      .hero-section {
        margin-top: 60px;
        padding: 1rem;
      }

      .split-layout {
        margin: 1rem auto;
        border-radius: 12px;
      }

      .image-side {
        min-height: 250px;
      }

      .content-side {
        padding: 1.5rem;
      }

      .hero-buttons {
        flex-direction: column;
        align-items: center;
      }

      .btn {
        width: 100%;
        max-width: 280px;
      }

      .modal-content {
        margin: 1rem;
        padding: 1.5rem;
      }
    }

    @media (max-width: 480px) {
      .hero-title {
        font-size: 2rem;
      }

      .hero-subtitle {
        font-size: 1rem;
      }

      .btn {
        height: 48px;
        font-size: 1rem;
      }

      .split-layout {
        margin: 0.5rem auto;
        border-radius: 8px;
      }
    }
  </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="homepage-wrapper">
  <section class="hero-section">
    <div class="split-layout">
      <div class="content-side">
        <div class="hero-content">
          <h1 class="hero-title">Onyx<br>e-Link System</h1>
          <!-- <p class="hero-subtitle">Quality service,<br>made simple for you.</p> -->
          <div class="hero-buttons">
            <a href="menu" class="btn customer-btn">
              <i class="fas fa-user"></i> Customer
            </a>
            <a href="#" id="adminLoginBtn" class="btn admin-btn">
              <i class="fas fa-clipboard"></i> Admin
            </a>
          </div>
        </div>
      </div>
      <div class="image-side">
        <div class="image-overlay"></div>
      </div>
    </div>
  </section>

  <!-- Admin Login Modal -->
  <div id="adminLoginModal" class="modal-overlay">
    <div class="modal-content">
      <button id="closeAdminModal" class="modal-close" aria-label="Close modal">
        <i class="fas fa-times"></i>
      </button>
      <h2 class="modal-title">Admin Login</h2>
      <form method="POST" action="admin/login.php">
        <div class="form-group">
          <label for="admin-username" class="form-label">Username</label>
          <input type="text" id="admin-username" name="username" required class="form-input" placeholder="Enter your username">
        </div>
        <div class="form-group">
          <label for="admin-password" class="form-label">Password</label>
          <input type="password" id="admin-password" name="password" required class="form-input" placeholder="Enter your password">
        </div>
        <button type="submit" class="form-submit">
          <i class="fas fa-sign-in-alt"></i> Login
        </button>
      </form>
    </div>
  </div>
</div>

<script>
  const adminBtn = document.getElementById('adminLoginBtn');
  const adminModal = document.getElementById('adminLoginModal');
  const closeAdminModal = document.getElementById('closeAdminModal');

  // Open modal
  adminBtn.addEventListener('click', function(e) {
    e.preventDefault();
    adminModal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  });

  // Close modal
  closeAdminModal.addEventListener('click', function() {
    adminModal.style.display = 'none';
    document.body.style.overflow = 'auto';
  });

  // Close modal when clicking outside
  window.addEventListener('click', function(e) {
    if (e.target === adminModal) {
      adminModal.style.display = 'none';
      document.body.style.overflow = 'auto';
    }
  });

  // Close modal with Escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && adminModal.style.display === 'flex') {
      adminModal.style.display = 'none';
      document.body.style.overflow = 'auto';
    }
  });

  // Add loading animation to buttons
  document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('click', function() {
      if (!this.classList.contains('admin-btn')) {
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
          this.style.transform = '';
        }, 150);
      }
    });
  });
</script>
</body>
</html>
