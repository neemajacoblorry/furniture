# 🛋️ Furniture Management System

A complete PHP-based furniture e-commerce management system with user registration, admin panel, order management, and more.

## 🚀 Quick Start (5 minutes)

### 1. **Set Up Database**
```bash
# Navigate to the project folder
cd C:\xampp\htdocs\furniture

# Then do ONE of the following:
```

**Option A: Automatic Setup (Easiest)**
- Open browser: `http://localhost/furniture/db_setup.php`
- Follow the instructions on the page
- Click links when ready to continue

**Option B: Manual phpMyAdmin**
1. Open `http://localhost/phpmyadmin`
2. Create database: `furniture_management`
3. Import file: Select `furniture_management.sql`
4. Click "Go"

**Option C: MySQL Command Line**
```bash
mysql -u root furniture_management < furniture_management.sql
```

### 2. **Access the System**
- System: `http://localhost/furniture/`
- Admin Login: username `admin`, password `admin123`
- User Registration: `http://localhost/furniture/auth/register.php`

### 3. **Test It Out**
- Register a user account
- Login as admin to add furniture
- Login as user to place orders
- Approve orders as admin

---

## 📋 System Features

### 👤 Users
- ✅ User Registration
- ✅ User Login/Logout
- ✅ Dashboard with order statistics
- ✅ Browse furniture with search & filters
- ✅ Place orders
- ✅ Track order status

### 🔧 Admins
- ✅ Admin Dashboard with statistics
- ✅ Manage furniture (Add/Edit/Delete)
- ✅ Manage users (Edit/Delete/Promote)
- ✅ View all orders
- ✅ Approve/Reject orders

### 🗄️ Database
- ✅ Users (with hashed passwords)
- ✅ Furniture with categories
- ✅ Orders with status tracking
- ✅ Cart system (optional)

---

## 📂 File Structure

```
furniture/
├── 📄 index.php                 ← Start here
├── 📄 config.php               ← Database config
├── 📄 header.php               ← Navigation
├── 📄 footer.php               ← Footer
├── 🗄️ furniture_management.sql  ← Database structure
│
├── 🔐 auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── 👨‍💼 admin/
│   ├── dashboard.php
│   ├── manage_furniture.php
│   ├── manage_users.php
│   └── view_orders.php
│
├── 👤 user/
│   ├── dashboard.php
│   ├── browse_furniture.php
│   ├── place_order.php
│   └── my_orders.php
│
├── 🎨 css/
│   └── style.css
│
└── 📚 Documentation/
    ├── SETUP_GUIDE.md           ← Full setup instructions
    ├── TESTING_CHECKLIST.md     ← Test all features
    └── db_setup.php             ← Database verification
```

---

## 🔑 Default Login Credentials

**Admin Account:**
- Username: `admin`
- Email: `admin@furniture.com`
- Password: `admin123`

⚠️ **Change password after first login!**

---

## 🛠️ Requirements

- PHP 7.4+ (or higher)
- MySQL 5.7+ or MariaDB 10.2+
- Apache web server (or similar)
- XAMPP recommended for beginners

---

## 📋 Setup Troubleshooting

### ❌ Database Connection Error?
1. Check MySQL is running
2. Run `db_setup.php` to diagnose
3. Verify credentials in `config.php`
4. Check database was created

### ❌ Data Not Saving?
1. Run `db_setup.php`
2. Verify tables exist and are empty
3. Check MySQL user has proper permissions
4. Look for red error messages on forms

### ❌ Can't Login?
1. Verify admin user exists in database
2. Try registering a new account first
3. Clear browser cache
4. Run `db_setup.php` to verify setup

---

## 📚 Documentation

- **[SETUP_GUIDE.md](SETUP_GUIDE.md)** - Complete installation guide
- **[TESTING_CHECKLIST.md](TESTING_CHECKLIST.md)** - Test all features
- **[ERRORS_FIXED.md](ERRORS_FIXED.md)** - List of bugs fixed
- **[db_setup.php](db_setup.php)** - Database diagnostic tool

---

## 🎯 Next Steps

1. **Setup Database**
   - Visit `http://localhost/furniture/db_setup.php`
   - Or manually import `furniture_management.sql`

2. **Test the System**
   - Register a new user
   - Add furniture as admin
   - Place orders as user
   - Approve orders as admin

3. **Customize**
   - Change admin password
   - Update company info
   - Customize colors in `css/style.css`
   - Add furniture items and categories

---

## 🔒 Security Features

✅ Password Hashing (PHP password_hash)  
✅ SQL Injection Prevention (mysqli_real_escape_string)  
✅ Session Security  
✅ User Type Authorization  
✅ Form Validation  
✅ Database Foreign Keys  

---

## 📞 Support

**If something isn't working:**

1. **Check Error Messages** - Look for red error text on the page
2. **Run Database Setup** - Visit `db_setup.php`
3. **Review Logs** - Check PHP error log in xampp/logs
4. **Test Forms** - Fill out forms and check if data saves
5. **Verify Connections** - Make sure MySQL/Apache are running

---

## 📝 Quick Test Scenarios

### Test 1: User Registration & Login
```
1. Click Register
2. Fill in username, email, password
3. Click "Register"
4. See success message
5. Click "Login here"
6. Enter credentials
7. See user dashboard
```

### Test 2: Add & Sell Furniture
```
1. Login as admin
2. Go to "Manage Furniture"
3. Add name, price, quantity
4. Click "Add Furniture"
5. Logout, login as user
6. Click "Browse Furniture"
7. See the item you added
8. Click "Place Order"
9. See success message
10. Login as admin, approve order
```

### Test 3: Order Management
```
1. Complete purchases as user
2. Logout and login as admin
3. Click "View Orders"
4. Approve or reject pending orders
5. See status changes
6. Login as user, see order status updates
```

---

## ✨ Features Included

| Feature | Status |
|---------|--------|
| User Registration | ✅ |
| User Login/Logout | ✅ |
| Admin Panel | ✅ |
| Manage Products | ✅ |
| Search Products | ✅ |
| Place Orders | ✅ |
| Order Approval | ✅ |
| Manage Users | ✅ |
| Category Filter | ✅ |
| Statistics Dashboard | ✅ |
| Responsive Design | ✅ |

---

## 🎨 Tech Stack

- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Server**: Apache (XAMPP)

---

## 📄 License

This project is provided as-is for educational purposes.

---

## 🚀 Getting Started Now

```bash
# 1. Open browser
# 2. Go to: http://localhost/furniture/db_setup.php
# 3. Follow on-screen instructions
# 4. Start using the system!
```

**Estimated Setup Time: 5-10 minutes**

---

**Created**: February 2026  
**Version**: 1.0  
**Status**: Production Ready ✅
