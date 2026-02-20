<?php
// Force no caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

echo "<h1>Testing Database Connection</h1>";
echo "<p>Time: " . date('Y-m-d H:i:s') . "</p>";

// Test with port 3306
echo "<h2>Attempting connection to port 3306...</h2>";
$conn = @new mysqli('localhost', 'root', '', 'quiz_system', 3306);

if ($conn->connect_error) {
    echo "<p style='color:red;'>❌ Connection FAILED on port 3306</p>";
    echo "<p>Error: " . $conn->connect_error . "</p>";
    
    // Try without specifying port (uses default 3306)
    echo "<h2>Trying default port...</h2>";
    $conn2 = @new mysqli('localhost', 'root', '', 'quiz_system');
    
    if ($conn2->connect_error) {
        echo "<p style='color:red;'>❌ Connection FAILED on default port</p>";
        echo "<p>Error: " . $conn2->connect_error . "</p>";
    } else {
        echo "<p style='color:green;'>✅ Connection SUCCESS on default port!</p>";
        echo "<p>MySQL version: " . $conn2->server_info . "</p>";
        $conn2->close();
    }
} else {
    echo "<p style='color:green;'>✅ Connection SUCCESS on port 3306!</p>";
    echo "<p>MySQL version: " . $conn->server_info . "</p>";
    
    // Check if database exists
    $result = $conn->query("SHOW DATABASES LIKE 'quiz_system'");
    if ($result->num_rows > 0) {
        echo "<p style='color:green;'>✅ Database 'quiz_system' exists!</p>";
    } else {
        echo "<p style='color:orange;'>⚠️ Database 'quiz_system' does NOT exist!</p>";
        echo "<p>You need to create it first.</p>";
    }
    
    $conn->close();
}

echo "<hr>";
echo "<h2>Next Steps:</h2>";
echo "<ol>";
echo "<li>If connection works, clear your browser cache (Ctrl+Shift+Delete)</li>";
echo "<li>Or open in incognito/private window</li>";
echo "<li>Then go to: <a href='teacher/dashboard.php'>teacher/dashboard.php</a></li>";
echo "</ol>";
?>
