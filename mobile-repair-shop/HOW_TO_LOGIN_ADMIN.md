# 🔐 How to Login to Admin Panel - Simple Guide

## Step-by-Step Instructions

### Step 1: Start Your Website

First, you need to run the website locally. Open **Command Prompt** or **PowerShell** and run:

```bash
cd c:\projects\New folder (2)\mobile-repair-shop\public
php -S localhost:8000
```

You should see:
```
PHP Development Server (http://localhost:8000) started
```

✅ **Keep this window open!** Don't close it.

---

### Step 2: Open Admin Panel in Browser

1. Open your web browser (Chrome, Firefox, Edge, Safari)
2. Type this URL in the address bar:

```
http://localhost:8000/../admin/
```

OR simply:

```
http://localhost:8000/../admin/index.php
```

Press **Enter**

---

### Step 3: Login with Default Credentials

You'll see a login page. Enter these details:

**Username:** `admin`  
**Password:** `admin123`

Then click the **"Login"** button.

---

### Step 4: You're In!

After successful login, you'll see the **Admin Dashboard** with:
- Statistics (Total Enquiries, Pending, In Progress, Completed)
- Quick Action buttons
- Recent repair enquiries table

---

## 🎯 Quick Reference Card

```
┌─────────────────────────────────────┐
│   ADMIN PANEL LOGIN DETAILS         │
├─────────────────────────────────────┤
│ URL: http://localhost:8000/../admin/│
│ Username: admin                     │
│ Password: admin123                  │
└─────────────────────────────────────┘
```

---

## 📱 What You Can Do After Login

Once logged in, you can click on these buttons:

1. **Manage Services** - Add/edit repair services and prices
2. **Manage Accessories** - Add/edit accessories and stock
3. **Manage Mobiles** - Add/edit phone listings
4. **View Enquiries** - See customer repair requests
5. **Shop Settings** - Update phone number, address, hours
6. **View Website** - Go back to customer-facing website

---

## ⚠️ Important Notes

### If Login Doesn't Work:

**Problem:** "Cannot connect" or "Page not found"
- **Solution:** Make sure PHP server is running (Step 1)
- Check the command prompt window is still open

**Problem:** "Invalid username or password"
- **Solution:** 
  - Username must be lowercase: `admin` (not Admin or ADMIN)
  - Password is exactly: `admin123` (no spaces)

**Problem:** "Database connection failed"
- **Solution:** 
  - Make sure MySQL is running
  - Database must be imported (see QUICK_START_GUIDE.md)

---

## 🔒 Security Tip

**IMPORTANT:** Change the default password after first login!

The default password `admin123` is for initial setup only. For production use, you should change it to something secure.

---

## 🖥️ Full URLs for Different Scenarios

### If using PHP built-in server:
```
Admin Panel: http://localhost:8000/../admin/
Website: http://localhost:8000/
```

### If using XAMPP/WAMP:
```
Admin Panel: http://localhost/mobile-repair-shop/admin/
Website: http://localhost/mobile-repair-shop/public/
```

### If deployed online:
```
Admin Panel: http://yourwebsite.com/admin/
Website: http://yourwebsite.com/
```

---

## 📸 What You'll See

### Login Page:
- MobifiXX logo/title in orange
- "Admin Panel Login" text
- Username field
- Password field
- Blue "Login" button
- "Back to Website" link at bottom

### After Login (Dashboard):
- Black header with "MobifiXX Admin Panel" in orange
- Welcome message with your username
- Orange "Logout" button
- Statistics cards showing numbers
- Quick action buttons (orange)
- Table with recent enquiries

---

## ✅ Quick Test

To verify everything works:

1. ✅ Start PHP server
2. ✅ Open `http://localhost:8000/../admin/`
3. ✅ See login page
4. ✅ Enter `admin` / `admin123`
5. ✅ Click Login
6. ✅ See dashboard with statistics

If all steps work, you're ready to manage your website!

---

## 🆘 Still Having Issues?

### Check These:

1. **Is PHP server running?**
   - Look for the command prompt window
   - Should say "PHP Development Server started"

2. **Is database imported?**
   - Run: `mysql -u root -p mobile_repair_shop < database/schema.sql`

3. **Is MySQL running?**
   - Start XAMPP/WAMP MySQL service
   - Or check if MySQL is running in services

4. **Correct URL?**
   - Must include `../admin/` at the end
   - Check for typos

---

## 💡 Pro Tips

1. **Bookmark the admin URL** for quick access
2. **Keep login details safe** - write them down
3. **Test on different browsers** if one doesn't work
4. **Clear browser cache** if page looks broken
5. **Use Chrome DevTools** (F12) to check for errors

---

## 🎓 Next Steps After Login

1. Go to **Shop Settings** first
2. Update your real phone number
3. Update your real address
4. Update business hours
5. Then start adding/editing services and products

---

**You're all set! Login and start managing your website! 🎉**

Need help? The admin panel is designed to be simple - if you can use WhatsApp, you can use this!
