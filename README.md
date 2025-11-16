# Student Information System (SIS)

A comprehensive web-based Student Information System built with PHP and MySQL. This system allows administrators to manage departments, courses, students, and their academic records.

## Features

### 🔐 Authentication
- Secure login and logout system
- Session management
- Default admin access (Username: `admin`, Password: `admin123`)

### 📊 Dashboard
- Summary statistics for departments, courses, and students
- Recent students list
- Quick access to all modules

### 🏢 Department Management
- Add new departments
- List all departments
- View department details
- Update department information
- Delete departments

### 📚 Course Management
- Add new courses
- List all courses
- View course details
- Update course information
- Delete courses
- Link courses to departments

### 👥 Student Management
- Add new students
- List all students
- View student details
- Update student information
- Update student status (Active, Inactive, Graduated, Dropped)
- Delete student records
- Manage student academic history

### 📝 Academic History Management
- Add academic records for students
- Edit academic records
- Delete academic records
- Track semester, year, grades, and credits
- Status tracking (Passed, Failed, Incomplete, Withdrawn)

## Installation & Setup

### Local Development

1. **Requirements:**
   - PHP 7.4 or higher
   - MySQL 5.7 or higher
   - Apache/Nginx web server
   - phpMyAdmin (optional, for database management)

2. **Database Setup:**
   - Create a new MySQL database (e.g., `student_info_system`)
   - Import the database schema from `database/schema.sql`
   - Update database credentials in `config/database.php`:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     define('DB_NAME', 'student_info_system');
     ```

3. **File Permissions:**
   - Ensure the web server has read/write permissions
   - Set appropriate permissions for session storage

4. **Access the Application:**
   - Open your browser and navigate to: `http://localhost/student-info-system/`
   - Login with default credentials:
     - Username: `admin`
     - Password: `admin123`

## Deployment to Infinity Free

Infinity Free is a free web hosting service that supports PHP and MySQL. Follow these steps to deploy:

### Step 1: Prepare Your Files

1. Ensure all files are ready for upload
2. Update `config/database.php` with Infinity Free database credentials (you'll get these from the control panel)

### Step 2: Create Infinity Free Account

1. Go to [InfinityFree.net](https://www.infinityfree.net/)
2. Sign up for a free account
3. Verify your email address

### Step 3: Create a Website

1. Log in to the Infinity Free control panel
2. Click "Create Website"
3. Choose a subdomain (e.g., `yoursite.infinityfreeapp.com`) or use your own domain
4. Note your website URL

### Step 4: Create MySQL Database

1. In the control panel, go to "MySQL Databases"
2. Create a new database
3. Note down:
   - Database name
   - Database username
   - Database password
   - Database host (usually `sqlXXX.infinityfree.com`)

### Step 5: Upload Files

**Option A: Using File Manager (Recommended for beginners)**
1. Go to "File Manager" in the control panel
2. Navigate to `htdocs` folder
3. Upload all project files maintaining the folder structure:
   ```
   htdocs/
   ├── config/
   ├── dashboard/
   ├── database/
   ├── includes/
   ├── .htaccess
   ├── index.php
   ├── login.php
   └── logout.php
   ```

**Option B: Using FTP**
1. Get FTP credentials from the control panel
2. Use an FTP client (FileZilla, WinSCP, etc.)
3. Connect to your Infinity Free FTP server
4. Upload files to the `htdocs` directory

### Step 6: Configure Database

1. Edit `config/database.php` with your Infinity Free database credentials:
   ```php
   define('DB_HOST', 'sqlXXX.infinityfree.com'); // Your database host
   define('DB_USER', 'epiz_XXXXXX'); // Your database username
   define('DB_PASS', 'your_password'); // Your database password
   define('DB_NAME', 'epiz_XXXXXX_dbname'); // Your database name
   ```

2. Import the database schema:
   - Go to phpMyAdmin in the control panel
   - Select your database
   - Click "Import"
   - Choose `database/schema.sql` file
   - Click "Go"

### Step 7: Test Your Application

1. Visit your website URL: `https://yoursite.infinityfreeapp.com`
2. You should see the login page
3. Login with default credentials:
   - Username: `admin`
   - Password: `admin123`

### Step 8: Security Recommendations

1. **Change Default Password:**
   - After first login, consider changing the admin password
   - You can do this by updating the database directly or adding a password change feature

2. **File Permissions:**
   - Ensure sensitive files are not publicly accessible
   - The `.htaccess` file helps protect config files

3. **HTTPS:**
   - Infinity Free provides free SSL certificates
   - Enable SSL in the control panel for secure connections

## Alternative Hosting Options

### 000webhost
Similar to Infinity Free, follow similar steps:
1. Sign up at [000webhost.com](https://www.000webhost.com/)
2. Create website and database
3. Upload files via File Manager or FTP
4. Configure database credentials

### Other Free PHP Hosting
- **AwardSpace**: [awardspace.com](https://www.awardspace.com/)
- **Freehostia**: [freehostia.com](https://www.freehostia.com/)
- **Byet.org**: [byet.org](https://byet.org/)

## File Structure

```
Student Information System/
├── config/
│   ├── database.php          # Database configuration
│   └── session.php           # Session management
├── dashboard/
│   ├── index.php             # Dashboard home
│   ├── departments.php       # Department management
│   ├── courses.php           # Course management
│   ├── students.php          # Student management
│   └── student_academics.php # Academic history management
├── database/
│   └── schema.sql            # Database schema
├── includes/
│   ├── header.php            # Common header/navigation
│   └── footer.php            # Common footer
├── .htaccess                 # Apache configuration
├── index.php                 # Redirect to login
├── login.php                 # Login page
├── logout.php                # Logout handler
└── README.md                 # This file
```

## Default Admin Credentials

- **Username:** `admin`
- **Password:** `admin123`

⚠️ **Important:** Change the default password after first login for security!

## Troubleshooting

### Common Issues

1. **Database Connection Error:**
   - Verify database credentials in `config/database.php`
   - Ensure database exists and is accessible
   - Check if database host is correct

2. **Session Issues:**
   - Check PHP session configuration
   - Ensure `session.php` is included properly
   - Verify file permissions

3. **404 Errors:**
   - Check `.htaccess` file is uploaded
   - Verify mod_rewrite is enabled on server
   - Check file paths are correct

4. **Permission Denied:**
   - Check file permissions (should be 644 for files, 755 for directories)
   - Verify web server has read access

## Support

For issues or questions:
1. Check the troubleshooting section above
2. Review Infinity Free documentation
3. Check PHP error logs in the hosting control panel

## License

This project is open source and available for educational purposes.

## Version

Version 0.1

---

**Note:** This system is designed for educational and small-scale use. For production environments, consider additional security measures, input validation, and regular backups.

