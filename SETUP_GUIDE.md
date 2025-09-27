# 🚀 How to Run the Student Portal Application

## Prerequisites

Before running the application, make sure you have:

1. **PHP 7.4 or higher** - [Download PHP](https://www.php.net/downloads.php)
2. **MySQL 5.7 or higher** - [Download MySQL](https://dev.mysql.com/downloads/mysql/)
3. **Web Server** (Apache/Nginx) or **XAMPP/WAMP** for easy setup

## Option 1: Using XAMPP (Recommended for Beginners)

### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install XAMPP and start Apache and MySQL services

### Step 2: Setup the Project
1. Copy the `studentapp` folder to `C:\xampp\htdocs\`
2. Open XAMPP Control Panel
3. Start **Apache** and **MySQL** services

### Step 3: Access the Application
1. Open your browser
2. Go to: `http://localhost/studentapp/install.php`
3. Follow the installation wizard

## Option 2: Manual Setup

### Step 1: Database Setup
1. Open MySQL command line or phpMyAdmin
2. Create a database:
   ```sql
   CREATE DATABASE student_portal;
   ```
3. Import the schema:
   ```sql
   USE student_portal;
   SOURCE C:/path/to/studentapp/database/schema.sql;
   ```

### Step 2: Configure Database
1. Edit `config/database.php`
2. Update your database credentials:
   ```php
   private $host = 'localhost';
   private $db_name = 'student_portal';
   private $username = 'your_username';
   private $password = 'your_password';
   ```

### Step 3: Set Permissions
1. Make sure `uploads/profiles/` directory is writable
2. On Windows: Right-click folder → Properties → Security → Allow write access

### Step 4: Run the Application
1. Start your web server
2. Navigate to: `http://localhost/studentapp/`

## Quick Start Commands

### Using XAMPP:
```bash
# Start XAMPP services
# Then visit: http://localhost/studentapp/install.php
```

### Using Command Line (if you have PHP built-in server):
```bash
cd C:\Users\Admin\Desktop\studentapp
php -S localhost:8000
# Then visit: http://localhost:8000/install.php
```

## Default Login Credentials

After installation, you can login with:

- **Admin Account:**
  - Email: `admin@studentportal.com`
  - Password: `admin123`

- **Student Account:**
  - Register a new account through the registration page

## Troubleshooting

### Common Issues:

1. **Database Connection Error:**
   - Check MySQL is running
   - Verify database credentials in `config/database.php`
   - Ensure database exists

2. **File Upload Issues:**
   - Check `uploads/profiles/` directory permissions
   - Verify PHP upload settings in php.ini

3. **Permission Denied:**
   - Make sure web server has read/write access to project files
   - Check file permissions on Windows/Linux

4. **Page Not Found:**
   - Ensure web server document root points to project directory
   - Check .htaccess file is present

## Testing the Installation

1. Visit: `http://localhost/studentapp/test.php`
2. This will verify all components are working correctly

## Application URLs

- **Main Application:** `http://localhost/studentapp/`
- **Login Page:** `http://localhost/studentapp/login.php`
- **Registration:** `http://localhost/studentapp/register.php`
- **Admin Dashboard:** `http://localhost/studentapp/admin/dashboard.php`
- **Student Dashboard:** `http://localhost/studentapp/student/dashboard.php`

## Features to Test

1. **Registration:** Create a new student account
2. **Login:** Test both admin and student login
3. **Profile Management:** Update student profile
4. **File Upload:** Upload profile picture
5. **Admin Functions:** View, edit, delete students
6. **Search:** Search students by name/email
7. **Export:** Export student data

## Support

If you encounter any issues:
1. Check the error logs in your web server
2. Verify all prerequisites are installed
3. Run the test script: `test.php`
4. Check file permissions

Happy coding! 🎉
