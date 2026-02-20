# QuizSys - XAMPP Installation Guide

## 🎓 Wolda University Examination System

A comprehensive quiz and learning management system built with PHP and MySQL, optimized for XAMPP server.

---

## 📋 Prerequisites

- **XAMPP** (with Apache and MySQL)
- **PHP 8.0+**
- **MySQL 8.0+**
- Modern web browser (Chrome, Firefox, Edge)

---

## 🚀 Quick Installation (XAMPP)

### Step 1: Configure XAMPP MySQL Port

1. Open **XAMPP Control Panel**
2. Click **Config** button next to MySQL
3. Select **my.ini**
4. Find the line `port=3306` and change it to `port=3037`
5. Save the file
6. Restart MySQL service in XAMPP

### Step 2: Place Files

1. Copy the entire project folder to `C:\xampp\htdocs\`
2. Your path should be: `C:\xampp\htdocs\quiz_system\`

### Step 3: Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Start **Apache** (click Start button)
3. Start **MySQL** (click Start button)
4. Both should show green status

### Step 4: Run Database Setup

1. Open your browser
2. Navigate to: `http://localhost:3037/quiz_system/setup_database.php`
3. Click **"Start Database Setup"** button
4. Wait for the setup to complete (should take 10-30 seconds)
5. You'll see a success message with login credentials

### Step 5: Access the Application

**Main Application:**
```
http://localhost:3037/quiz_system/index1.php
```

**Login Page:**
```
http://localhost:3037/quiz_system/auth/login.php
```

**phpMyAdmin (Database Management):**
```
http://localhost:3037/phpmyadmin
```

---

## 🔐 Default Login Credentials

After setup, use these credentials to login:

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@wolda.edu | admin123 |
| **Teacher** | teacher@wolda.edu | admin123 |
| **Student** | student@wolda.edu | admin123 |

⚠️ **Important:** Change these passwords after first login!

---

## 📁 Project Structure

```
quiz_system/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── auth/
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   └── forgot_password.php
├── config/
│   └── db.php (Database configuration)
├── student/
│   ├── dashboard.php
│   ├── quizzes.php
│   ├── take_quiz.php
│   ├── results.php
│   ├── study_materials.php
│   ├── progress.php
│   ├── forum.php
│   ├── certificates.php
│   └── submit_assignment.php
├── teacher/
│   ├── dashboard.php
│   ├── create_quiz.php
│   ├── add_questions.php
│   ├── view_quizzes.php
│   ├── view_questions.php
│   ├── view_results.php
│   └── assignments.php
├── uploads/ (Assignment files)
├── database_setup.sql
├── setup_database.php
├── index1.php
└── README_XAMPP_SETUP.md
```

---

## ✨ Features

### For Students:
- ✅ Take quizzes with timer
- ✅ View results and progress
- ✅ Submit assignments
- ✅ Download study materials
- ✅ Track learning progress
- ✅ Discussion forum
- ✅ Earn certificates (70%+ score)
- ✅ Performance analytics

### For Teachers:
- ✅ Create and manage quizzes
- ✅ Add multiple question types
- ✅ View student results
- ✅ Create assignments
- ✅ Upload study materials
- ✅ Grade submissions
- ✅ Analytics dashboard

### For Admins:
- ✅ Manage users
- ✅ System settings
- ✅ View all activities
- ✅ Generate reports

---

## 🔧 Troubleshooting

### Problem: "Connection refused" or "Can't connect to MySQL"

**Solution:**
1. Check if MySQL is running in XAMPP Control Panel
2. Verify port is 3037 in `config/db.php`
3. Check MySQL error log in XAMPP

### Problem: "Database not found"

**Solution:**
1. Run `setup_database.php` again
2. Or manually create database in phpMyAdmin:
   - Go to http://localhost:3037/phpmyadmin
   - Click "New" to create database
   - Name it `quiz_system`
   - Import `database_setup.sql`

### Problem: "Access denied for user 'root'"

**Solution:**
1. Check MySQL username/password in `config/db.php`
2. Default XAMPP MySQL password is empty
3. If you changed it, update `config/db.php`

### Problem: "Port 3037 already in use"

**Solution:**
1. Change MySQL port in XAMPP config
2. Update port in `config/db.php`
3. Restart MySQL service

### Problem: File upload errors

**Solution:**
1. Check `uploads/` folder exists
2. Set folder permissions (Windows: Right-click > Properties > Security)
3. Increase upload size in `php.ini`:
   ```
   upload_max_filesize = 10M
   post_max_size = 10M
   ```

---

## 🗄️ Database Information

**Database Name:** `quiz_system`

**Tables Created:**
- users
- courses
- course_enrollments
- quizzes
- questions
- results
- assignments
- submissions
- discussions
- discussion_replies
- study_materials
- certificates
- notifications
- activity_log
- settings

---

## 🔒 Security Notes

1. **Delete setup file** after installation:
   - Delete or rename `setup_database.php`

2. **Change default passwords** immediately

3. **Update database credentials** in production:
   - Edit `config/db.php`
   - Use strong passwords

4. **Set proper file permissions** on uploads folder

5. **Enable HTTPS** in production environment

---

## 📊 Database Backup

### Using phpMyAdmin:
1. Go to http://localhost:3037/phpmyadmin
2. Select `quiz_system` database
3. Click **Export** tab
4. Click **Go** to download SQL file

### Using Command Line:
```bash
cd C:\xampp\mysql\bin
mysqldump -u root -P 3037 quiz_system > backup.sql
```

---

## 🆘 Support

If you encounter issues:

1. Check XAMPP error logs:
   - Apache: `C:\xampp\apache\logs\error.log`
   - MySQL: `C:\xampp\mysql\data\mysql_error.log`

2. Check PHP errors:
   - Enable in `php.ini`: `display_errors = On`

3. Verify file paths are correct

4. Make sure all files are in the correct directory

---

## 📝 Additional Configuration

### Change MySQL Port (if needed):

1. **In XAMPP:**
   - Edit `C:\xampp\mysql\bin\my.ini`
   - Change `port=3037` to your desired port

2. **In Application:**
   - Edit `config/db.php`
   - Update port number in PDO connection string

### Increase PHP Memory Limit:

Edit `C:\xampp\php\php.ini`:
```ini
memory_limit = 256M
max_execution_time = 300
upload_max_filesize = 10M
post_max_size = 10M
```

---

## 🎯 Next Steps

After successful installation:

1. ✅ Login with default credentials
2. ✅ Change admin password
3. ✅ Create new teacher accounts
4. ✅ Create new student accounts
5. ✅ Create your first quiz
6. ✅ Upload study materials
7. ✅ Test the system thoroughly

---

## 📞 Contact

**Wolda University**
- Website: www.wolda.edu
- Email: admin@wolda.edu

---

## 📄 License

This project is developed for Wolda University.

---

**Version:** 2.0  
**Last Updated:** January 16, 2026  
**Server:** XAMPP (Apache + MySQL)  
**Port:** 3037
