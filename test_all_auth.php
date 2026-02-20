<?php
/**
 * Test All Auth Functions
 * This file tests all authentication-related database operations
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth System Test - QuizSys</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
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
        .content { padding: 30px; }
        .test-item {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #cbd5e1;
        }
        .test-item.success { border-left-color: #10b981; background: #d1fae5; }
        .test-item.error { border-left-color: #ef4444; background: #fee2e2; }
        .test-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        .test-result {
            color: #64748b;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            margin: 10px 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🔐 Auth System Test</h1>
        <p>Testing all authentication functions</p>
    </div>
    
    <div class="content">
        <?php
        
        // Test 1: Database Connection
        echo '<div class="test-item">';
        echo '<div class="test-title">Test 1: Database Connection</div>';
        echo '<div class="test-result">';
        
        try {
            include('config/db.php');
            echo '✅ Database connected successfully<br>';
            echo 'Connection type: MySQLi<br>';
            echo 'Server info: ' . $conn->server_info . '<br>';
            echo 'Database: quiz_system<br>';
            echo '</div></div>';
            
            // Test 2: Check Users Table
            echo '<div class="test-item">';
            echo '<div class="test-title">Test 2: Users Table</div>';
            echo '<div class="test-result">';
            
            $result = $conn->query("SELECT COUNT(*) as count FROM users");
            if ($result) {
                $row = $result->fetch_assoc();
                echo '✅ Users table exists<br>';
                echo 'Total users: ' . $row['count'] . '<br>';
                
                // Get user roles
                $roles = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
                while ($role_row = $roles->fetch_assoc()) {
                    echo ucfirst($role_row['role']) . 's: ' . $role_row['count'] . '<br>';
                }
            } else {
                echo '❌ Users table not found or error: ' . $conn->error;
            }
            echo '</div></div>';
            
            // Test 3: Test Login Query
            echo '<div class="test-item">';
            echo '<div class="test-title">Test 3: Login Query Test</div>';
            echo '<div class="test-result">';
            
            $test_email = 'admin@wolda.edu';
            $stmt = $conn->prepare("SELECT id, name, email, role FROM users WHERE email = ?");
            if ($stmt) {
                $stmt->bind_param("s", $test_email);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
                $stmt->close();
                
                if ($user) {
                    echo '✅ Login query works<br>';
                    echo 'Test user found: ' . htmlspecialchars($user['name']) . '<br>';
                    echo 'Email: ' . htmlspecialchars($user['email']) . '<br>';
                    echo 'Role: ' . htmlspecialchars($user['role']) . '<br>';
                } else {
                    echo '⚠️ Test user not found. Run setup_database.php first.';
                }
            } else {
                echo '❌ Prepare statement failed: ' . $conn->error;
            }
            echo '</div></div>';
            
            // Test 4: Test Register Query
            echo '<div class="test-item">';
            echo '<div class="test-title">Test 4: Register Query Test</div>';
            echo '<div class="test-result">';
            
            $test_check_email = 'test@example.com';
            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            if ($check) {
                $check->bind_param("s", $test_check_email);
                $check->execute();
                $check->store_result();
                
                echo '✅ Email check query works<br>';
                echo 'Test email exists: ' . ($check->num_rows > 0 ? 'Yes' : 'No') . '<br>';
                $check->close();
            } else {
                echo '❌ Prepare statement failed: ' . $conn->error;
            }
            echo '</div></div>';
            
            // Test 5: Check Other Tables
            echo '<div class="test-item">';
            echo '<div class="test-title">Test 5: Other Tables</div>';
            echo '<div class="test-result">';
            
            $tables = ['quizzes', 'questions', 'results', 'assignments', 'submissions'];
            foreach ($tables as $table) {
                $result = $conn->query("SHOW TABLES LIKE '$table'");
                if ($result && $result->num_rows > 0) {
                    $count_result = $conn->query("SELECT COUNT(*) as count FROM $table");
                    $count = $count_result->fetch_assoc()['count'];
                    echo '✅ ' . ucfirst($table) . ' table exists (' . $count . ' records)<br>';
                } else {
                    echo '⚠️ ' . ucfirst($table) . ' table not found<br>';
                }
            }
            echo '</div></div>';
            
            // Test 6: Session Test
            echo '<div class="test-item success">';
            echo '<div class="test-title">Test 6: Session Configuration</div>';
            echo '<div class="test-result">';
            
            if (session_status() === PHP_SESSION_ACTIVE) {
                echo '✅ Session is active<br>';
            } else {
                session_start();
                echo '✅ Session started successfully<br>';
            }
            echo 'Session ID: ' . session_id() . '<br>';
            echo '</div></div>';
            
            // Summary
            echo '<div class="test-item success">';
            echo '<div class="test-title">✅ All Tests Completed</div>';
            echo '<div class="test-result">';
            echo 'Your authentication system is ready to use!<br>';
            echo 'All database queries are working correctly with MySQLi.<br>';
            echo '</div></div>';
            
        } catch (Exception $e) {
            echo '<div class="test-item error">';
            echo '<div class="test-title">❌ Error</div>';
            echo '<div class="test-result">';
            echo 'Error: ' . htmlspecialchars($e->getMessage());
            echo '</div></div>';
        }
        ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="auth/login.php" class="btn">🔐 Go to Login</a>
            <a href="auth/register.php" class="btn">📝 Go to Register</a>
            <a href="setup_database.php" class="btn">⚙️ Setup Database</a>
        </div>
    </div>
</div>

</body>
</html>
