# 🚀 Quick Start Guide

## Step-by-Step Instructions

### Method 1: XAMPP (Easiest - Recommended)

1. **Download XAMPP:**
   - Go to: https://www.apachefriends.org/download.html
   - Download XAMPP for Windows
   - Run the installer

2. **Setup Project:**
   - Copy the entire `studentapp` folder to `C:\xampp\htdocs\`
   - Open XAMPP Control Panel
   - Click "Start" for **Apache** and **MySQL**

3. **Install Application:**
   - Open browser: `http://localhost/studentapp/install.php`
   - Follow the installation wizard
   - Use default database settings (host: localhost, user: root, password: leave empty)

4. **Access Application:**
   - Main app: `http://localhost/studentapp/`
   - Login: `http://localhost/studentapp/login.php`

### Method 2: Manual PHP Installation

1. **Install PHP:**
   - Download PHP from: https://windows.php.net/download/
   - Extract to `C:\php\`
   - Add `C:\php\` to your PATH environment variable

2. **Install MySQL:**
   - Download MySQL from: https://dev.mysql.com/downloads/mysql/
   - Install with default settings

3. **Run Application:**
   - Double-click `run_app.bat` in the project folder
   - Or run: `php -S localhost:8000`
   - Visit: `http://localhost:8000/install.php`

## Default Login Credentials

After installation:

- **Admin:** admin@studentportal.com / admin123
- **Students:** Register new accounts

## Test Installation

Visit: `http://localhost/studentapp/test.php` to verify everything works.

## Troubleshooting

- **"Page not found"**: Make sure Apache is running in XAMPP
- **"Database error"**: Make sure MySQL is running in XAMPP
- **"Permission denied"**: Check file permissions for uploads folder

## Need Help?

1. Check `SETUP_GUIDE.md` for detailed instructions
2. Run `test.php` to diagnose issues
3. Check XAMPP error logs if using XAMPP
