<?php
session_start();
require_once 'config/database.php';
require_once 'classes/User.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$current_user = $user->getUserById($_SESSION['user_id']);

if($current_user) {
    $_SESSION['profile_picture'] = $current_user['profile_picture'];
    $_SESSION['username'] = $current_user['username'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Management System</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 20px; 
            background: #f4f4f4; 
        }
        .container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .profile-section { 
            text-align: center; 
            margin: 30px 0; 
        }
        .profile-pic { 
            width: 150px; 
            height: 150px; 
            border-radius: 50%; 
            object-fit: cover;
            border: 5px solid #3498db;
            margin-bottom: 20px;
        }
        .user-info { 
            background: #f8f9fa; 
            padding: 20px; 
            border-radius: 8px; 
            margin: 20px 0; 
        }
        .info-item { 
            margin: 10px 0; 
            font-size: 1.1rem;
        }
        .actions { 
            display: flex; 
            gap: 15px; 
            justify-content: center; 
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .btn { 
            padding: 12px 24px; 
            border: none; 
            border-radius: 6px; 
            text-decoration: none; 
            color: white; 
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .btn-primary { background: #3498db; }
        .btn-primary:hover { background: #2980b9; }
        .btn-success { background: #27ae60; }
        .btn-success:hover { background: #219a52; }
        .btn-secondary { background: #95a5a6; }
        .btn-secondary:hover { background: #7f8c8d; }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin: 15px 0;
            border-left: 4px solid #28a745;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Dashboard</h1>
            <p>Welcome to your personal dashboard</p>
        </div>

        <?php if(isset($_GET['updated']) && $_GET['updated'] == '1'): ?>
            <div class="success-message">
                ✅ Profile picture updated successfully!
            </div>
        <?php endif; ?>

        <div class="profile-section">
            <?php 
            $profile_picture = $_SESSION['profile_picture'] ?? '';
            if(!empty($profile_picture) && file_exists('uploads/' . $profile_picture)): 
            ?>
                <img src="uploads/<?php echo $profile_picture; ?>" 
                     alt="Profile Picture" class="profile-pic">
            <?php else: ?>
                <div style="width: 150px; height: 150px; border-radius: 50%; background: #ddd; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    👤
                </div>
            <?php endif; ?>
            
            <h2>Hello, <?php echo $_SESSION['username']; ?>!</h2>
        </div>

        <div class="user-info">
            <h3>Your Profile Information</h3>
            <div class="info-item">
                <strong>Username:</strong> <?php echo $_SESSION['username']; ?>
            </div>
            <div class="info-item">
                <strong>User ID:</strong> <?php echo $_SESSION['user_id']; ?>
            </div>
            <div class="info-item">
                <strong>Profile Picture:</strong> 
                <?php 
                    if(!empty($profile_picture)) {
                        echo "Uploaded";
                    } else {
                        echo "Not uploaded yet";
                    }
                ?>
            </div>
        </div>

        <div class="actions">
            <a href="profile.php" class="btn btn-primary"> Update Profile Picture</a>
            <a href="index.php" class="btn btn-success"> Go to Home</a>
            <a href="logout.php" class="btn btn-secondary"> Logout</a>
        </div>
    </div>
</body>
</html>