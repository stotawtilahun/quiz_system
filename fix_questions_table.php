<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('config/db.php');

$action = $_GET['action'] ?? 'check';
$success = '';
$error = '';

// Handle actions
if ($action === 'update' && isset($_POST['confirm_update'])) {
    // Update existing table structure using array
    $alter_queries = [
        // Update question_type ENUM to include all types
        [
            'query' => "ALTER TABLE questions MODIFY COLUMN question_type ENUM('multiple_choice','true_false','short_answer','fill_blank','essay') NOT NULL DEFAULT 'multiple_choice'",
            'description' => 'Update question_type ENUM'
        ]
    ];
    
    // Add option columns (a, b, c, d) using loop for cleaner code
    $option_columns = ['option_a', 'option_b', 'option_c', 'option_d'];
    foreach ($option_columns as $col) {
        $alter_queries[] = [
            'query' => "ALTER TABLE questions MODIFY COLUMN $col TEXT NULL",
            'description' => "Make $col nullable"
        ];
    }
    
    // Add new columns
    $alter_queries[] = [
        'query' => "ALTER TABLE questions ADD COLUMN IF NOT EXISTS options_json JSON AFTER option_d",
        'description' => 'Add options_json column (JSON array format)'
    ];
    
    $alter_queries[] = [
        'query' => "ALTER TABLE questions ADD COLUMN IF NOT EXISTS points INT DEFAULT 1 AFTER correct_text",
        'description' => 'Add points column'
    ];
    
    $executed = 0;
    $skipped = 0;
    $errors = [];
    
    foreach ($alter_queries as $item) {
        if ($conn->query($item['query'])) {
            $executed++;
        } else {
            // Ignore errors for columns that already exist
            if (strpos($conn->error, 'Duplicate column') !== false || 
                strpos($conn->error, 'check that column') !== false) {
                $skipped++;
            } else {
                $errors[] = $item['description'] . ": " . $conn->error;
            }
        }
    }
    
    if (empty($errors)) {
        $success = "✅ Table structure updated successfully! ($executed executed, $skipped skipped)";
    } else {
        $error = "⚠️ Some queries failed:<br>" . implode("<br>", $errors);
    }
    
} elseif ($action === 'recreate' && isset($_POST['confirm_recreate'])) {
    // Backup existing data
    $backup = [];
    $result = $conn->query("SELECT * FROM questions");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $backup[] = $row;
        }
    }
    
    // Drop and recreate table
    $conn->query("DROP TABLE IF EXISTS questions");
    
    $create_query = "CREATE TABLE questions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        quiz_id INT NOT NULL,
        question TEXT NOT NULL,
        question_type ENUM('multiple_choice','true_false','short_answer','fill_blank','essay') NOT NULL DEFAULT 'multiple_choice',
        option_a TEXT NULL,
        option_b TEXT NULL,
        option_c TEXT NULL,
        option_d TEXT NULL,
        options_json JSON NULL,
        correct_option CHAR(1) NULL,
        correct_text TEXT NULL,
        points INT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY quiz_id (quiz_id),
        FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if ($conn->query($create_query)) {
        $success = "✅ Table recreated successfully!";
        
        // Restore data
        if (!empty($backup)) {
            $restored = 0;
            foreach ($backup as $row) {
                $stmt = $conn->prepare(
                    "INSERT INTO questions (id, quiz_id, question, question_type, option_a, option_b, option_c, option_d, options_json, correct_option, correct_text, points) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                
                $question_type = $row['question_type'] ?? 'multiple_choice';
                $options_json = $row['options_json'] ?? null;
                $points = $row['points'] ?? 1;
                
                $stmt->bind_param("iisssssssssi", 
                    $row['id'], 
                    $row['quiz_id'], 
                    $row['question'], 
                    $question_type,
                    $row['option_a'], 
                    $row['option_b'], 
                    $row['option_c'], 
                    $row['option_d'],
                    $options_json,
                    $row['correct_option'],
                    $row['correct_text'],
                    $points
                );
                
                if ($stmt->execute()) {
                    $restored++;
                }
                $stmt->close();
            }
            $success .= " Restored $restored questions.";
        }
    } else {
        $error = "❌ Error recreating table: " . $conn->error;
    }
}

// Check current structure
$table_exists = false;
$columns = [];
$check_table = $conn->query("SHOW TABLES LIKE 'questions'");
if ($check_table && $check_table->num_rows > 0) {
    $table_exists = true;
    $result = $conn->query("DESCRIBE questions");
    while ($row = $result->fetch_assoc()) {
        $columns[$row['Field']] = $row;
    }
}

// Check what's missing
$required_columns = [
    'options_json' => 'JSON',
    'question_type' => 'ENUM',
    'points' => 'INT'
];

$missing_columns = [];
$needs_update = false;

foreach ($required_columns as $col => $type) {
    if (!isset($columns[$col])) {
        $missing_columns[] = $col;
        $needs_update = true;
    }
}

// Check if question_type has all values
if (isset($columns['question_type'])) {
    $type_def = $columns['question_type']['Type'];
    if (strpos($type_def, 'true_false') === false || 
        strpos($type_def, 'short_answer') === false || 
        strpos($type_def, 'fill_blank') === false) {
        $needs_update = true;
    }
}

// Count existing questions
$question_count = 0;
if ($table_exists) {
    $count_result = $conn->query("SELECT COUNT(*) as count FROM questions");
    if ($count_result) {
        $question_count = $count_result->fetch_assoc()['count'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fix Questions Table</title>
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
            max-width: 1000px;
            margin: 20px auto;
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
        .content { padding: 30px; }
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
        .error { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
        .warning { background: #fef3c7; color: #92400e; border-left: 4px solid #f59e0b; }
        .info { background: #dbeafe; color: #1e40af; border-left: 4px solid #3b82f6; }
        .status-box {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 4px solid #cbd5e1;
        }
        .status-box h3 { color: #1e293b; margin-bottom: 15px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            background: white;
        }
        th {
            background: #f1f5f9;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #1e293b;
            border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            margin: 5px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3); }
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); }
        .btn-outline {
            background: white;
            border: 2px solid #667eea;
            color: #667eea;
        }
        .btn-outline:hover { background: #667eea; color: white; }
        .option-card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 15px;
            padding: 25px;
            margin: 15px 0;
            transition: all 0.3s;
        }
        .option-card:hover {
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .option-card h3 {
            color: #1e293b;
            margin-bottom: 10px;
        }
        .option-card ul {
            margin: 15px 0 15px 20px;
            line-height: 1.8;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            margin: 2px;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1><i class="fas fa-tools"></i> Fix Questions Table</h1>
        <p>Check and update your database structure</p>
    </div>
    
    <div class="content">
        <?php if ($success): ?>
            <div class="alert success">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>
        
        <!-- Current Status -->
        <div class="status-box">
            <h3><i class="fas fa-database"></i> Current Status</h3>
            
            <?php if ($table_exists): ?>
                <p><span class="badge badge-success">✓ Table Exists</span></p>
                <p><strong>Total Questions:</strong> <?= $question_count ?></p>
                <p><strong>Total Columns:</strong> <?= count($columns) ?></p>
                
                <h4 style="margin-top: 20px; color: #475569;">Required Columns:</h4>
                <ul style="margin: 10px 0 10px 20px; line-height: 1.8;">
                    <?php foreach ($required_columns as $col => $type): ?>
                        <li>
                            <?php if (isset($columns[$col])): ?>
                                <span class="badge badge-success">✓</span> <?= $col ?> (<?= $columns[$col]['Type'] ?>)
                            <?php else: ?>
                                <span class="badge badge-danger">✗</span> <?= $col ?> - <strong>MISSING</strong>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                
                <?php if ($needs_update): ?>
                    <div class="alert warning" style="margin-top: 20px;">
                        <i class="fas fa-exclamation-triangle"></i> <strong>Action Required:</strong> Your table structure needs to be updated!
                    </div>
                <?php else: ?>
                    <div class="alert success" style="margin-top: 20px;">
                        <i class="fas fa-check-circle"></i> <strong>All Good!</strong> Your table structure is up to date.
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <div class="alert error">
                    <i class="fas fa-times-circle"></i> <strong>Table does not exist!</strong> You need to create it.
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($table_exists && $needs_update): ?>
            <!-- Options -->
            <h2 style="color: #1e293b; margin: 30px 0 20px;">Choose an Option:</h2>
            
            <!-- Option 1: Update Structure -->
            <div class="option-card">
                <h3><i class="fas fa-sync-alt" style="color: #3b82f6;"></i> Option 1: Update Existing Table (Recommended)</h3>
                <p style="color: #64748b; margin: 10px 0;">
                    This will add missing columns to your existing table without deleting any data.
                </p>
                <ul>
                    <li><strong>Pros:</strong> Keeps all existing questions, safe, fast</li>
                    <li><strong>Cons:</strong> May not fix all structural issues</li>
                    <li><strong>Data Loss:</strong> None</li>
                </ul>
                
                <form method="POST" action="?action=update" style="margin-top: 15px;">
                    <button type="submit" name="confirm_update" class="btn btn-primary" onclick="return confirm('Update table structure? This is safe and will not delete data.')">
                        <i class="fas fa-sync-alt"></i> Update Table Structure
                    </button>
                </form>
            </div>
            
            <!-- Option 2: Recreate Table -->
            <div class="option-card">
                <h3><i class="fas fa-redo" style="color: #ef4444;"></i> Option 2: Recreate Table (Advanced)</h3>
                <p style="color: #64748b; margin: 10px 0;">
                    This will drop and recreate the table with the correct structure, then restore your data.
                </p>
                <ul>
                    <li><strong>Pros:</strong> Fixes all structural issues, clean slate</li>
                    <li><strong>Cons:</strong> Slightly riskier, takes longer</li>
                    <li><strong>Data Loss:</strong> None (data is backed up and restored)</li>
                </ul>
                
                <?php if ($question_count > 0): ?>
                    <div class="alert warning" style="margin: 15px 0;">
                        <i class="fas fa-info-circle"></i> <strong>Note:</strong> You have <?= $question_count ?> questions. They will be backed up and restored automatically.
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="?action=recreate" style="margin-top: 15px;">
                    <button type="submit" name="confirm_recreate" class="btn btn-danger" onclick="return confirm('Are you sure? This will drop and recreate the table. Your data will be backed up and restored.')">
                        <i class="fas fa-redo"></i> Recreate Table
                    </button>
                </form>
            </div>
            
        <?php elseif (!$table_exists): ?>
            <!-- Create New Table -->
            <div class="option-card">
                <h3><i class="fas fa-plus-circle" style="color: #10b981;"></i> Create New Table</h3>
                <p style="color: #64748b; margin: 10px 0;">
                    The questions table doesn't exist. Click below to create it.
                </p>
                
                <form method="POST" action="?action=recreate">
                    <button type="submit" name="confirm_recreate" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Create Questions Table
                    </button>
                </form>
            </div>
        <?php endif; ?>
        
        <!-- Current Structure -->
        <?php if ($table_exists && !empty($columns)): ?>
            <div class="status-box" style="margin-top: 30px;">
                <h3><i class="fas fa-table"></i> Current Table Structure</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th>Type</th>
                            <th>Null</th>
                            <th>Key</th>
                            <th>Default</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($columns as $col): ?>
                            <tr>
                                <td><strong><?= $col['Field'] ?></strong></td>
                                <td><?= $col['Type'] ?></td>
                                <td><?= $col['Null'] ?></td>
                                <td><?= $col['Key'] ?></td>
                                <td><?= $col['Default'] ?? 'NULL' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <!-- Navigation -->
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 2px solid #e2e8f0;">
            <a href="teacher/add_questions.php" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Go to Add Questions
            </a>
            <a href="teacher/dashboard.php" class="btn btn-outline">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </div>
    </div>
</div>

</body>
</html>
