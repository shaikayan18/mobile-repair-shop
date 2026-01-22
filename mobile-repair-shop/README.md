# MobifiXX Mobile Repair Shop Website

A production-ready, mobile-first website for a mobile repair and accessories shop built with HTML, CSS, JavaScript, PHP, and MySQL.

## Features

- **Mobile-First Design**: Optimized for mobile devices with responsive layouts
- **Modern UI**: Orange, white, and black color scheme with smooth animations
- **Repair Services**: Detailed service listings with online booking form
- **Accessories Catalog**: Organized by categories with WhatsApp enquiry
- **Mobile Sales**: Enquiry-based listings for new and used phones
- **Admin Panel**: Secure dashboard to manage content
- **SEO Optimized**: Proper meta tags, structured data, and semantic HTML
- **Fast & Lightweight**: Optimized for performance

## Project Structure

```
mobile-repair-shop/
├── public/                 # Frontend files
│   ├── index.html         # Home page
│   ├── services.html      # Repair services
│   ├── accessories.html   # Accessories catalog
│   ├── mobiles.html       # Mobile sales
│   ├── about.html         # About us
│   ├── contact.html       # Contact page
│   ├── css/
│   │   └── style.css      # Main stylesheet
│   ├── js/
│   │   └── main.js        # Frontend JavaScript
│   └── images/
│       └── logo.png       # MobifiXX logo
├── admin/                  # Admin panel
│   ├── index.php          # Admin login
│   ├── dashboard.php      # Admin dashboard
│   └── ...                # Other admin pages
├── api/                    # Backend API
│   ├── config.php         # Database configuration
│   ├── auth.php           # Authentication
│   ├── repair-booking.php # Repair bookings
│   ├── services.php       # Services CRUD
│   ├── accessories.php    # Accessories CRUD
│   ├── mobiles.php        # Mobiles CRUD
│   ├── enquiries.php      # Enquiries management
│   └── settings.php       # Shop settings
└── database/
    └── schema.sql         # Database schema

```

## Installation

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or PHP built-in server

### Step 1: Database Setup

1. Create a MySQL database:
```sql
CREATE DATABASE mobile_repair_shop;
```

2. Import the schema:
```bash
mysql -u root -p mobile_repair_shop < database/schema.sql
```

Or import via phpMyAdmin by uploading `database/schema.sql`

### Step 2: Configure Database Connection

Edit `api/config.php` and update the database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mobile_repair_shop');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### Step 3: Run the Website

#### Option A: PHP Built-in Server (Development)

```bash
cd public
php -S localhost:8000
```

Visit: `http://localhost:8000`

#### Option B: Apache/Nginx (Production)

1. Copy all files to your web server directory (e.g., `/var/www/html/mobifixx`)
2. Configure virtual host
3. Ensure proper file permissions:
```bash
chmod 755 -R .
chmod 644 public/*.html public/css/* public/js/*
chmod 644 api/*.php
```

## Admin Panel Access

**URL**: `http://yoursite.com/admin/`

**Default Credentials**:
- Username: `admin`
- Password: `admin123`

**⚠️ IMPORTANT**: Change the admin password immediately after first login!

## Configuration

### Update Shop Information

1. Login to admin panel
2. Go to Settings
3. Update:
   - Shop name
   - Phone number
   - WhatsApp number
   - Address
   - Business hours
   - Google Maps coordinates

### Add/Edit Services

1. Login to admin panel
2. Go to Services
3. Add new services or edit existing ones
4. Set pricing and repair times

### Manage Accessories

1. Login to admin panel
2. Go to Accessories
3. Add products with images, prices, and descriptions

### View Repair Enquiries

1. Login to admin panel
2. Go to Enquiries
3. View all customer repair requests
4. Update status (pending/in-progress/completed)

## API Endpoints

### Public Endpoints

- `GET /api/services.php` - Get all services
- `GET /api/accessories.php` - Get all accessories
- `GET /api/mobiles.php` - Get mobile listings
- `POST /api/repair-booking.php` - Submit repair booking

### Admin Endpoints (Requires Authentication)

- `POST /api/auth.php` - Login/Logout
- `POST/PUT/DELETE /api/services.php` - Manage services
- `POST/PUT/DELETE /api/accessories.php` - Manage accessories
- `POST/PUT/DELETE /api/mobiles.php` - Manage mobiles
- `GET/PUT/DELETE /api/enquiries.php` - Manage enquiries
- `GET/PUT /api/settings.php` - Manage settings

## Customization

### Change Colors

Edit `public/css/style.css` and modify CSS variables:

```css
:root {
    --primary-orange: #FF6B00;
    --secondary-black: #1A1A1A;
    --white: #FFFFFF;
}
```

### Update Logo

Replace `public/images/logo.png` with your logo (recommended size: 200x200px)

### Modify Content

- Edit HTML files in `public/` directory
- Update text, images, and links as needed
- All pages are SEO-optimized with proper meta tags

## SEO Optimization

- Unique meta titles and descriptions on each page
- Proper heading hierarchy (H1 → H2 → H3)
- Image alt text for accessibility
- Structured data (JSON-LD) for local business
- Fast loading times
- Mobile-first responsive design

## Security

- Password hashing with bcrypt
- SQL injection protection with prepared statements
- XSS protection with input sanitization
- Session-based admin authentication
- CORS headers configured

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance

- Minimal CSS and JavaScript
- Optimized images
- Fast server-side rendering
- No heavy frameworks

## Support

For issues or questions:
- Phone: +91 99647 86858
- WhatsApp: https://wa.me/919964786858
- Email: info@mobifixx.com

## License

This project is proprietary software for MobifiXX.

---

**MobifiXX - You Break It We Fixx It**
