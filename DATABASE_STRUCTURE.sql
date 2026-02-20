-- ============================================
-- QUESTIONS TABLE - COMPLETE STRUCTURE
-- ============================================
-- This is the CURRENT structure after migration
-- Supports: Multiple Choice, True/False, Short Answer, Fill in Blank
-- Options stored as JSON ARRAY (not limited to 4)
-- ============================================

CREATE TABLE IF NOT EXISTS questions (
    -- Primary Key
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Foreign Key to Quiz
    quiz_id INT NOT NULL,
    
    -- Question Text
    question TEXT NOT NULL,
    
    -- ✅ TYPE COLUMN (NEW)
    -- Defines the question type
    question_type ENUM(
        'multiple_choice',  -- Multiple options (2-10+)
        'true_false',       -- True or False
        'short_answer',     -- Text answer
        'fill_blank',       -- Fill in the blank
        'essay'             -- Long text (future)
    ) NOT NULL DEFAULT 'multiple_choice',
    
    -- ============================================
    -- OLD FORMAT (Backward Compatible)
    -- ============================================
    option_a TEXT DEFAULT NULL,
    option_b TEXT DEFAULT NULL,
    option_c TEXT DEFAULT NULL,
    option_d TEXT DEFAULT NULL,
    
    -- ============================================
    -- ✅ NEW FORMAT - OPTIONS AS JSON ARRAY
    -- ============================================
    -- Stores unlimited options in array format
    -- Example: ["Option 1", "Option 2", "Option 3", "Option 4", "Option 5"]
    options_json JSON DEFAULT NULL,
    
    -- ============================================
    -- CORRECT ANSWERS
    -- ============================================
    -- For multiple choice and true/false (A, B, C, D, E, F...)
    correct_option CHAR(1) DEFAULT NULL,
    
    -- For short answer and fill in blank (text)
    correct_text TEXT DEFAULT NULL,
    
    -- ============================================
    -- SCORING
    -- ============================================
    -- Points for this question (for weighted scoring)
    points INT DEFAULT 1,
    
    -- Timestamp
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Indexes
    KEY quiz_id (quiz_id),
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================
-- EXAMPLE DATA - MULTIPLE CHOICE (5 OPTIONS)
-- ============================================
INSERT INTO questions (
    quiz_id, 
    question, 
    question_type, 
    options_json, 
    correct_option, 
    points
) VALUES (
    1,
    'What is the capital of France?',
    'multiple_choice',
    '["Paris", "London", "Berlin", "Madrid", "Rome"]',
    'A',
    1
);

-- ============================================
-- EXAMPLE DATA - TRUE/FALSE
-- ============================================
INSERT INTO questions (
    quiz_id, 
    question, 
    question_type, 
    option_a,
    option_b,
    correct_option, 
    points
) VALUES (
    1,
    'The Earth is flat.',
    'true_false',
    'True',
    'False',
    'B',
    1
);

-- ============================================
-- EXAMPLE DATA - SHORT ANSWER
-- ============================================
INSERT INTO questions (
    quiz_id, 
    question, 
    question_type, 
    correct_text, 
    points
) VALUES (
    1,
    'What is the largest planet in our solar system?',
    'short_answer',
    'Jupiter',
    1
);

-- ============================================
-- EXAMPLE DATA - FILL IN BLANK
-- ============================================
INSERT INTO questions (
    quiz_id, 
    question, 
    question_type, 
    correct_text, 
    points
) VALUES (
    1,
    'The _____ is the powerhouse of the cell.',
    'fill_blank',
    'mitochondria',
    1
);

-- ============================================
-- EXAMPLE DATA - MULTIPLE CHOICE (10 OPTIONS)
-- ============================================
INSERT INTO questions (
    quiz_id, 
    question, 
    question_type, 
    options_json, 
    correct_option, 
    points
) VALUES (
    1,
    'Which of these is a programming language?',
    'multiple_choice',
    '["JavaScript", "HTML", "CSS", "Python", "Java", "C++", "Ruby", "PHP", "Swift", "Kotlin"]',
    'A',
    1
);


-- ============================================
-- QUERY EXAMPLES
-- ============================================

-- Get all multiple choice questions with their options
SELECT 
    id,
    question,
    question_type,
    options_json,
    correct_option
FROM questions 
WHERE question_type = 'multiple_choice';

-- Get all text-based questions
SELECT 
    id,
    question,
    question_type,
    correct_text
FROM questions 
WHERE question_type IN ('short_answer', 'fill_blank');

-- Count questions by type
SELECT 
    question_type,
    COUNT(*) as count
FROM questions
GROUP BY question_type;

-- Get quiz with all question types
SELECT 
    q.id,
    q.question,
    q.question_type,
    q.options_json,
    q.correct_option,
    q.correct_text,
    qu.title as quiz_title
FROM questions q
JOIN quizzes qu ON q.quiz_id = qu.id
WHERE q.quiz_id = 1
ORDER BY q.id;


-- ============================================
-- MIGRATION QUERIES (Already in update_questions_table.php)
-- ============================================

-- Add options_json column
ALTER TABLE questions 
ADD COLUMN IF NOT EXISTS options_json JSON AFTER option_d;

-- Add points column
ALTER TABLE questions 
ADD COLUMN IF NOT EXISTS points INT DEFAULT 1 AFTER correct_text;

-- Update question_type enum
ALTER TABLE questions 
MODIFY COLUMN question_type ENUM(
    'multiple_choice',
    'true_false',
    'short_answer',
    'fill_blank',
    'essay'
) NOT NULL DEFAULT 'multiple_choice';

-- Migrate existing data to JSON format
UPDATE questions 
SET options_json = JSON_ARRAY(option_a, option_b, option_c, option_d)
WHERE options_json IS NULL 
  AND option_a IS NOT NULL 
  AND option_b IS NOT NULL;


-- ============================================
-- VERIFICATION QUERIES
-- ============================================

-- Check table structure
DESCRIBE questions;

-- Check if options_json column exists
SHOW COLUMNS FROM questions LIKE 'options_json';

-- Check if question_type has all values
SHOW COLUMNS FROM questions LIKE 'question_type';

-- Count questions with JSON options
SELECT COUNT(*) as json_count 
FROM questions 
WHERE options_json IS NOT NULL;

-- Sample questions with their format
SELECT 
    id,
    question_type,
    CASE 
        WHEN options_json IS NOT NULL THEN 'JSON Format'
        WHEN option_a IS NOT NULL THEN 'Old Format'
        ELSE 'Text Answer'
    END as format_type
FROM questions
LIMIT 10;
