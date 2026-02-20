<?php
session_start();
include("config/db.php");

// Get current user info
$current_user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

// Handle account switch
if (isset($_POST['switch_to'])) {
    $email = $_POST['switch_to'];
    
    $stmt = $conn->prepare("SELECT id, name, email, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    if ($user) {
        $_SESSION['user'] = [
            'id'    => $user['id'],
            'name'  => $user['name'],
            'role'  => $user['role'],
            'email' => $user['email']
        ];
        
        // Redirect to appropriate dashboard
        if ($user['role'] === 'student') {
            header("Location: student/dashboard.php");
        } else {
            header("Location: teacher/dashboard.php");
        }
        exit;
    }
}

// Get all available accounts
$result = $conn->query("SELECT id, name, email, role FROM users ORDER BY role, name");
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Switch Account - QuizSys</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .content {
            padding: 30px;
        }
        .current-user {
            background: #dbeafe;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 4px solid #3b82f6;
        }
        .current-user h3 {
            color: #1e40af;
            margin-bottom: 10px;
        }
        .user-card {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #cbd5e1;
            transition: all 0.3s ease;
        }
        .user-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .user-card.admin { border-left-color: #ef4444; }
        .user-card.teacher { border-left-color: #3b82f6; }
        .user-card.student { border-left-color: #10b981; }
        .user-info {
            flex: 1;
        }
        .user-name {
            font-weight: 600;
            color: #1e293b;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }
        .user-email {
            color: #64748b;
            font-size: 0.9rem;
        }
        .user-role {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 5px;
        }
        .role-admin { background: #fee2e2; color: #991b1b; }
        .role-teacher { background: #dbeafe; color: #1e40af; }
        .role-student { background: #d1fae5; color: #065f46; }
        .btn {
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-logout {
            background: #ef4444;
            margin-left: 10px;
        }
        .btn-logout:hover {
            background: #dc2626;
        }
        .section-title {
            color: #1e293b;
            font-size: 1.3rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }
        .quick-links {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .quick-link {
            padding: 10px 20px;
            background: #f1f5f9;
            color: #475569;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .quick-link:hover {
            background: #e2e8f0;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1><i class="fas fa-users"></i> Account Switcher</h1>
        <p>Quickly switch between different user accounts</p>
    </div>
    
    <div class="content">
        <?php if ($current_user): ?>
            <div class="current-user">
                <h3><i class="fas fa-user-check"></i> Currently Logged In As:</h3>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-size: 1.2rem; font-weight: 600; color: #1e293b;">
                            <?= htmlspecialchars($current_user['name']) ?>
                        </div>
                        <div style="color: #64748b;">
                            <?= htmlspecialchars($current_user['email']) ?>
                        </div>
                        <span class="user-role role-<?= $current_user['role'] ?>">
                            <?= ucfirst($current_user['role']) ?>
                        </span>
                    </div>
                    <a href="auth/logout.php" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        <?php endif; ?>
        
        <h2 class="section-title">
            <i class="fas fa-exchange-alt"></i> Switch to Another Account
        </h2>
        
        <?php
        $roles = ['admin' => [], 'teacher' => [], 'student' => []];
        foreach ($users as $user) {
            $roles[$user['role']][] = $user;
        }
        
        foreach ($roles as $role => $role_users):
            if (empty($role_users)) continue;
        ?>
            <h3 style="color: #64748b; margin: 20px 0 15px; text-transform: uppercase; font-size: 0.9rem;">
                <?= ucfirst($role) ?>s (<?= count($role_users) ?>)
            </h3>
            
            <?php foreach ($role_users as $user): ?>
                <div class="user-card <?= $user['role'] ?>">
                    <div class="user-info">
                        <div class="user-name">
                            <i class="fas fa-user-circle"></i> <?= htmlspecialchars($user['name']) ?>
                        </div>
                        <div class="user-email">
                            <?= htmlspecialchars($user['email']) ?>
                        </div>
                        <span class="user-role role-<?= $user['role'] ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </div>
                    <form method="POST" style="margin: 0;">
                        <input type="hidden" name="switch_to" value="<?= htmlspecialchars($user['email']) ?>">
                        <button type="submit" class="btn">
                            <i class="fas fa-sign-in-alt"></i> Switch
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
        
        <div class="quick-links">
            <a href="auth/register.php" class="quick-link">
                <i class="fas fa-user-plus"></i> Create New Account
            </a>
            <a href="auth/login.php" class="quick-link">
                <i class="fas fa-sign-in-alt"></i> Normal Login
            </a>
            <a href="test_all_auth.php" class="quick-link">
                <i class="fas fa-vial"></i> Test System
            </a>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: #fef3c7; border-radius: 10px; border-left: 4px solid #f59e0b;">
            <h4 style="color: #92400e; margin-bottom: 10px;">
                <i class="fas fa-info-circle"></i> Default Password
            </h4>
            <p style="color: #78350f;">
                All default accounts use password: <strong>admin123</strong>
            </p>
        </div>
    </div>
</div>

</body>
</html>
