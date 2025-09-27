# Student Portal - Real-time Role Management System

A complete web application built with PHP, MySQL, HTML, CSS, and JavaScript that provides a comprehensive student management system with role-based access control.

## Features

### Authentication & Security
- ✅ User registration and login system
- ✅ Password hashing using PHP's `password_hash()` function
- ✅ "Remember Me" functionality using secure cookies
- ✅ Session management with timeout
- ✅ Protection against SQL injection using PDO prepared statements
- ✅ Client-side and server-side validation

### Student Features
- ✅ Student dashboard with profile overview
- ✅ Profile management (name, email, phone, address, etc.)
- ✅ Profile picture upload with validation
- ✅ Date of birth and gender information
- ✅ Responsive profile display

### Admin Features
- ✅ Admin dashboard with student statistics
- ✅ View all student records in table format
- ✅ Search students by name, email, or ID
- ✅ Update student details
- ✅ Delete student records with confirmation
- ✅ Export student data (CSV/JSON)

### Database Design
- ✅ `users` table with fields: id, name, email, password, role, created_at, updated_at
- ✅ `profiles` table for extended student data (phone, address, profile picture, etc.)
- ✅ Proper foreign key relationships
- ✅ Indexes for better performance

### UI/UX
- ✅ Clean and responsive design using Bootstrap 5
- ✅ Different dashboards for Admin and Student roles
- ✅ Forms with inline validation and error messages
- ✅ Modern card-based layout
- ✅ Font Awesome icons
- ✅ Mobile-responsive design

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

### Setup Instructions

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd studentapp
   ```

2. **Database Setup**
   - Create a MySQL database named `student_portal`
   - Import the database schema:
   ```sql
   mysql -u root -p student_portal < database/schema.sql
   ```

3. **Configuration**
   - Update database credentials in `config/database.php`:
   ```php
   private $host = 'localhost';
   private $db_name = 'student_portal';
   private $username = 'your_username';
   private $password = 'your_password';
   ```

4. **File Permissions**
   - Ensure the `uploads/profiles/` directory is writable:
   ```bash
   chmod 755 uploads/profiles/
   ```

5. **Web Server Configuration**
   - Point your web server document root to the project directory
   - Ensure mod_rewrite is enabled (for Apache)

## Default Login Credentials

### Admin Account
- **Email:** admin@studentportal.com
- **Password:** admin123

### Student Account
- Register a new student account through the registration page

## Project Structure

```
studentapp/
├── admin/                    # Admin-specific pages
│   ├── dashboard.php
│   └── edit_student.php
├── assets/                   # Static assets
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── script.js
├── config/                   # Configuration files
│   ├── config.php
│   └── database.php
├── controllers/              # MVC Controllers
│   ├── AdminController.php
│   ├── AuthController.php
│   └── StudentController.php
├── database/                 # Database files
│   └── schema.sql
├── models/                   # MVC Models
│   ├── Profile.php
│   └── User.php
├── student/                  # Student-specific pages
│   ├── dashboard.php
│   └── edit_profile.php
├── uploads/                  # File uploads
│   └── profiles/
├── views/                    # MVC Views
│   ├── admin/
│   ├── auth/
│   ├── layouts/
│   └── student/
├── index.php                 # Main entry point
├── login.php                 # Login page
├── register.php              # Registration page
├── logout.php                # Logout handler
└── README.md                 # This file
```

## Security Features

- **Password Security:** Uses PHP's `password_hash()` and `password_verify()` functions
- **SQL Injection Protection:** All database queries use PDO prepared statements
- **Session Security:** Secure session management with timeout
- **File Upload Security:** Validates file types and sizes
- **Input Validation:** Both client-side and server-side validation
- **XSS Protection:** All output is properly escaped using `htmlspecialchars()`

## Technologies Used

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Framework:** Bootstrap 5
- **Icons:** Font Awesome 6
- **Architecture:** MVC Pattern

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the [MIT License](LICENSE).

## Support

For support and questions, please create an issue in the repository or contact the development team.

## Changelog

### Version 1.0.0
- Initial release
- Complete authentication system
- Student and admin dashboards
- Profile management
- File upload functionality
- Responsive design
- Security features implementation
