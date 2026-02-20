-- phpMyAdmin SQL Dump
-- Enhanced Quiz System Database
-- Version: 2.0
-- Host: localhost:3037
-- Generation Time: Jan 16, 2026
-- Server version: 8.4.3
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quiz_system`
--
CREATE DATABASE IF NOT EXISTS `quiz_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `quiz_system`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher','student') NOT NULL DEFAULT 'student',
  `profile_picture` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_role` (`role`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users` (Sample Data)
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`) VALUES
(1, 'Admin User', 'admin@wolda.edu', '$2y$10$bChERu0sNMtzRBfoatagiOgCsOGadceysOefNOYNq1mgLJ9ynzIDu', 'admin', 'active'),
(2, 'Dr. John Smith', 'teacher@wolda.edu', '$2y$10$bChERu0sNMtzRBfoatagiOgCsOGadceysOefNOYNq1mgLJ9ynzIDu', 'teacher', 'active'),
(3, 'Student Demo', 'student@wolda.edu', '$2y$10$bChERu0sNMtzRBfoatagiOgCsOGadceysOefNOYNq1mgLJ9ynzIDu', 'student', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `teacher_id` int NOT NULL,
  `course_code` varchar(50) DEFAULT NULL,
  `credits` int DEFAULT 3,
  `semester` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive','archived') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_enrollments`
--

DROP TABLE IF EXISTS `course_enrollments`;
CREATE TABLE `course_enrollments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `student_id` int NOT NULL,
  `enrolled_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('active','completed','dropped') DEFAULT 'active',
  `grade` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_enrollment` (`course_id`,`student_id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `course_enrollments_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_enrollments_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

DROP TABLE IF EXISTS `quizzes`;
CREATE TABLE `quizzes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `teacher_id` int NOT NULL,
  `course_id` int DEFAULT NULL,
  `time_limit` int NOT NULL DEFAULT 30,
  `passing_score` int DEFAULT 70,
  `max_attempts` int DEFAULT 1,
  `shuffle_questions` tinyint(1) DEFAULT 0,
  `show_results` tinyint(1) DEFAULT 1,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `course_id` (`course_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quizzes_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Sample quiz data
--

INSERT INTO `quizzes` (`id`, `title`, `description`, `teacher_id`, `time_limit`, `passing_score`, `status`) VALUES
(1, 'Introduction to Programming', 'Basic programming concepts and fundamentals', 2, 30, 70, 'published'),
(2, 'Web Development Basics', 'HTML, CSS, and JavaScript fundamentals', 2, 45, 70, 'published');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

DROP TABLE IF EXISTS `questions`;
CREATE TABLE `questions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `quiz_id` int NOT NULL,
  `question` text NOT NULL,
  `question_type` enum('multiple_choice','true_false','short_answer','fill_blank','essay') NOT NULL DEFAULT 'multiple_choice',
  `option_a` varchar(255) DEFAULT NULL,
  `option_b` varchar(255) DEFAULT NULL,
  `option_c` varchar(255) DEFAULT NULL,
  `option_d` varchar(255) DEFAULT NULL,
  `correct_option` char(1) DEFAULT NULL,
  `correct_text` text,
  `points` int DEFAULT 1,
  `explanation` text,
  `order_number` int DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `quiz_id` (`quiz_id`),
  KEY `idx_type` (`question_type`),
  CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Sample questions
--

INSERT INTO `questions` (`id`, `quiz_id`, `question`, `question_type`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `points`) VALUES
(1, 1, 'What does HTML stand for?', 'multiple_choice', 'Hyper Text Markup Language', 'High Tech Modern Language', 'Home Tool Markup Language', 'Hyperlinks and Text Markup Language', 'A', 1),
(2, 1, 'Which language is used for web styling?', 'multiple_choice', 'HTML', 'CSS', 'JavaScript', 'Python', 'B', 1),
(3, 1, 'JavaScript is a compiled language.', 'true_false', 'True', 'False', NULL, NULL, 'B', 1),
(4, 2, 'What is the correct HTML tag for the largest heading?', 'multiple_choice', '<h6>', '<heading>', '<h1>', '<head>', 'C', 1),
(5, 2, 'CSS stands for Cascading Style Sheets.', 'true_false', 'True', 'False', NULL, NULL, 'A', 1);

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

DROP TABLE IF EXISTS `results`;
CREATE TABLE `results` (
  `id` int NOT NULL AUTO_INCREMENT,
  `quiz_id` int NOT NULL,
  `student_id` int NOT NULL,
  `score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `total_questions` int DEFAULT 0,
  `correct_answers` int DEFAULT 0,
  `time_taken` int DEFAULT NULL COMMENT 'Time in seconds',
  `attempt_number` int DEFAULT 1,
  `status` enum('in_progress','completed','abandoned') DEFAULT 'completed',
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `quiz_id` (`quiz_id`),
  KEY `student_id` (`student_id`),
  KEY `idx_score` (`score`),
  CONSTRAINT `results_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `results_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Sample results
--

INSERT INTO `results` (`id`, `quiz_id`, `student_id`, `score`, `total_questions`, `correct_answers`, `status`) VALUES
(1, 1, 3, 85.00, 3, 3, 'completed'),
(2, 2, 3, 92.00, 2, 2, 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

DROP TABLE IF EXISTS `assignments`;
CREATE TABLE `assignments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `teacher_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `deadline` datetime NOT NULL,
  `max_score` int DEFAULT 100,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('active','closed','archived') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Sample assignments
--

INSERT INTO `assignments` (`id`, `title`, `description`, `teacher_id`, `deadline`, `max_score`, `status`) VALUES
(1, 'Programming Project 1', 'Create a simple calculator application', 2, '2026-02-15 23:59:59', 100, 'active'),
(2, 'Web Design Assignment', 'Design a responsive landing page', 2, '2026-02-20 23:59:59', 100, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

DROP TABLE IF EXISTS `submissions`;
CREATE TABLE `submissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `assignment_id` int NOT NULL,
  `student_id` int NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `comments` text,
  `score` int DEFAULT NULL,
  `feedback` text,
  `status` enum('submitted','graded','late','rejected') DEFAULT 'submitted',
  `submitted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `graded_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assignment_id` (`assignment_id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `discussions`
--

DROP TABLE IF EXISTS `discussions`;
CREATE TABLE `discussions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `course_id` int DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `replies` int DEFAULT 0,
  `views` int DEFAULT 0,
  `is_pinned` tinyint(1) DEFAULT 0,
  `is_locked` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `course_id` (`course_id`),
  KEY `idx_created` (`created_at`),
  CONSTRAINT `discussions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `discussions_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Sample discussions
--

INSERT INTO `discussions` (`id`, `user_id`, `user_name`, `title`, `content`, `replies`, `views`) VALUES
(1, 3, 'Student Demo', 'Welcome to the Forum!', 'Hello everyone! Let\'s use this space to ask questions and help each other learn.', 0, 5),
(2, 3, 'Student Demo', 'Question about HTML tags', 'Can someone explain the difference between <div> and <span> tags?', 0, 3);

-- --------------------------------------------------------

--
-- Table structure for table `discussion_replies`
--

DROP TABLE IF EXISTS `discussion_replies`;
CREATE TABLE `discussion_replies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `discussion_id` int NOT NULL,
  `user_id` int NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `is_solution` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `discussion_id` (`discussion_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `discussion_replies_ibfk_1` FOREIGN KEY (`discussion_id`) REFERENCES `discussions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `discussion_replies_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `study_materials`
--

DROP TABLE IF EXISTS `study_materials`;
CREATE TABLE `study_materials` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `file_size` bigint DEFAULT NULL,
  `teacher_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `category` enum('lecture','notes','slides','video','other') DEFAULT 'other',
  `downloads` int DEFAULT 0,
  `status` enum('active','archived') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `course_id` (`course_id`),
  KEY `idx_category` (`category`),
  CONSTRAINT `study_materials_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `study_materials_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

DROP TABLE IF EXISTS `certificates`;
CREATE TABLE `certificates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `quiz_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `certificate_type` enum('quiz','course','achievement') DEFAULT 'quiz',
  `title` varchar(255) NOT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  `grade` varchar(5) DEFAULT NULL,
  `certificate_code` varchar(50) UNIQUE NOT NULL,
  `issued_date` date NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `status` enum('active','revoked','expired') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificate_code` (`certificate_code`),
  KEY `student_id` (`student_id`),
  KEY `quiz_id` (`quiz_id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `certificates_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `certificates_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `certificates_ibfk_3` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','error') DEFAULT 'info',
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_read` (`is_read`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE `activity_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_created` (`created_at`),
  CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `setting_type` enum('text','number','boolean','json') DEFAULT 'text',
  `description` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Default settings
--

INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`, `description`) VALUES
('site_name', 'QuizSys - Wolda University', 'text', 'Website name'),
('site_email', 'admin@wolda.edu', 'text', 'Contact email'),
('default_quiz_time', '30', 'number', 'Default quiz time in minutes'),
('passing_score', '70', 'number', 'Default passing score percentage'),
('max_file_size', '10485760', 'number', 'Maximum file upload size in bytes (10MB)'),
('allow_registration', 'true', 'boolean', 'Allow new user registration'),
('maintenance_mode', 'false', 'boolean', 'Enable maintenance mode');

-- --------------------------------------------------------

--
-- Create Views for Analytics
--

-- Student Performance View
CREATE OR REPLACE VIEW student_performance AS
SELECT 
    u.id as student_id,
    u.name as student_name,
    u.email,
    COUNT(DISTINCT r.quiz_id) as quizzes_taken,
    AVG(r.score) as average_score,
    MAX(r.score) as best_score,
    MIN(r.score) as worst_score,
    COUNT(DISTINCT s.assignment_id) as assignments_submitted
FROM users u
LEFT JOIN results r ON u.id = r.student_id
LEFT JOIN submissions s ON u.id = s.student_id
WHERE u.role = 'student'
GROUP BY u.id, u.name, u.email;

-- Quiz Statistics View
CREATE OR REPLACE VIEW quiz_statistics AS
SELECT 
    q.id as quiz_id,
    q.title as quiz_title,
    q.teacher_id,
    COUNT(DISTINCT qu.id) as total_questions,
    COUNT(DISTINCT r.student_id) as students_attempted,
    AVG(r.score) as average_score,
    MAX(r.score) as highest_score,
    MIN(r.score) as lowest_score
FROM quizzes q
LEFT JOIN questions qu ON q.id = qu.quiz_id
LEFT JOIN results r ON q.id = r.quiz_id
GROUP BY q.id, q.title, q.teacher_id;

-- --------------------------------------------------------

--
-- Create Stored Procedures
--

DELIMITER $$

-- Procedure to calculate student grade
DROP PROCEDURE IF EXISTS calculate_student_grade$$
CREATE PROCEDURE calculate_student_grade(IN student_id_param INT)
BEGIN
    SELECT 
        u.name,
        COUNT(r.id) as total_quizzes,
        AVG(r.score) as average_score,
        CASE 
            WHEN AVG(r.score) >= 90 THEN 'A'
            WHEN AVG(r.score) >= 80 THEN 'B'
            WHEN AVG(r.score) >= 70 THEN 'C'
            WHEN AVG(r.score) >= 60 THEN 'D'
            ELSE 'F'
        END as grade
    FROM users u
    LEFT JOIN results r ON u.id = r.student_id
    WHERE u.id = student_id_param
    GROUP BY u.id, u.name;
END$$

-- Procedure to get quiz leaderboard
DROP PROCEDURE IF EXISTS get_quiz_leaderboard$$
CREATE PROCEDURE get_quiz_leaderboard(IN quiz_id_param INT, IN limit_param INT)
BEGIN
    SELECT 
        u.name as student_name,
        r.score,
        r.time_taken,
        r.completed_at
    FROM results r
    JOIN users u ON r.student_id = u.id
    WHERE r.quiz_id = quiz_id_param
    ORDER BY r.score DESC, r.time_taken ASC
    LIMIT limit_param;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Create Triggers
--

DELIMITER $$

-- Trigger to update discussion reply count
DROP TRIGGER IF EXISTS after_reply_insert$$
CREATE TRIGGER after_reply_insert
AFTER INSERT ON discussion_replies
FOR EACH ROW
BEGIN
    UPDATE discussions 
    SET replies = replies + 1,
        updated_at = CURRENT_TIMESTAMP
    WHERE id = NEW.discussion_id;
END$$

-- Trigger to log user activity
DROP TRIGGER IF EXISTS after_user_login$$
CREATE TRIGGER after_user_login
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    IF NEW.last_login != OLD.last_login THEN
        INSERT INTO activity_log (user_id, action, description)
        VALUES (NEW.id, 'login', CONCAT('User ', NEW.name, ' logged in'));
    END IF;
END$$

-- Trigger to create certificate for passing quiz
DROP TRIGGER IF EXISTS after_result_insert$$
CREATE TRIGGER after_result_insert
AFTER INSERT ON results
FOR EACH ROW
BEGIN
    DECLARE quiz_title_var VARCHAR(255);
    DECLARE passing_score_var INT;
    
    IF NEW.score >= 70 THEN
        SELECT title, passing_score INTO quiz_title_var, passing_score_var
        FROM quizzes WHERE id = NEW.quiz_id;
        
        INSERT INTO certificates (
            student_id, 
            quiz_id, 
            certificate_type, 
            title, 
            score, 
            certificate_code, 
            issued_date
        ) VALUES (
            NEW.student_id,
            NEW.quiz_id,
            'quiz',
            quiz_title_var,
            NEW.score,
            CONCAT('CERT-', NEW.quiz_id, '-', NEW.student_id, '-', UNIX_TIMESTAMP()),
            CURDATE()
        );
    END IF;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Create Indexes for Performance
--

CREATE INDEX idx_results_student_score ON results(student_id, score);
CREATE INDEX idx_questions_quiz ON questions(quiz_id, order_number);
CREATE INDEX idx_discussions_created ON discussions(created_at DESC);
CREATE INDEX idx_users_role_status ON users(role, status);

-- --------------------------------------------------------

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- --------------------------------------------------------
-- SETUP COMPLETE
-- --------------------------------------------------------
-- Default Login Credentials:
-- Admin: admin@wolda.edu / password: admin123
-- Teacher: teacher@wolda.edu / password: admin123
-- Student: student@wolda.edu / password: admin123
-- --------------------------------------------------------
