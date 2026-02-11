# Furniture Management System - Setup Guide

## ✅ Installation Steps

### Step 1: Create Database and Tables

**Option A: Using phpMyAdmin (Easiest)**
1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Click on "New" to create a new database
3. Enter database name: `furniture_management`
4. Click "Create"
5. Select the `furniture_management` database
6. Click on "Import" tab
7. Click "Choose File" and select `furniture_management.sql`
8. Click "Go" or "Import"

**Option B: Using MySQL Command Line**
```bash
mysql -u root -p
CREATE DATABASE furniture_management;
USE furniture_management;
SOURCE /path/to/furniture_management.sql;
```

**Option C: Using Command Prompt (Windows)**
```cmd
cd C:\xampp\mysql\bin
mysql -u root furniture_management < C:\xampp\htdocs\furniture\furniture_management.sql
```

### Step 2: Verify Database Connection

1. Edit `config.php` if your MySQL credentials are different:
   ```php
   $host = "localhost";      // Usually localhost
   $username = "root";       // Your MySQL username
   $password = "";           // Your MySQL password
   $database = "furniture_management";  // Database name
   ```

2. Visit: `http://localhost/furniture/db_setup.php`
   - This will verify your database and tables are set up correctly

### Step 3: Admin Login

Default admin account:
- **Username**: `admin`
- **Email**: admin@furniture.com
- **Password**: admin123

⚠️ **IMPORTANT**: Change this password immediately after first login!

---

## 🗂️ Database Tables Structure

### users
```
id (Primary Key)
username (UNIQUE)
email (UNIQUE)
password (HASHED)
user_type (admin or user)
created_at (TIMESTAMP)
```

### categories
```
id (Primary Key)
name (VARCHAR)
description (TEXT)
```

### furniture
```
id (Primary Key)
name (VARCHAR)
description (TEXT)
price (DECIMAL)
category_id (FOREIGN KEY)
quantity (INT)
image_url (VARCHAR)
created_at (TIMESTAMP)
```

### orders
```
id (Primary Key)
user_id (FOREIGN KEY)
furniture_id (FOREIGN KEY)
quantity (INT)
total_price (DECIMAL)
status (pending, approved, rejected)
order_date (TIMESTAMP)
```

### cart
```
id (Primary Key)
user_id (FOREIGN KEY)
furniture_id (FOREIGN KEY)
quantity (INT)
added_at (TIMESTAMP)
```

---

## 🧪 Testing the System

### User Registration & Login
1. Go to `http://localhost/furniture/`
2. Click "Register"
3. Fill in registration form
4. Click "Register"
5. Login with your credentials
6. Browse furniture

### Admin Panel
1. Login with admin account
2. Click "Admin Dashboard"
3. View statistics
4. Add, edit, delete furniture
5. Manage users
6. Approve/Reject orders

### Place an Order
1. Login as regular user
2. Click "Browse Furniture"
3. Search or filter furniture
4. Enter quantity and click "Place Order"
5. Go to admin panel to approve the order

---

## 🔧 Troubleshooting

### ❌ "Database Connection Failed"
- **Check**: Is MySQL/MariaDB running?
  - Windows: Start XAMPP, click "Start" next to MySQL
  - macOS: Run `sudo /usr/local/mysql/support-files/mysql.server start`
  - Linux: Run `sudo systemctl start mysql`

- **Check**: Are credentials correct in `config.php`?
  - Verify username (usually `root`)
  - Verify password (usually empty for XAMPP)
  - Verify database name is `furniture_management`

### ❌ "Database tables not found"
- **Solution**: Import `furniture_management.sql` file
- See Step 1 above for detailed instructions

### ❌ Forms not submitting / Data not saving
- **Check**: Verify database connection first
- **Check**: Look at browser console (F12) for JavaScript errors
- **Check**: Check page for red error messages
- **Check**: Verify database has correct tables and fields

### ❌ Can't login to admin account
- **Check**: Was `furniture_management.sql` imported successfully?
- **Check**: Admin user should exist in users table
- **Solution**: 
  ```sql
  USE furniture_management;
  SELECT * FROM users WHERE username='admin';
  ```

### ❌ Uploads not working (images)
- **Check**: Ensure `uploads/` directory exists and is writable
- **Solution**: Create directory and set permissions:
  ```
  mkdir uploads
  chmod 755 uploads
  ```

---

## 📝 System Features

### Admin Features
✅ View dashboard statistics  
✅ Add/Edit/Delete furniture  
✅ Manage users (promote to admin, delete)  
✅ View and approve/reject orders  
✅ See all users and their orders  

### User Features
✅ Register and login  
✅ Browse furniture with search and filters  
✅ View furniture details  
✅ Place orders for furniture  
✅ View personal orders and status  
✅ See order approval/rejection status  

---

## 📂 File Structure
```
furniture/
├── config.php              (Database config & functions)
├── index.php              (Home page)
├── header.php             (Navigation & header)
├── footer.php             (Footer)
├── furniture_management.sql (Database structure)
├── SETUP_GUIDE.md         (This file)
├── ERRORS_FIXED.md        (Error fixes log)
│
├── auth/
│   ├── login.php          (User login)
│   ├── register.php       (User registration)
│   └── logout.php         (User logout)
│
├── admin/
│   ├── dashboard.php      (Admin overview)
│   ├── manage_furniture.php (Add/Edit/Delete furniture)
│   ├── manage_users.php   (Manage users)
│   └── view_orders.php    (View & approve orders)
│
├── user/
│   ├── dashboard.php      (User overview)
│   ├── browse_furniture.php (Search & browse)
│   ├── place_order.php    (Submit orders)
│   └── my_orders.php      (View personal orders)
│
└── css/
    └── style.css          (Styling)
```

---

## 🔐 Security Recommendations

1. **Change default admin password** immediately after first login
2. **Never share credentials** with unauthorized users
3. **Keep PHP updated** for security patches
4. **Use HTTPS** in production (get SSL certificate)
5. **Regularly backup** your database
6. **Use strong passwords** for all accounts

---

## 📞 Need Help?

If you encounter issues:
1. Check the error message displayed on screen
2. Review `config.php` database connection settings
3. Re-import the `furniture_management.sql` file
4. Clear browser cache (Ctrl+Shift+Delete)
5. Check MySQL/MariaDB is running

---

**Last Updated**: February 10, 2026
**Version**: 1.0
