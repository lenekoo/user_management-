<?php
include_once 'includes/header.php';
?>

<div class="home-container">
    <div class="welcome-section">
        <h1>User Management System</h1>
        <p class="subtitle">Manage your account with ease and security</p>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="user-info">
                <div class="welcome-message">
                    <h2>Welcome back, <?php echo $_SESSION['username']; ?>!</h2>
                    <p>You're successfully logged in to your account.</p>
                </div>
                <div class="quick-actions">
                    <a href="dashboard.php" class="action-btn primary">
                        View Dashboard
                    </a>
                    <a href="profile.php" class="action-btn secondary">
                        Edit Profile
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="guest-content">
                <div class="features">
                    <div class="feature-item">
                        <div class="feature-icon">🔒</div>
                        <h3>Secure Accounts</h3>
                        <p>Your data is protected with industry-standard security</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">📷</div>
                        <h3>Profile Management</h3>
                        <p>Upload and manage your profile picture easily</p>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">⚡</div>
                        <h3>Fast & Simple</h3>
                        <p>Clean interface that's easy to navigate</p>
                    </div>
                </div>
                
                <div class="auth-options">
                    <a href="register.php" class="auth-btn register">
                        Create Account
                    </a>
                    <a href="login.php" class="auth-btn login">
                        Sign In
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .home-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
    }

    .welcome-section {
        text-align: center;
        padding: 40px 20px;
    }

    .welcome-section h1 {
        color: #2c3e50;
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .subtitle {
        color: #7f8c8d;
        font-size: 1.2rem;
        margin-bottom: 40px;
    }

   
    .user-info {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 10px;
        border-left: 4px solid #3498db;
        margin: 20px 0;
    }

    .welcome-message h2 {
        color: #2c3e50;
        margin-bottom: 10px;
    }

    .welcome-message p {
        color: #7f8c8d;
        margin-bottom: 20px;
    }

    .quick-actions {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin: 40px 0;
    }

    .feature-item {
        padding: 25px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
    }

    .feature-item:hover {
        transform: translateY(-2px);
    }

    .feature-icon {
        font-size: 2rem;
        margin-bottom: 15px;
    }

    .feature-item h3 {
        color: #2c3e50;
        margin-bottom: 10px;
        font-size: 1.3rem;
    }

    .feature-item p {
        color: #7f8c8d;
        line-height: 1.5;
    }

  
    .action-btn, .auth-btn {
        display: inline-block;
        padding: 12px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .action-btn.primary {
        background: #3498db;
        color: white;
    }

    .action-btn.primary:hover {
        background: #2980b9;
    }

    .action-btn.secondary {
        background: #95a5a6;
        color: white;
    }

    .action-btn.secondary:hover {
        background: #7f8c8d;
    }

    .auth-options {
        display: flex;
        gap: 20px;
        justify-content: center;
        margin-top: 30px;
    }

    .auth-btn {
        padding: 15px 30px;
        font-size: 1.1rem;
        min-width: 150px;
    }

    .auth-btn.register {
        background: #27ae60;
        color: white;
    }

    .auth-btn.register:hover {
        background: #219a52;
    }

    .auth-btn.login {
        background: #34495e;
        color: white;
    }

    .auth-btn.login:hover {
        background: #2c3e50;
    }

    
    @media (max-width: 768px) {
        .welcome-section h1 {
            font-size: 2rem;
        }
        
        .features {
            grid-template-columns: 1fr;
        }
        
        .auth-options {
            flex-direction: column;
            align-items: center;
        }
        
        .auth-btn {
            width: 200px;
        }
        
        .quick-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .action-btn {
            width: 200px;
        }
    }
</style>

<?php include_once 'includes/footer.php'; ?>