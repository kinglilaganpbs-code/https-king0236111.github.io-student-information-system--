# Deployment Guide - Infinity Free

## Quick Start Guide

### 1. Get Your Database Credentials

After creating your database in Infinity Free control panel, you'll receive:
- **Host:** `sqlXXX.infinityfree.com` (or `localhost` for some plans)
- **Username:** Usually starts with `epiz_`
- **Password:** Your chosen password
- **Database Name:** Usually starts with `epiz_`

### 2. Update Database Configuration

Edit `config/database.php`:

```php
<?php
define('DB_HOST', 'sqlXXX.infinityfree.com');  // Your host
define('DB_USER', 'epiz_XXXXXX');              // Your username
define('DB_PASS', 'your_password');            // Your password
define('DB_NAME', 'epiz_XXXXXX_dbname');       // Your database name

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
// ... rest of the file
```

### 3. Upload Files

**Via File Manager:**
1. Login to Infinity Free control panel
2. Go to "File Manager"
3. Navigate to `htdocs` folder
4. Upload all files maintaining folder structure

**Via FTP:**
1. Get FTP credentials from control panel
2. Use FileZilla or similar FTP client
3. Connect and upload to `htdocs` directory

### 4. Import Database

1. Go to phpMyAdmin in control panel
2. Select your database
3. Click "Import" tab
4. Choose `database/schema.sql`
5. Click "Go"

### 5. Access Your Site

Visit: `https://yoursite.infinityfreeapp.com`

Login with:
- Username: `admin`
- Password: `admin123`

## Important Notes for Infinity Free

1. **Database Host:** Sometimes `localhost` works instead of the provided host
2. **File Upload Limit:** May be restricted, upload in smaller batches if needed
3. **Execution Time:** Some operations may timeout on free plans
4. **SSL:** Enable free SSL certificate in control panel for HTTPS

## Testing Checklist

- [ ] Database connection works
- [ ] Login page loads
- [ ] Can login with admin credentials
- [ ] Dashboard displays correctly
- [ ] Can add/view departments
- [ ] Can add/view courses
- [ ] Can add/view students
- [ ] Can add academic records

## Security After Deployment

1. Change default admin password
2. Enable SSL/HTTPS
3. Regularly backup database
4. Keep files updated

