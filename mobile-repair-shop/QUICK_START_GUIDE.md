# MobifiXX Admin Panel - Quick Start Guide

## 🚀 5-Minute Setup

### Step 1: Install Database (One-time setup)

**Option A: Using Command Line**
```bash
# Open Command Prompt or Terminal
mysql -u root -p

# Enter your MySQL password, then run:
CREATE DATABASE mobile_repair_shop;
USE mobile_repair_shop;
SOURCE c:/projects/New folder (2)/mobile-repair-shop/database/schema.sql;
exit;
```

**Option B: Using phpMyAdmin**
1. Open phpMyAdmin in browser
2. Click "New" to create database
3. Name it: `mobile_repair_shop`
4. Click "Import" tab
5. Choose file: `database/schema.sql`
6. Click "Go"

✅ Database is ready!

---

### Step 2: Configure Database Connection

1. Open file: `api/config.php`
2. Find these lines (around line 7-10):
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mobile_repair_shop');
define('DB_USER', 'root');        // Change if needed
define('DB_PASS', '');            // Add your MySQL password
```
3. Update `DB_USER` and `DB_PASS` with your MySQL credentials
4. Save the file

✅ Database connected!

---

### Step 3: Run the Website

**Option A: Using PHP Built-in Server (Easiest)**
```bash
# Open Command Prompt/Terminal
cd c:/projects/New folder (2)/mobile-repair-shop/public
php -S localhost:8000
```

**Option B: Using XAMPP/WAMP**
1. Copy entire `mobile-repair-shop` folder to `htdocs`
2. Start Apache and MySQL in XAMPP
3. Visit: `http://localhost/mobile-repair-shop/public/`

✅ Website is running!

---

### Step 4: Access Admin Panel

1. **Open browser**: Chrome, Firefox, or Safari
2. **Go to**: `http://localhost:8000/../admin/` (or `http://localhost/mobile-repair-shop/admin/`)
3. **Login with**:
   - Username: `admin`
   - Password: `admin123`

✅ You're in the admin panel!

---

## 📝 First Things to Do

### 1. Change Admin Password (IMPORTANT!)

Currently, there's no password change page, so you need to update it in the database:

**Using phpMyAdmin**:
1. Open phpMyAdmin
2. Select `mobile_repair_shop` database
3. Click on `admin_users` table
4. Click "Edit" on the admin user
5. In the `password` field, enter new password
6. Select "MD5" or "PASSWORD" function from dropdown
7. Click "Go"

**Using Command Line**:
```bash
mysql -u root -p mobile_repair_shop
UPDATE admin_users SET password = PASSWORD('your_new_password') WHERE username = 'admin';
exit;
```

---

### 2. Update Shop Information

1. Login to admin panel
2. Click **"Shop Settings"**
3. Update these fields:
   - Shop Name: `MobifiXX` (or your shop name)
   - Tagline: `You Break It We Fixx It` (or your tagline)
   - Phone Number: `+91 99647 86858` (your number)
   - WhatsApp Number: `919964786858` (your WhatsApp)
   - Email: `info@mobifixx.com` (your email)
   - Address: Your actual shop address
   - Business Hours: Your actual hours
4. Click **"Save Settings"**

✅ Shop information updated!

---

### 3. Update Service Prices

1. Click **"Manage Services"**
2. You'll see 5 pre-loaded services
3. Click **"Edit"** on any service
4. Update the price to match your actual pricing
5. Click **"Save Service"**
6. Repeat for all services

✅ Prices are now accurate!

---

### 4. Add Your Accessories

1. Click **"Manage Accessories"**
2. You'll see 10 sample accessories
3. Click **"Edit"** to update existing ones, or
4. Click **"+ Add New Accessory"** to add more
5. Fill in category, name, price, description
6. Click **"Save Accessory"**

✅ Your product catalog is ready!

---

## 🎯 Daily Operations

### Every Morning (2 minutes):
1. Login to admin panel
2. Click **"View Enquiries"**
3. Check new repair requests
4. Update status as you work on them
5. Logout

### When Prices Change:
1. Login → **"Manage Services"** or **"Manage Accessories"**
2. Click **"Edit"** on the item
3. Change the price
4. Click **"Save"**
5. Done! (Takes 15 seconds)

### When Stock Arrives:
1. Login → **"Manage Accessories"**
2. Click **"+ Add New Accessory"**
3. Fill in details
4. Click **"Save"**
5. Product is live on website!

### When Phone is Sold:
1. Login → **"Manage Mobiles"**
2. Find the sold phone
3. Click **"Edit"**
4. Change status or delete
5. Click **"Save"** or **"Delete"**

---

## 🌐 Viewing Your Website

**Frontend (Customer View)**:
- Local: `http://localhost:8000/`
- Live: `http://yourwebsite.com/`

**Admin Panel**:
- Local: `http://localhost:8000/../admin/`
- Live: `http://yourwebsite.com/admin/`

**Pages to Check**:
1. Home page - Hero section with logo and tagline
2. Services - All repair services with prices
3. Accessories - Product catalog
4. Mobiles - Phone listings
5. About - Company information
6. Contact - Contact form and details

---

## 🔧 Common Tasks

### Update a Price:
```
Admin Panel → Manage Services/Accessories → Edit → Change Price → Save
Time: 15 seconds
```

### Add New Product:
```
Admin Panel → Manage Accessories → Add New → Fill Form → Save
Time: 1 minute
```

### Check Customer Requests:
```
Admin Panel → View Enquiries → See all requests
Time: 30 seconds
```

### Update Business Hours:
```
Admin Panel → Shop Settings → Change Hours → Save
Time: 30 seconds
```

---

## 📱 Testing Everything Works

### Test 1: Submit a Repair Request
1. Go to website → Services page
2. Scroll to booking form
3. Fill in test details
4. Submit
5. Check admin panel → Enquiries
6. You should see the test request

### Test 2: Check WhatsApp Links
1. Click any "WhatsApp" button on website
2. Should open WhatsApp with pre-filled message
3. Number should be: +91 99647 86858

### Test 3: Verify Price Updates
1. Change a service price in admin
2. Go to Services page on website
3. Refresh page (F5)
4. New price should show immediately

---

## 🚨 Troubleshooting

### Website not loading?
- Check if PHP server is running
- Check if you're using correct URL
- Try: `http://localhost:8000/index.html`

### Admin login not working?
- Username: `admin` (lowercase)
- Password: `admin123`
- Clear browser cookies
- Try different browser

### Database connection error?
- Check `api/config.php` has correct credentials
- Make sure MySQL is running
- Verify database name is `mobile_repair_shop`

### Changes not showing?
- Click "Save" button
- Refresh website (F5)
- Clear browser cache (Ctrl+Shift+Delete)

---

## 📞 Support Checklist

Before asking for help, check:
- [ ] MySQL is running
- [ ] Database is imported
- [ ] `api/config.php` has correct credentials
- [ ] PHP server is running
- [ ] Using correct URL
- [ ] Tried different browser
- [ ] Cleared browser cache

---

## 🎓 Learning Resources

**Included Documentation**:
1. `README.md` - Full technical documentation
2. `ADMIN_GUIDE.md` - Complete admin guide
3. `HOW_TO_UPDATE_PRICES.md` - Step-by-step price updates
4. This file - Quick start guide

**Video Tutorials** (Create these yourself):
- Record yourself updating a price
- Share with your staff
- Keep for training new employees

---

## ✅ Success Checklist

Setup Complete When:
- [ ] Database imported successfully
- [ ] Website loads at localhost:8000
- [ ] Admin login works
- [ ] Shop settings updated with real info
- [ ] Service prices updated
- [ ] At least 5 accessories added
- [ ] Test repair request submitted
- [ ] WhatsApp links tested
- [ ] All pages viewed and verified

---

## 🚀 Going Live (Deployment)

When ready to deploy to real hosting:

1. **Choose hosting** with PHP + MySQL support
2. **Upload files** via FTP/cPanel
3. **Create database** on hosting
4. **Import** `schema.sql`
5. **Update** `api/config.php` with hosting database credentials
6. **Test** everything on live site
7. **Update** shop settings with real information

**Recommended Hosting**:
- Hostinger (₹99/month)
- Bluehost (₹199/month)
- SiteGround (₹299/month)

All include PHP, MySQL, and cPanel!

---

## 💡 Pro Tips

1. **Bookmark admin panel** for quick access
2. **Check enquiries daily** for new customers
3. **Update prices weekly** to stay competitive
4. **Add new products** as they arrive
5. **Test on mobile** - most customers use phones
6. **Keep admin password secure** - don't share
7. **Backup database monthly** - export from phpMyAdmin

---

**You're all set! Start managing your website like a pro! 🎉**

For detailed instructions on specific tasks, see:
- **Updating prices**: `HOW_TO_UPDATE_PRICES.md`
- **Daily management**: `ADMIN_GUIDE.md`
- **Technical details**: `README.md`
