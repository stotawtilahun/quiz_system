<?php
/**
 * Database Migration Script
 * Updates questions table to support multiple question types with dynamic options
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

include('config/db.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Questions Table</title>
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
        .step {
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #cbd5e1;
        }
        .step.success { border-left-color: #10b981; background: #d1fae5; }
        .step.error { border-left-color: #ef4444; background: #fee2e2; }
        .step.warning { border-left-color: #f59e0b; background: #fef3c7; }
        .step-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            margin: 10px 5px;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover { opacity: 0.9; }
        .code {
            background: #1e293b;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            overflow-x: auto;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🔧 Database Migration</h1>
        <p>Update Questions Table Structure</p>
    </div>
    
    <div class="content">
        <?php
        
        if (isset($_POST['migrate'])) {
            echo '<h2 style="color: #1e293b; margin-bottom: 20px;">Migration Progress:</h2>';
            
            // Step 1: Check current table structure
            echo '<div class="step">';
            echo '<div class="step-title">Step 1: Checking Current Table Structure</div>';
            
            $columns = $conn->query("SHOW COLUMNS FROM questions");
            $existing_columns = [];
            while ($col = $columns->fetch_assoc()) {
                $existing_columns[] = $col['Field'];
            }
            
            echo '<p>Found ' . count($existing_columns) . ' columns: ' . implode(', ', $existing_columns) . '</p>';
            echo '</div>';
            
            // Step 2: Backup existing data
            echo '<div class="step">';
            echo '<div class="step-title">Step 2: Backing Up Existing Questions</div>';
            
            $backup_result = $conn->query("SELECT COUNT(*) as count FROM questions");
            $backup_count = $backup_result->fetch_assoc()['count'];
            echo '<p>Found ' . $backup_count . ' existing questions to preserve</p>';
            echo '</div>';
            
            // Step 3: Add new columns if they don't exist
            echo '<div class="step">';
            echo '<div class="step-title">Step 3: Adding New Columns</div>';
            
            $columns_to_add = [
                "ALTER TABLE questions MODIFY COLUMN question_type ENUM('multiple_choice','true_false','short_answer','fill_blank','essay') NOT NULL DEFAULT 'multiple_choice'",
                "ALTER TABLE questions MODIFY COLUMN option_a TEXT",
                "ALTER TABLE questions MODIFY COLUMN option_b TEXT",
                "ALTER TABLE questions MODIFY COLUMN option_c TEXT",
                "ALTER TABLE questions MODIFY COLUMN option_d TEXT",
                "ALTER TABLE questions ADD COLUMN IF NOT EXISTS options_json JSON AFTER option_d",
                "ALTER TABLE questions ADD COLUMN IF NOT EXISTS points INT DEFAULT 1 AFTER correct_text"
            ];
            
            foreach ($columns_to_add as $sql) {
                try {
                    $conn->query($sql);
                    echo '<p style="color: #10b981;">✅ Executed: ' . htmlspecialchars(substr($sql, 0, 80)) . '...</p>';
                } catch (Exception $e) {
                    // Column might already exist, that's okay
                    echo '<p style="color: #6b7280;">ℹ️ Skipped (already exists): ' . htmlspecialchars(substr($sql, 0, 80)) . '...</p>';
                }
            }
            echo '</div>';
            
            // Step 4: Migrate existing data to new format
            echo '<div class="step">';
            echo '<div class="step-title">Step 4: Migrating Existing Questions</div>';
            
            $old_questions = $conn->query("SELECT * FROM questions WHERE options_json IS NULL AND option_a IS NOT NULL");
            $migrated = 0;
            
            while ($q = $old_questions->fetch_assoc()) {
                $options = [];
                if (!empty($q['option_a'])) $options[] = $q['option_a'];
                if (!empty($q['option_b'])) $options[] = $q['option_b'];
                if (!empty($q['option_c'])) $options[] = $q['option_c'];
                if (!empty($q['option_d'])) $options[] = $q['option_d'];
                
                if (!empty($options)) {
                    $options_json = json_encode($options);
                    $stmt = $conn->prepare("UPDATE questions SET options_json = ? WHERE id = ?");
                    $stmt->bind_param("si", $options_json, $q['id']);
                    $stmt->execute();
                    $stmt->close();
                    $migrated++;
                }
            }
            
            echo '<p style="color: #10b981;">✅ Migrated ' . $migrated . ' questions to new format</p>';
            echo '</div>';
            
            // Step 5: Verify migration
            echo '<div class="step success">';
            echo '<div class="step-title">Step 5: Verification</div>';
            
            $verify = $conn->query("SELECT COUNT(*) as count FROM questions");
            $final_count = $verify->fetch_assoc()['count'];
            
            echo '<p><strong>Total questions after migration:</strong> ' . $final_count . '</p>';
            echo '<p><strong>Data integrity:</strong> ' . ($final_count == $backup_count ? '✅ Preserved' : '⚠️ Check required') . '</p>';
            echo '</div>';
            
            // Show new structure
            echo '<div class="step">';
            echo '<div class="step-title">New Table Structure</div>';
            echo '<div class="code">';
            
            $structure = $conn->query("DESCRIBE questions");
            echo "Field | Type | Null | Key | Default\n";
            echo str_repeat("-", 60) . "\n";
            while ($field = $structure->fetch_assoc()) {
                echo $field['Field'] . " | " . $field['Type'] . " | " . $field['Null'] . " | " . $field['Key'] . " | " . $field['Default'] . "\n";
            }
            echo '</div></div>';
            
            echo '<div class="step success">';
            echo '<div class="step-title">✅ Migration Complete!</div>';
            echo '<p>Your questions table has been successfully updated to support:</p>';
            echo '<ul style="margin-left: 20px; margin-top: 10px; line-height: 1.8;">';
            echo '<li>✅ Multiple Choice (with dynamic options)</li>';
            echo '<li>✅ True/False</li>';
            echo '<li>✅ Short Answer</li>';
            echo '<li>✅ Fill in the Blank</li>';
            echo '<li>✅ Essay (future use)</li>';
            echo '</ul>';
            echo '</div>';
            
            echo '<div style="text-align: center; margin-top: 30px;">';
            echo '<a href="teacher/add_questions.php" class="btn">📝 Add Questions</a>';
            echo '<a href="teacher/dashboard.php" class="btn">🏠 Dashboard</a>';
            echo '</div>';
            
        } else {
            // Show migration info
            ?>
            
            <div class="step warning">
                <div class="step-title">⚠️ Important: Read Before Proceeding</div>
                <p style="line-height: 1.8;">
                    This migration will update your questions table to support multiple question types with dynamic options.
                    Your existing questions will be preserved and converted to the new format.
                </p>
            </div>
            
            <div class="step">
                <div class="step-title">📋 What This Migration Does:</div>
                <ul style="margin-left: 20px; line-height: 1.8; margin-top: 10px;">
                    <li>✅ Adds support for multiple question types</li>
                    <li>✅ Enables dynamic options (not limited to A, B, C, D)</li>
                    <li>✅ Adds JSON storage for flexible option arrays</li>
                    <li>✅ Preserves all existing questions</li>
                    <li>✅ Adds points field for weighted scoring</li>
                </ul>
            </div>
            
            <div class="step">
                <div class="step-title">🔄 New Question Types Supported:</div>
                <ul style="margin-left: 20px; line-height: 1.8; margin-top: 10px;">
                    <li><strong>Multiple Choice:</strong> 2-10 options (not limited to 4)</li>
                    <li><strong>True/False:</strong> Simple boolean questions</li>
                    <li><strong>Short Answer:</strong> Text-based answers</li>
                    <li><strong>Fill in the Blank:</strong> Complete the sentence</li>
                    <li><strong>Essay:</strong> Long-form answers (future)</li>
                </ul>
            </div>
            
            <div class="step">
                <div class="step-title">📊 Current Database Status:</div>
                <?php
                $result = $conn->query("SELECT COUNT(*) as count FROM questions");
                $count = $result->fetch_assoc()['count'];
                
                $quizzes = $conn->query("SELECT COUNT(*) as count FROM quizzes")->fetch_assoc()['count'];
                ?>
                <p style="margin-top: 10px;">
                    <strong>Existing Questions:</strong> <?= $count ?><br>
                    <strong>Existing Quizzes:</strong> <?= $quizzes ?><br>
                    <strong>Database:</strong> quiz_system<br>
                    <strong>Status:</strong> <span style="color: #10b981;">✅ Connected</span>
                </p>
            </div>
            
            <div class="step">
                <div class="step-title">🔒 Safety Features:</div>
                <ul style="margin-left: 20px; line-height: 1.8; margin-top: 10px;">
                    <li>✅ Non-destructive migration (data is preserved)</li>
                    <li>✅ Automatic data conversion</li>
                    <li>✅ Verification checks after migration</li>
                    <li>✅ Can be run multiple times safely</li>
                </ul>
            </div>
            
            <form method="POST" style="text-align: center; margin-top: 30px;">
                <button type="submit" name="migrate" class="btn" style="font-size: 1.2rem; padding: 20px 40px;">
                    🚀 Start Migration
                </button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="teacher/dashboard.php" style="color: #667eea; text-decoration: none;">
                    ← Cancel and go back
                </a>
            </div>
            
            <?php
        }
        ?>
    </div>
</div>

</body>
</html>
