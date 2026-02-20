<?php
/**
 * Database Connection Diagnostic Tool
 * Use this to troubleshoot connection issues
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection Diagnostic - QuizSys</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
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
        .test-item.warning { border-left-color: #f59e0b; background: #fef3c7; }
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
        .code {
            background: #1e293b;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            margin: 10px 0;
            overflow-x: auto;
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
            border: none;
            cursor: pointer;
        }
        .btn:hover { opacity: 0.9; }
        .solution {
            background: #dbeafe;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            border-left: 4px solid #3b82f6;
        }
        .solution-title {
            font-weight: 600;
            color: #1e40af;
            margin-bottom: 10px;
        }
        .solution-steps {
            color: #1e293b;
            line-height: 1.8;
        }
        .solution-steps li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🔍 Connection Diagnostic Tool</h1>
        <p>QuizSys - Database Connection Checker</p>
    </div>
    
    <div class="content">
        <?php
        
        // Test configurations to try
        $test_configs = [
            ['host' => 'localhost', 'port' => '3307', 'name' => 'Port 3307 (Your Config)'],
            ['host' => '127.0.0.1', 'port' => '3307', 'name' => 'IP Address with Port 3307'],
            ['host' => 'localhost', 'port' => '3306', 'name' => 'Default Port 3306'],
            ['host' => '127.0.0.1', 'port' => '3306', 'name' => 'IP Address with Port 3306'],
        ];
        
        $username = 'root';
        $password = '';
        $success_config = null;
        
        echo '<h2 style="color: #1e293b; margin-bottom: 20px;">🧪 Running Connection Tests...</h2>';
        
        // Test 1: Check if MySQL extension is loaded
        echo '<div class="test-item ' . (extension_loaded('pdo_mysql') ? 'success' : 'error') . '">';
        echo '<div class="test-title">Test 1: PHP MySQL Extension</div>';
        echo '<div class="test-result">';
        if (extension_loaded('pdo_mysql')) {
            echo '✅ PDO MySQL extension is loaded and available';
        } else {
            echo '❌ PDO MySQL extension is NOT loaded<br>';
            echo 'Solution: Enable extension=pdo_mysql in php.ini';
        }
        echo '</div></div>';
        
        // Test 2: Check PHP version
        $php_version = phpversion();
        echo '<div class="test-item success">';
        echo '<div class="test-title">Test 2: PHP Version</div>';
        echo '<div class="test-result">✅ PHP Version: ' . $php_version . '</div>';
        echo '</div>';
        
        // Test 3: Try different connection configurations
        echo '<div class="test-item">';
        echo '<div class="test-title">Test 3: Testing MySQL Connections</div>';
        echo '<div class="test-result">';
        
        foreach ($test_configs as $config) {
            echo '<strong>Testing: ' . $config['name'] . '</strong><br>';
            echo 'Host: ' . $config['host'] . ' | Port: ' . $config['port'] . '<br>';
            
            try {
                $dsn = "mysql:host={$config['host']};port={$config['port']}";
                $conn = new PDO($dsn, $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                echo '<span style="color: #10b981;">✅ SUCCESS! Connection established</span><br>';
                
                // Get MySQL version
                $version = $conn->query('SELECT VERSION()')->fetchColumn();
                echo 'MySQL Version: ' . $version . '<br>';
                
                // Check if database exists
                $db_exists = $conn->query("SHOW DATABASES LIKE 'quiz_system'")->fetch();
                if ($db_exists) {
                    echo 'Database "quiz_system" exists ✅<br>';
                } else {
                    echo 'Database "quiz_system" does NOT exist ⚠️<br>';
                }
                
                $success_config = $config;
                echo '<br>';
                break; // Stop on first success
                
            } catch (PDOException $e) {
                echo '<span style="color: #ef4444;">❌ FAILED: ' . $e->getMessage() . '</span><br><br>';
            }
        }
        
        echo '</div></div>';
        
        // Test 4: Check XAMPP status
        echo '<div class="test-item warning">';
        echo '<div class="test-title">Test 4: XAMPP Installation Check</div>';
        echo '<div class="test-result">';
        
        $xampp_paths = [
            'C:/xampp/mysql/bin/mysqld.exe',
            'C:/xampp/xampp-control.exe',
            'C:/xampp/apache/bin/httpd.exe'
        ];
        
        $xampp_found = false;
        foreach ($xampp_paths as $path) {
            if (file_exists($path)) {
                echo '✅ Found: ' . $path . '<br>';
                $xampp_found = true;
            }
        }
        
        if (!$xampp_found) {
            echo '⚠️ XAMPP not found at default location (C:/xampp/)<br>';
            echo 'Please verify XAMPP installation path';
        }
        
        echo '</div></div>';
        
        // Show results and solutions
        if ($success_config) {
            echo '<div class="test-item success">';
            echo '<div class="test-title">🎉 Connection Successful!</div>';
            echo '<div class="test-result">';
            echo '<strong>Working Configuration:</strong><br>';
            echo '<div class="code">';
            echo 'Host: ' . $success_config['host'] . '<br>';
            echo 'Port: ' . $success_config['port'] . '<br>';
            echo 'Username: ' . $username . '<br>';
            echo 'Password: ' . (empty($password) ? '(empty)' : '****');
            echo '</div>';
            
            echo '<div class="solution">';
            echo '<div class="solution-title">📝 Update Your Configuration:</div>';
            echo '<div class="solution-steps">';
            echo 'Edit <strong>config/db.php</strong> and update the connection string:<br><br>';
            echo '<div class="code">';
            echo htmlspecialchars('$conn = new PDO(') . '<br>';
            echo '    "mysql:host=' . $success_config['host'] . ';port=' . $success_config['port'] . ';dbname=quiz_system",<br>';
            echo '    "' . $username . '",<br>';
            echo '    "' . (empty($password) ? '' : $password) . '"<br>';
            echo htmlspecialchars(');');
            echo '</div>';
            echo '</div></div>';
            
            echo '<div style="margin-top: 20px; text-align: center;">';
            echo '<a href="setup_database.php" class="btn">Continue to Setup</a>';
            echo '<a href="auth/login.php" class="btn">Go to Login</a>';
            echo '</div>';
            
            echo '</div></div>';
            
        } else {
            echo '<div class="test-item error">';
            echo '<div class="test-title">❌ All Connection Attempts Failed</div>';
            echo '<div class="test-result">';
            
            echo '<div class="solution">';
            echo '<div class="solution-title">🔧 Troubleshooting Steps:</div>';
            echo '<ol class="solution-steps">';
            echo '<li><strong>Check XAMPP Control Panel:</strong><br>';
            echo '   - Open XAMPP Control Panel<br>';
            echo '   - Make sure MySQL shows GREEN status<br>';
            echo '   - If not, click START button next to MySQL</li>';
            
            echo '<li><strong>Verify MySQL Port:</strong><br>';
            echo '   - In XAMPP, click Config → my.ini<br>';
            echo '   - Find the line: <code>port=XXXX</code><br>';
            echo '   - Note the port number (usually 3306 or 3037)</li>';
            
            echo '<li><strong>Check for Port Conflicts:</strong><br>';
            echo '   - Open Command Prompt (cmd)<br>';
            echo '   - Run: <code>netstat -ano | findstr :3306</code><br>';
            echo '   - If another program is using the port, change MySQL port</li>';
            
            echo '<li><strong>Restart MySQL Service:</strong><br>';
            echo '   - In XAMPP Control Panel<br>';
            echo '   - Click STOP next to MySQL<br>';
            echo '   - Wait 5 seconds<br>';
            echo '   - Click START again</li>';
            
            echo '<li><strong>Check MySQL Error Log:</strong><br>';
            echo '   - Location: <code>C:\\xampp\\mysql\\data\\mysql_error.log</code><br>';
            echo '   - Look for error messages</li>';
            
            echo '<li><strong>Try Default Port:</strong><br>';
            echo '   - Change MySQL port back to 3306 in XAMPP<br>';
            echo '   - Update config/db.php to use port 3306</li>';
            
            echo '</ol></div>';
            
            echo '<div style="margin-top: 20px;">';
            echo '<button onclick="location.reload()" class="btn">🔄 Test Again</button>';
            echo '</div>';
            
            echo '</div></div>';
        }
        
        // Additional information
        echo '<div class="test-item">';
        echo '<div class="test-title">📋 System Information</div>';
        echo '<div class="test-result">';
        echo '<div class="code">';
        echo 'PHP Version: ' . PHP_VERSION . '<br>';
        echo 'Operating System: ' . PHP_OS . '<br>';
        echo 'Server Software: ' . $_SERVER['SERVER_SOFTWARE'] . '<br>';
        echo 'Document Root: ' . $_SERVER['DOCUMENT_ROOT'] . '<br>';
        echo 'Script Path: ' . __FILE__ . '<br>';
        echo 'PDO Drivers: ' . implode(', ', PDO::getAvailableDrivers());
        echo '</div></div></div>';
        
        ?>
        
        <div style="margin-top: 30px; padding: 20px; background: #f8fafc; border-radius: 10px; text-align: center;">
            <h3 style="color: #1e293b; margin-bottom: 15px;">📚 Quick Reference</h3>
            <p style="color: #64748b; line-height: 1.8;">
                <strong>XAMPP Control Panel:</strong> C:\xampp\xampp-control.exe<br>
                <strong>MySQL Config:</strong> C:\xampp\mysql\bin\my.ini<br>
                <strong>PHP Config:</strong> C:\xampp\php\php.ini<br>
                <strong>phpMyAdmin:</strong> <a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a> or 
                <a href="http://localhost:3037/phpmyadmin" target="_blank">http://localhost:3037/phpmyadmin</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>
