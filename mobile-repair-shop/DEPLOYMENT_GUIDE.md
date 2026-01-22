# 🚀 Deployment Guide for MobifiXX Website

## ⚠️ Important: Vercel Won't Work

**Vercel is NOT compatible with this project** because:
- ❌ Vercel doesn't support PHP
- ❌ Vercel doesn't support MySQL databases
- ❌ This is a PHP + MySQL application, not a static site

**You need PHP + MySQL hosting instead!**

---

## ✅ Recommended Hosting Options

### Option 1: Hostinger (RECOMMENDED - Cheapest)
**Price:** ₹99-199/month  
**Perfect for:** Small businesses, beginners

**Features:**
- ✅ PHP support
- ✅ MySQL database
- ✅ cPanel (easy management)
- ✅ Free SSL certificate
- ✅ 24/7 support
- ✅ One-click WordPress (not needed but available)

**Website:** https://www.hostinger.in

---

### Option 2: Bluehost
**Price:** ₹199-399/month  
**Perfect for:** Growing businesses

**Features:**
- ✅ PHP + MySQL
- ✅ cPanel
- ✅ Free domain (1st year)
- ✅ Free SSL
- ✅ 24/7 support

**Website:** https://www.bluehost.in

---

### Option 3: SiteGround
**Price:** ₹299-599/month  
**Perfect for:** Best performance

**Features:**
- ✅ Fast PHP + MySQL
- ✅ Daily backups
- ✅ Free SSL
- ✅ Excellent support
- ✅ Better speed

**Website:** https://www.siteground.com

---

## 📋 Step-by-Step Deployment (Any PHP Hosting)

### Step 1: Purchase Hosting
1. Choose one of the hosting providers above
2. Select a plan (Basic/Starter plan is enough)
3. Choose a domain name (e.g., mobifixx.com)
4. Complete payment

---

### Step 2: Access cPanel
1. Login to your hosting account
2. Open **cPanel** (control panel)
3. You'll see various icons for managing your site

---

### Step 3: Create MySQL Database

**In cPanel:**
1. Find **"MySQL Databases"** icon
2. Click it
3. Create new database:
   - Database name: `mobifixx_db` (or any name)
   - Click **"Create Database"**
4. Create database user:
   - Username: `mobifixx_user`
   - Password: (create a strong password)
   - Click **"Create User"**
5. Add user to database:
   - Select the database
   - Select the user
   - Grant **ALL PRIVILEGES**
   - Click **"Add"**

**Write down:**
- Database name: `mobifixx_db`
- Username: `mobifixx_user`
- Password: `your_password`
- Host: `localhost`

---

### Step 4: Import Database

**In cPanel:**
1. Find **"phpMyAdmin"** icon
2. Click it
3. Select your database (`mobifixx_db`) from left sidebar
4. Click **"Import"** tab at top
5. Click **"Choose File"**
6. Select `database/schema.sql` from your computer
7. Click **"Go"** at bottom
8. Wait for success message

✅ Database is now imported!

---

### Step 5: Upload Website Files

**Option A: Using File Manager (Easier)**

1. In cPanel, find **"File Manager"** icon
2. Click it
3. Navigate to `public_html` folder
4. Delete any default files (index.html, etc.)
5. Click **"Upload"** button
6. Upload ALL files from your `mobile-repair-shop` folder:
   - Upload `public/` folder contents to `public_html/`
   - Upload `admin/` folder to `public_html/admin/`
   - Upload `api/` folder to `public_html/api/`
7. Wait for upload to complete

**Option B: Using FTP (Advanced)**

1. Download FileZilla (free FTP client)
2. Get FTP credentials from hosting provider
3. Connect to your server
4. Upload files to `public_html/` folder

---

### Step 6: Update Database Configuration

**In cPanel File Manager:**
1. Navigate to `public_html/api/`
2. Find `config.php` file
3. Right-click → **Edit**
4. Update these lines:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mobifixx_db');        // Your database name
define('DB_USER', 'mobifixx_user');      // Your database username
define('DB_PASS', 'your_password');      // Your database password
```

5. Click **"Save Changes"**

---

### Step 7: Test Your Website

1. Open your browser
2. Go to: `http://yourdomain.com`
3. You should see your MobifiXX website!

**Test these:**
- ✅ Home page loads
- ✅ Services page works
- ✅ Booking form submits
- ✅ Admin panel: `http://yourdomain.com/admin/`
- ✅ Login with `admin` / `admin123`

---

### Step 8: Enable SSL (HTTPS)

**In cPanel:**
1. Find **"SSL/TLS Status"** or **"Let's Encrypt SSL"**
2. Select your domain
3. Click **"Install SSL"** or **"Enable"**
4. Wait 5-10 minutes
5. Your site will be accessible via `https://yourdomain.com`

---

## 🔒 Security Steps After Deployment

### 1. Change Admin Password
Currently stored in database. You need to:
1. Login to phpMyAdmin
2. Select `mobile_repair_shop` database
3. Click `admin_users` table
4. Click "Edit" on admin user
5. Change password field
6. Select "MD5" or "PASSWORD" function
7. Save

### 2. Update .htaccess (Optional Security)
Create `.htaccess` file in `public_html/admin/` folder:

```apache
# Protect admin folder
AuthType Basic
AuthName "Admin Area"
Require valid-user
```

### 3. Update Contact Information
1. Login to admin panel
2. Go to Shop Settings
3. Update all real information

---

## 📱 Update WhatsApp & Phone Numbers

After deployment, update these in admin panel:
1. Phone number: Your real number
2. WhatsApp number: Your real WhatsApp
3. Email: Your real email
4. Address: Your real shop address

---

## 🎯 Alternative: Free Hosting (For Testing Only)

If you just want to test before buying:

### InfinityFree (Free)
**Website:** https://infinityfree.net
- ✅ Free PHP + MySQL
- ✅ No credit card needed
- ❌ Shows ads
- ❌ Limited support
- ❌ Not for production

**Use only for testing, then move to paid hosting!**

---

## 💰 Cost Comparison

| Hosting | Monthly Cost | Best For |
|---------|-------------|----------|
| Hostinger | ₹99-199 | Budget-friendly |
| Bluehost | ₹199-399 | Balanced |
| SiteGround | ₹299-599 | Best performance |
| InfinityFree | ₹0 | Testing only |

---

## 🚫 Why NOT Vercel/Netlify/GitHub Pages?

These platforms are for:
- ✅ Static HTML/CSS/JS sites
- ✅ React/Next.js apps
- ✅ Node.js serverless functions

**They DON'T support:**
- ❌ PHP applications
- ❌ MySQL databases
- ❌ Server-side processing

**Your project needs PHP + MySQL, so use traditional hosting!**

---

## 📞 Need Help with Deployment?

Most hosting providers offer:
- 24/7 live chat support
- Phone support
- Video tutorials
- Migration assistance (they'll help you upload)

**Don't hesitate to contact their support - they're very helpful!**

---

## ✅ Deployment Checklist

Before going live:
- [ ] Purchased PHP + MySQL hosting
- [ ] Created MySQL database
- [ ] Imported database schema
- [ ] Uploaded all files
- [ ] Updated `api/config.php` with database credentials
- [ ] Tested website loads
- [ ] Tested admin panel login
- [ ] Enabled SSL (HTTPS)
- [ ] Changed admin password
- [ ] Updated shop settings with real info
- [ ] Tested booking form
- [ ] Tested WhatsApp links
- [ ] Tested on mobile phone

---

## 🎉 After Deployment

Your website will be live at:
- **Website:** `https://yourdomain.com`
- **Admin Panel:** `https://yourdomain.com/admin/`

You can update prices, products, and content anytime from anywhere using the admin panel!

---

## 💡 Pro Tips

1. **Choose Hostinger** if budget is tight (₹99/month)
2. **Choose SiteGround** if you want best speed (₹299/month)
3. **Always enable SSL** for security and SEO
4. **Backup regularly** using cPanel backup feature
5. **Test everything** before sharing with customers
6. **Keep admin password secure**

---

**Need more help? Contact your hosting provider's support - they'll guide you through the process!** 🚀
