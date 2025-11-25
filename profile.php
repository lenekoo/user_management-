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

$message = '';

if(isset($_FILES['profile_picture'])) {
    echo "<div style='background: #e3f2fd; padding: 15px; margin: 15px 0; border-radius: 5px;'>";
    echo "<h3>🔄 Processing Upload...</h3>";
    
  
    $filename = time() . '_' . $_FILES['profile_picture']['name'];
    $target = 'uploads/' . $filename;
    
    echo "Uploading to: " . $target . "<br>";
    
    if(move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target)) {
        echo "✅ File uploaded successfully!<br>";
        
       
        $user->id = $_SESSION['user_id'];
        $user->profile_picture = $filename;
        
        if($user->updateProfilePicture()) {
            $_SESSION['profile_picture'] = $filename;
            $message = "<div class='success'>✅ Profile picture updated successfully!</div>";
            echo "✅ Database updated successfully using User class!<br>";
            
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'dashboard.php?updated=1';
                }, 2000);
            </script>";
        } else {
            $message = "<div class='error'>❌ Database update failed using User class</div>";
            echo "❌ Database update failed using User class<br>";
        }
    } else {
        $message = "<div class='error'>❌ File upload failed</div>";
        echo "❌ File upload failed<br>";
    }
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile Picture</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 20px; 
            background: #f4f4f4; 
        }
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group { 
            margin-bottom: 20px; 
        }
        label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: bold; 
            color: #333;
        }
        input[type="file"] { 
            width: 100%; 
            padding: 10px; 
            border: 2px dashed #ddd; 
            border-radius: 6px; 
            background: #f9f9f9;
        }
        .btn { 
            padding: 12px 24px; 
            background: #3498db; 
            color: white; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 16px;
        }
        .btn:hover { 
            background: #2980b9; 
        }
        .error { 
            color: #d63031; 
            margin: 15px 0; 
            padding: 12px; 
            background: #ffeaea; 
            border-radius: 5px; 
            border-left: 4px solid #d63031;
        }
        .success { 
            color: #27ae60; 
            margin: 15px 0; 
            padding: 12px; 
            background: #eaffea; 
            border-radius: 5px; 
            border-left: 4px solid #27ae60;
        }
        .back-link { 
            display: inline-block; 
            margin-top: 20px; 
            color: #3498db; 
            text-decoration: none; 
            padding: 8px 16px;
            border: 1px solid #3498db;
            border-radius: 4px;
        }
        .back-link:hover {
            background: #3498db;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update Profile Picture</h1>
        
        <?php echo $message; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="profile_picture">Choose Profile Picture:</label>
                <input type="file" name="profile_picture" accept="image/*" required>
                <small>Max file size: 2MB | Allowed formats: JPG, PNG, GIF, JPEG</small>
            </div>
            <button type="submit" class="btn">Upload Picture</button>
        </form>
        
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        
       
        <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
            <h3>Current Status:</h3>
            <p><strong>Logged in as:</strong> <?php echo $_SESSION['username']; ?></p>
            <p><strong>Current Profile Picture:</strong> 
                <?php 
                if(isset($_SESSION['profile_picture']) && !empty($_SESSION['profile_picture'])) {
                    echo $_SESSION['profile_picture'];
                } else {
                    echo "None";
                }
                ?>
            </p>
        </div>
    </div>
</body>
</html>