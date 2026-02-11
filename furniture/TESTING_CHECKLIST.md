# System Testing Checklist

## ✅ Pre-Flight Checks

### Database Setup
- [ ] Database `furniture_management` created
- [ ] All 5 tables exist (users, categories, furniture, orders, cart)
- [ ] MySQL/MariaDB service is running
- [ ] Database credentials in `config.php` are correct
- [ ] Default admin user created (username: admin)

**To verify database setup:**
- Visit `http://localhost/furniture/db_setup.php`
- Check for green ✅ checkmarks on all items
- If there are red ❌ errors, follow the instructions shown

---

## 🧪 Functional Testing

### 1. Authentication Tests

**Registration Flow:**
- [ ] Visit `/auth/register.php`
- [ ] Fill in all fields
- [ ] Click "Register"
- [ ] See success message
- [ ] Check database - user should be in `users` table
- [ ] Click "Login here" link
- [ ] Should redirect to login page
- [ ] Login with new account
- [ ] Should redirect to user dashboard

**Login Flow:**
- [ ] Visit `/auth/login.php`
- [ ] Test with invalid credentials
  - [ ] See "User not found" error
  - [ ] Try wrong password
  - [ ] See "Invalid password" error
- [ ] Login with valid credentials (new account)
- [ ] Should redirect to user dashboard
- [ ] Check `$_SESSION` - should have user_id, username, user_type

**Admin Login:**
- [ ] Login with admin account (admin / admin123)
- [ ] Should see "Admin Dashboard" link in header
- [ ] Should redirect to `/admin/dashboard.php`

**Logout:**
- [ ] Click "Logout" in header
- [ ] Should redirect to home page
- [ ] Should not see user-specific navigation
- [ ] Session should be cleared

---

### 2. Admin Panel Tests

**Access Control:**
- [ ] Non-logged-in users cannot access `/admin/`
- [ ] Regular users cannot access `/admin/`
- [ ] Only admins can access admin pages
- [ ] Should redirect to login or home page

**Admin Dashboard:**
- [ ] Visit `/admin/dashboard.php` as admin
- [ ] Should display statistics boxes
  - [ ] Total Users (should show number > 0)
  - [ ] Total Furniture
  - [ ] Pending Orders
  - [ ] Total Orders
- [ ] Quick links should be visible
  - [ ] Manage Users
  - [ ] Manage Furniture
  - [ ] View Orders

**Manage Furniture:**
- [ ] Add new furniture:
  - [ ] Fill in all fields
  - [ ] Select category
  - [ ] Click "Add Furniture"
  - [ ] See success message
  - [ ] Check database - furniture should exist in `furniture` table
  
- [ ] Edit furniture:
  - [ ] Click "Edit" button on an item
  - [ ] Form fields should populate with existing data
  - [ ] Change some fields
  - [ ] Click "Update Furniture"
  - [ ] See success message
  - [ ] Database should reflect changes
  
- [ ] Delete furniture:
  - [ ] Click "Delete" button
  - [ ] Confirm deletion dialog
  - [ ] Item should be removed from list
  - [ ] Check database - record should be deleted

**Manage Users:**
- [ ] Display all users:
  - [ ] All users should be listed in table
  - [ ] ID, Username, Email, Type columns visible
  
- [ ] Edit user:
  - [ ] Click "Edit" on a user
  - [ ] Edit form should appear
  - [ ] Change username/email/type
  - [ ] Click "Update User"
  - [ ] Database should be updated
  
- [ ] Delete user:
  - [ ] Click "Delete" on a non-admin user
  - [ ] Confirm dialog
  - [ ] User should be removed
  - [ ] Database should reflect deletion

**View Orders:**
- [ ] Display all orders:
  - [ ] All orders should be listed
  - [ ] Columns: Order ID, User, Furniture, Quantity, Total, Status, Date
  
- [ ] Approve order:
  - [ ] Click "Approve" on pending order
  - [ ] Status should change to "Approved"
  - [ ] Database should reflect change
  
- [ ] Reject order:
  - [ ] Click "Reject" on pending order
  - [ ] Status should change to "Rejected"
  - [ ] Database should reflect change

---

### 3. User Features Tests

**User Dashboard:**
- [ ] Login as regular user
- [ ] Dashboard should show:
  - [ ] Pending orders count
  - [ ] Approved orders count
  - [ ] Total orders count
  - [ ] Recent orders table (if orders exist)
- [ ] Quick Action links:
  - [ ] "Browse Furniture" link works
  - [ ] "View My Orders" link works

**Browse Furniture:**
- [ ] Page displays all furniture in grid
- [ ] Each item shows:
  - [ ] Name
  - [ ] Category
  - [ ] Description (truncated)
  - [ ] Price
  - [ ] Available quantity
  - [ ] Quantity input field
  - [ ] "Place Order" button

- [ ] Search functionality:
  - [ ] Type in search box
  - [ ] Click "Search"
  - [ ] Results should filter by name/description
  - [ ] Database query should work correctly
  
- [ ] Category filter:
  - [ ] Select category from dropdown
  - [ ] Click "Search"
  - [ ] Only items in that category shown
  
- [ ] Clear filter:
  - [ ] Click "Clear"
  - [ ] Should show all furniture again

**Place Order:**
- [ ] Select quantity
- [ ] Click "Place Order"
- [ ] Should see success message
- [ ] Check database - order should exist with:
  - [ ] user_id = logged-in user
  - [ ] furniture_id = selected item
  - [ ] quantity = entered amount
  - [ ] status = 'pending'
  - [ ] total_price = price * quantity
  
- [ ] Should redirect to "My Orders" page

**My Orders:**
- [ ] Display all user's orders in table
- [ ] Each row shows:
  - [ ] Order ID
  - [ ] Furniture name
  - [ ] Quantity
  - [ ] Unit price
  - [ ] Total price
  - [ ] Status (with color coding)
  - [ ] Order date
  
- [ ] Filter by status:
  - [ ] Pending orders shown in orange
  - [ ] Approved orders shown in green
  - [ ] Rejected orders shown in red

---

### 4. Database Tests

**Data Persistence:**
- [ ] Create user → data saved to `users` table
- [ ] Add furniture → data saved to `furniture` table
- [ ] Place order → data saved to `orders` table
- [ ] Edit items → changes reflected in database
- [ ] Delete items → records removed from database

**Foreign Key Relationships:**
- [ ] Deleting user → associated orders deleted
- [ ] Deleting furniture → associated orders deleted
- [ ] Categories linked to furniture correctly

**Data Validation:**
- [ ] Duplicate usernames rejected
- [ ] Duplicate emails rejected
- [ ] Required fields cannot be empty
- [ ] Price/quantity stored as correct types
- [ ] Passwords properly hashed (not stored as plain text)

---

### 5. Navigation & Link Tests

**Header Navigation:**
- [ ] Logged-out users see:
  - [ ] Home link
  - [ ] Login link
  - [ ] Register link
  
- [ ] Logged-in users see:
  - [ ] Admin Dashboard (if admin) OR My Dashboard (if user)
  - [ ] Home link
  - [ ] Logout link
  
- [ ] All links navigate correctly
- [ ] Links work from any page/folder

**Internal Links:**
- [ ] Admin dashboard → manage pages
- [ ] User dashboard → browse/orders pages
- [ ] Browse furniture → place order
- [ ] Order confirmation → my orders
- [ ] All "Back" or "Clear" links work

**Error Message Links:**
- [ ] Success messages display correctly
- [ ] Error messages display correctly
- [ ] Messages disappear on next page load

---

### 6. Form Submission Tests

**Register Form:**
- [ ] Username field required
- [ ] Email field required
- [ ] Password field required
- [ ] Confirm password matches
- [ ] Form submits POST request
- [ ] Data saved to database

**Login Form:**
- [ ] Username/email field required
- [ ] Password field required
- [ ] Form submits POST request
- [ ] Session created on success

**Add Furniture Form:**
- [ ] All fields present
- [ ] Category dropdown populated
- [ ] Form submits POST
- [ ] Data saved with correct structure

**Add User Form (edit):**
- [ ] Fields populate with existing data
- [ ] Can modify fields
- [ ] Form submits POST
- [ ] Database updated

**Place Order Form:**
- [ ] Furniture ID passed correctly
- [ ] Quantity field within bounds
- [ ] Form submits POST
- [ ] Order created in database

---

### 7. Security Tests

**Session Security:**
- [ ] Logout clears session
- [ ] Logging in creates fresh session
- [ ] Users can't access other users' data
- [ ] Users can't access admin pages

**SQL Injection Prevention:**
- [ ] Input with quotes (' " `) should be escaped
- [ ] No database errors exposed to users

**Password Security:**
- [ ] Passwords hashed (use password_verify())
- [ ] Plain text passwords not stored
- [ ] Default admin password should be changed

---

### 8. Performance Tests

- [ ] Pages load quickly (< 2 seconds)
- [ ] Database queries optimized
- [ ] No infinite loops or timeouts
- [ ] Large datasets handled properly

---

## 🐛 Common Issues & Solutions

### Data Not Saving
**Symptom**: Forms accept input but data doesn't appear in database
**Solutions**:
1. Check `db_setup.php` - are all tables created?
2. Check MySQL/MariaDB is running
3. Check database credentials in `config.php`
4. Look for red error messages on page
5. Check browser console (F12) for JavaScript errors

### Login Not Working
**Symptom**: Valid credentials rejected
**Solutions**:
1. Check admin user exists: `SELECT * FROM users WHERE username='admin';`
2. Verify database connected: Visit `db_setup.php`
3. Clear browser cache
4. Try registering new account first

### Forms Not Submitting
**Symptom**: Click submit but nothing happens
**Solutions**:
1. Check browser console (F12) for errors
2. Make sure all required fields are filled
3. Check form method is POST
4. Verify action attribute is correct

### Broken Links/Navigation
**Symptom**: Clicking links shows 404 or wrong page
**Solutions**:
1. Check paths start with `/furniture/`
2. Verify file names match (case-sensitive on Linux)
3. Clear browser cache
4. Check header.php for correct link format

### Session/Logout Issues
**Symptom**: Can't login or logout doesn't work
**Solutions**:
1. Visit `db_setup.php` to reset and verify setup
2. Clear browser cookies
3. Try private/incognito browser window
4. Check PHP session settings

---

## 📝 Test Report Template

```
Test Date: ___________
Tester: ___________
Environment: [Local/Live/Other]

Passed Tests: ___ / ___

Issues Found:
1. ____________________________
2. ____________________________
3. ____________________________

Overall Status: ✅ PASS / ⚠️ NEEDS WORK / ❌ FAIL

Notes:
_________________________________
_________________________________
```

---

**Last Updated**: February 10, 2026
