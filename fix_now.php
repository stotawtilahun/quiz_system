<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('config/db.php');

$success = [];
$errors = [];

if (isset($_POST['fix_now'])) {
    // SQL commands to fix the table
    $sql_commands = [
        "ALTER TABLE questions ADD COLUMN options_json JSON NULL AFTER option_d" => "Add options_json column",
        "ALTER TABLE questions MODIFY COLUMN question_type ENUM('multiple_choice','true_false','short_answer','fill_blank','essay') NOT NULL DEFAULT 'multiple_choice'" => "Update question_type ENUM",
        "ALTER TABLE questions MODIFY COLUMN option_a TEXT NULL" => "Make option_a nullable",
        "ALTER TABLE questions MODIFY COLUMN option_b TEXT NULL" => "Make option_b nullable",
        "ALTER TABLE questions MODIFY COLUMN option_c TEXT NULL" => "Make option_c nullable",
        "ALTER TABLE questions MODIFY COLUMN option_d TEXT NULL" => "Make option_d nullable"
    ];
    
    foreach ($sql_commands as $sql => $description) {
        if ($conn->query($sql)) {
            $success[] = "✅ $description";
        } else {
            // Check if error is about duplicate column (already exists)
            if (strpos($conn->error, 'Duplicate column') !== false) {
                $success[] = "✓ $description (already exists)";
            } else {
                $errors[] = "❌ $description: " . $conn->error;
            }
        }
    }
}

// Check current status
$check = $conn->query("SHOW COLUMNS FROM questions LIKE 'options_json'");
$has_column = ($check && $check->num_rows > 0);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fix Questions Table - One Click</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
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
            max-width: 600px;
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
        .header h1 { font-size: 2rem; margin-bottom: 10px; }
        .content { padding: 40px; }
        .status {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .error-box {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        .success-box {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        .warning-box {
            background: #fef3c7;
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }
        .btn {
            width: 100%;
            padding: 18px;
            border: none;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }
        .btn-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        .result-list {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        .result-list li {
            padding: 10px;
            margin: 5px 0;
            border-radius: 8px;
            background: #f8fafc;
        }
        a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1><i class="fas fa-tools"></i> Fix Questions Table</h1>
        <p>One-click solution to add missing columns</p>
    </div>
    
    <div class="content">
        <?php if (!empty($success) || !empty($errors)): ?>
            <?php if (!empty($success)): ?>
                <div class="status success-box">
                    <h3 style="margin-bottom: 15px;"><i class="fas fa-check-circle"></i> Success!</h3>
                    <ul class="result-list">
                        <?php foreach ($success as $msg): ?>
                            <li><?= $msg ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
                <div class="status error-box">
                    <h3 style="margin-bottom: 15px;"><i class="fas fa-exclamation-circle"></i> Errors</h3>
                    <ul class="result-list">
                        <?php foreach ($errors as $msg): ?>
                            <li><?= $msg ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if (empty($errors)): ?>
                <a href="teacher/add_questions.php" class="btn btn-success">
                    <i class="fas fa-check"></i> Go to Add Questions
                </a>
            <?php endif; ?>
            
        <?php else: ?>
            
            <?php if ($has_column): ?>
                <div class="status success-box">
                    <h3><i class="fas fa-check-circle"></i> Table Already Fixed!</h3>
                    <p style="margin-top: 10px;">The options_json column already exists. Your table is ready to use.</p>
                </div>
                <a href="teacher/add_questions.php" class="btn btn-success">
                    <i class="fas fa-arrow-right"></i> Go to Add Questions
                </a>
            <?php else: ?>
                <div class="status error-box">
                    <h3><i class="fas fa-exclamation-triangle"></i> Missing Column Detected!</h3>
                    <p style="margin-top: 10px;">
                        The <code>options_json</code> column is missing from your questions table.
                        This is required for storing question options as JSON arrays.
                    </p>
                </div>
                
                <div class="status warning-box" style="margin-top: 20px;">
                    <h4 style="margin-bottom: 10px;">What will be fixed:</h4>
                    <ul style="margin-left: 20px; line-height: 1.8;">
                        <li>Add <code>options_json</code> column (JSON type)</li>
                        <li>Update <code>question_type</code> to support all types</li>
                        <li>Make option columns nullable</li>
                    </ul>
                    <p style="margin-top: 15px; font-weight: 600;">
                        ✓ Safe operation - No data will be lost
                    </p>
                </div>
                
                <form method="POST" style="margin-top: 30px;">
                    <button type="submit" name="fix_now" class="btn btn-primary">
                        <i class="fas fa-magic"></i> Fix Table Now
                    </button>
                </form>
            <?php endif; ?>
            
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e5e7eb;">
            <a href="teacher/dashboard.php">
                <i class="fas fa-home"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

</body>
</html>
