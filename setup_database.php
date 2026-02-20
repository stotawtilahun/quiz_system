<?php
/**
 * Database Setup Script for XAMPP Server
 * QuizSys - Wolda University Examination System
 * 
 * Instructions:
 * 1. Make sure XAMPP is running (Apache and MySQL)
 * 2. Access this file via browser: http://localhost:3037/setup_database.php
 * 3. Follow the on-screen instructions
 */

// Configuration for XAMPP
$host = 'localhost';
$port = '3307';  // Your XAMPP MySQL port
$username = 'root';
$password = '';  // Default XAMPP password is empty
$database = 'quiz_system';

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - QuizSys</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            max-width: 800px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .content {
            padding: 40px;
        }
        
        .step {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .step h3 {
            color: #1e293b;
            margin-bottom: 10px;
        }
        
        .step p {
            color: #64748b;
            line-height: 1.6;
        }
        
        .btn {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 10px 5px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #64748b;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        
        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }
        
        .alert-info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }
        
        .progress {
            background: #e2e8f0;
            height: 30px;
            border-radius: 15px;
            overflow: hidden;
            margin: 20px 0;
        }
        
        .progress-bar {
            background: linear-gradient(90deg, #667eea, #764ba2);
            height: 100%;
            transition: width 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .code-block {
            background: #1e293b;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            overflow-x: auto;
            margin: 15px 0;
        }
        
        .credentials {
            background: #f1f5f9;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .credentials h4 {
            color: #1e293b;
            margin-bottom: 15px;
        }
        
        .credential-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            background: white;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .credential-label {
            font-weight: 600;
            color: #64748b;
        }
        
        .credential-value {
            color: #1e293b;
            font-family: monospace;
        }
        
        .footer {
            background: #f8fafc;
            padding: 20px 40px;
            text-align: center;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🎓 QuizSys Setup</h1>
        <p>Wolda University Examination System</p>
    </div>
    
    <div class="content">
        <?php
        if (isset($_POST['setup'])) {
            echo '<div class="progress"><div class="progress-bar" style="width: 10%">Starting...</div></div>';
            
            try {
                // Step 1: Connect to MySQL server
                echo '<div class="alert alert-info">📡 Connecting to MySQL server...</div>';
                $conn = new PDO("mysql:host=$host;port=$port", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                echo '<div class="alert alert-success">✅ Connected to MySQL server successfully!</div>';
                
                echo '<script>document.querySelector(".progress-bar").style.width = "20%"; document.querySelector(".progress-bar").textContent = "20%";</script>';
                flush();
                
                // Step 2: Create database
                echo '<div class="alert alert-info">🗄️ Creating database...</div>';
                $conn->exec("CREATE DATABASE IF NOT EXISTS `$database` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci");
                $conn->exec("USE `$database`");
                echo '<div class="alert alert-success">✅ Database created successfully!</div>';
                
                echo '<script>document.querySelector(".progress-bar").style.width = "30%"; document.querySelector(".progress-bar").textContent = "30%";</script>';
                flush();

                // Step 3: Read and execute SQL file
                echo '<div class="alert alert-info">📋 Reading SQL setup file...</div>';
                $sql_file = 'database_setup.sql';
                
                if (!file_exists($sql_file)) {
                    throw new Exception("SQL file not found: $sql_file");
                }
                
                $sql = file_get_contents($sql_file);
                
                // Remove comments and split by semicolon
                $sql = preg_replace('/--.*$/m', '', $sql);
                $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
                
                echo '<div class="alert alert-success">✅ SQL file loaded!</div>';
                echo '<script>document.querySelector(".progress-bar").style.width = "50%"; document.querySelector(".progress-bar").textContent = "50%";</script>';
                flush();
                
                // Step 4: Execute SQL statements
                echo '<div class="alert alert-info">⚙️ Creating tables and inserting data...</div>';
                
                // Split SQL into individual statements
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                $total = count($statements);
                $executed = 0;
                
                foreach ($statements as $statement) {
                    if (!empty($statement) && strlen($statement) > 10) {
                        try {
                            $conn->exec($statement);
                            $executed++;
                        } catch (PDOException $e) {
                            // Skip errors for already existing objects
                            if (strpos($e->getMessage(), 'already exists') === false) {
                                echo '<div class="alert alert-warning">⚠️ Warning: ' . htmlspecialchars($e->getMessage()) . '</div>';
                            }
                        }
                    }
                }
                
                echo '<div class="alert alert-success">✅ Executed ' . $executed . ' SQL statements!</div>';
                echo '<script>document.querySelector(".progress-bar").style.width = "90%"; document.querySelector(".progress-bar").textContent = "90%";</script>';
                flush();
                
                // Step 5: Verify installation
                echo '<div class="alert alert-info">🔍 Verifying installation...</div>';
                $tables = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
                echo '<div class="alert alert-success">✅ Found ' . count($tables) . ' tables: ' . implode(', ', $tables) . '</div>';
                
                echo '<script>document.querySelector(".progress-bar").style.width = "100%"; document.querySelector(".progress-bar").textContent = "Complete!";</script>';
                flush();
                
                // Success message
                echo '
                <div class="alert alert-success" style="font-size: 1.2rem; padding: 25px;">
                    <strong>🎉 Setup Complete!</strong><br>
                    Your database has been successfully configured.
                </div>
                
                <div class="credentials">
                    <h4>📝 Default Login Credentials</h4>
                    <div class="credential-item">
                        <span class="credential-label">Admin Email:</span>
                        <span class="credential-value">admin@wolda.edu</span>
                    </div>
                    <div class="credential-item">
                        <span class="credential-label">Teacher Email:</span>
                        <span class="credential-value">teacher@wolda.edu</span>
                    </div>
                    <div class="credential-item">
                        <span class="credential-label">Student Email:</span>
                        <span class="credential-value">student@wolda.edu</span>
                    </div>
                    <div class="credential-item">
                        <span class="credential-label">Password (All):</span>
                        <span class="credential-value">admin123</span>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 30px;">
                    <a href="index1.php" class="btn">🚀 Go to Application</a>
                    <a href="auth/login.php" class="btn btn-secondary">🔐 Login Page</a>
                </div>
                
                <div class="alert alert-warning" style="margin-top: 20px;">
                    <strong>⚠️ Important:</strong> For security, please delete or rename this setup file (setup_database.php) after installation.
                </div>
                ';
                
            } catch (PDOException $e) {
                echo '<div class="alert alert-error">
                    <strong>❌ Database Error:</strong><br>' . 
                    htmlspecialchars($e->getMessage()) . '
                </div>';
                
                echo '<div class="alert alert-info">
                    <strong>💡 Troubleshooting Tips:</strong><br>
                    1. Make sure XAMPP MySQL is running on port 3037<br>
                    2. Check if the port is correct in config/db.php<br>
                    3. Verify MySQL username and password<br>
                    4. Try accessing phpMyAdmin: <a href="http://localhost:3037/phpmyadmin" target="_blank">http://localhost:3037/phpmyadmin</a>
                </div>';
                
                echo '<div style="text-align: center; margin-top: 20px;">
                    <button onclick="location.reload()" class="btn">🔄 Try Again</button>
                </div>';
            } catch (Exception $e) {
                echo '<div class="alert alert-error">
                    <strong>❌ Error:</strong><br>' . 
                    htmlspecialchars($e->getMessage()) . '
                </div>';
            }
            
        } else {
            // Show setup form
            ?>
            
            <div class="alert alert-info">
                <strong>ℹ️ Before You Begin:</strong><br>
                Make sure XAMPP is running with Apache and MySQL services started.
            </div>
            
            <div class="step">
                <h3>📋 Step 1: Check XAMPP Status</h3>
                <p>Open XAMPP Control Panel and ensure:</p>
                <ul style="margin-left: 20px; margin-top: 10px; color: #64748b;">
                    <li>✅ Apache is running (green)</li>
                    <li>✅ MySQL is running (green)</li>
                    <li>✅ MySQL port is set to 3037</li>
                </ul>
            </div>
            
            <div class="step">
                <h3>🔧 Step 2: Current Configuration</h3>
                <div class="code-block">
Host: <?php echo $host; ?><br>
Port: <?php echo $port; ?><br>
Username: <?php echo $username; ?><br>
Password: <?php echo empty($password) ? '(empty)' : '****'; ?><br>
Database: <?php echo $database; ?>
                </div>
                <p style="margin-top: 10px;">If these settings are incorrect, edit them in <code>config/db.php</code></p>
            </div>
            
            <div class="step">
                <h3>🗄️ Step 3: What Will Be Created</h3>
                <p>This setup will create:</p>
                <ul style="margin-left: 20px; margin-top: 10px; color: #64748b;">
                    <li>✅ Database: <strong>quiz_system</strong></li>
                    <li>✅ 15+ tables (users, quizzes, questions, results, etc.)</li>
                    <li>✅ Sample data for testing</li>
                    <li>✅ Default user accounts</li>
                    <li>✅ Views and stored procedures</li>
                </ul>
            </div>
            
            <div class="alert alert-warning">
                <strong>⚠️ Warning:</strong> If the database already exists, some data may be overwritten. Make sure to backup any existing data.
            </div>
            
            <form method="POST" style="text-align: center; margin-top: 30px;">
                <button type="submit" name="setup" class="btn">
                    🚀 Start Database Setup
                </button>
            </form>
            
            <div style="margin-top: 30px; padding: 20px; background: #f8fafc; border-radius: 10px;">
                <h4 style="color: #1e293b; margin-bottom: 10px;">📚 Need Help?</h4>
                <p style="color: #64748b; line-height: 1.6;">
                    If you encounter any issues:<br>
                    1. Check XAMPP error logs<br>
                    2. Verify MySQL is running on the correct port<br>
                    3. Try accessing phpMyAdmin: <a href="http://localhost:3037/phpmyadmin" target="_blank" style="color: #667eea;">http://localhost:3037/phpmyadmin</a><br>
                    4. Make sure the database_setup.sql file exists in the same directory
                </p>
            </div>
            
            <?php
        }
        ?>
    </div>
    
    <div class="footer">
        <p>QuizSys - Wolda University Examination System</p>
        <p style="margin-top: 5px; font-size: 0.9rem;">Powered by PHP & MySQL on XAMPP</p>
    </div>
</div>

</body>
</html>
