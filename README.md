# Razer Gaming Website - WP1 Final Project

A fully functional Razer-themed gaming products website built with HTML5, CSS3, JavaScript, PHP, and MySQL.

## 📋 Project Overview

This project is a complete e-commerce style website for Razer gaming products, featuring:
- Responsive design that works on all devices
- Database-driven product management
- User authentication system
- Admin panel with full CRUD operations
- Interactive JavaScript features
- Modern UI with Razer's signature green and black theme

## ✅ Requirements Fulfilled

### Pages (6 Required)
1. ✅ **Homepage (index.php)** - Logo, navbar, about section, latest news, gallery, product showcase, call-to-action, map, footer
2. ✅ **Products Page (products.php)** - Large product images, detailed information, category filtering
3. ✅ **Admin Page (admin.php)** - Full CRUD operations that sync with database
4. ✅ **Login Page (login.php)** - PHP validation, session management
5. ✅ **Sign-Up Page (signup.php)** - PHP validation, password hashing
6. ✅ **About Us Page (about.php)** - Company info, mission, team, contact

### Technical Requirements
- ✅ HTML5 semantic elements
- ✅ CSS3 with Grid and Flexbox layouts
- ✅ Responsive design with media queries
- ✅ JavaScript with 8+ interactive events (slider, mobile menu, form validation, gallery, animations, etc.)
- ✅ PHP validation for forms
- ✅ MySQL database integration
- ✅ Image slider/carousel
- ✅ Well-commented code
- ✅ Professional organization

## 🛠️ Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Server**: Apache (XAMPP)
- **Design**: Responsive, Mobile-First approach

## 📁 Project Structure

```
web1/
│
├── css/
│   └── style.css              # Main stylesheet with Razer theme
│
├── js/
│   └── script.js              # All JavaScript functionality
│
├── php/
│   ├── db_connect.php         # Database connection
│   ├── auth.php               # Authentication functions
│   └── logout.php             # Logout handler
│
├── images/                    # Product and website images
│   └── (see ASSETS_GUIDE.md for details)
│
├── db/
│   └── razer_website.sql      # Database schema and sample data
│
├── index.php                  # Homepage
├── products.php               # Products listing and details
├── login.php                  # User login
├── signup.php                 # User registration
├── admin.php                  # Admin CRUD panel
├── about.php                  # About us page
│
├── README.md                  # This file
├── ASSETS_GUIDE.md           # Image download guide
└── REQ.md                    # Original requirements
```

## 🚀 Setup Instructions

### Prerequisites
- XAMPP (or similar LAMP/WAMP stack)
- Web browser (Chrome, Firefox, Edge recommended)
- Text editor (VS Code, Sublime, etc.)

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org
2. Install XAMPP to `C:\xampp` (or default location)
3. Start Apache and MySQL from XAMPP Control Panel

### Step 2: Setup Project Files
1. Copy the `web1` folder to `C:\xampp\htdocs\`
2. Your project path should be: `C:\xampp\htdocs\web1\`

### Step 3: Create Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click on "Import" tab
3. Choose file: `C:\xampp\htdocs\web1\db\razer_website.sql`
4. Click "Go" to import the database
5. Verify that `razer_website` database was created with `users` and `products` tables

### Step 4: Configure Database Connection (Optional)
If your MySQL settings are different:
1. Open `php/db_connect.php`
2. Update these constants if needed:
   ```php
   define('DB_HOST', 'localhost');      // Usually 'localhost'
   define('DB_USER', 'root');           // Your MySQL username
   define('DB_PASS', '');               // Your MySQL password
   define('DB_NAME', 'razer_website');  // Database name
   ```

### Step 5: Access the Website
1. Open your web browser
2. Navigate to: http://localhost/web1/
3. You should see the Razer homepage

## 👤 Default Login Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Access**: Full admin panel with CRUD operations

**⚠️ Important**: Change the default admin password in production!

## 🎯 Key Features

### 1. Responsive Design
- Mobile-first approach
- Breakpoints for tablets and desktops
- Hamburger menu for mobile devices
- Flexible grid layouts

### 2. Interactive JavaScript Features
1. **Image Slider/Carousel**
   - Auto-play with 5-second intervals
   - Previous/Next navigation
   - Dot indicators
   - Keyboard controls (arrow keys)

2. **Mobile Menu Toggle**
   - Animated hamburger icon
   - Smooth slide-in navigation
   - Auto-close on link click

3. **Form Validation**
   - Real-time field validation
   - Error message display
   - Email format checking
   - Password strength validation

4. **Gallery Lightbox**
   - Click to enlarge images
   - Full-screen overlay
   - Close on click or Escape key

5. **Smooth Scroll**
   - Anchor link animations
   - Scroll to top button

6. **Scroll Animations**
   - Fade-in effects on scroll
   - Intersection Observer API

7. **Active Navigation**
   - Highlights current page
   - Dynamic based on URL

8. **Admin Panel Features**
   - Delete confirmation dialogs
   - Form toggle animations
   - Live data updates

### 3. Database Integration
- All products dynamically loaded from MySQL
- Admin changes immediately reflect on user pages
- Secure prepared statements (SQL injection prevention)
- Password hashing with bcrypt

### 4. Admin Panel (CRUD Operations)
- **Create**: Add new products with all details
- **Read**: View all products in organized table
- **Update**: Edit existing products
- **Delete**: Remove products with confirmation
- **Statistics**: Dashboard with key metrics

### 5. User Authentication
- Secure login system
- Password hashing (bcrypt)
- Session management
- Protected admin routes
- Registration with validation

## 📱 Responsive Breakpoints

- **Mobile**: < 480px
- **Tablet**: 481px - 768px
- **Desktop**: 769px - 1400px
- **Large Desktop**: > 1400px

## 🎨 Color Scheme

Based on Razer's official branding:
- **Primary Green**: #00FF00
- **Accent Green**: #44D62C
- **Background Black**: #111111
- **Dark Gray**: #1a1a1a
- **Card Gray**: #222222
- **Text White**: #ffffff
- **Text Gray**: #cccccc

## 📝 Code Comments

All code files include comprehensive comments explaining:
- File purpose and overview
- Function descriptions
- Section markers
- Complex logic explanations
- Security considerations

## 🔒 Security Features

1. **SQL Injection Prevention**: Prepared statements with parameterized queries
2. **XSS Prevention**: Input sanitization and output escaping
3. **Password Security**: Bcrypt hashing with salt
4. **Session Management**: Secure session handling
5. **Access Control**: Admin route protection
6. **Input Validation**: Both client-side and server-side

## 🖼️ Adding Images

See **ASSETS_GUIDE.md** for detailed instructions on:
- Where to download Razer product images
- Required image specifications
- How to add images to the project
- Image optimization tips

## 🧪 Testing the Website

### Test User Authentication
1. Create a new account via Sign Up page
2. Login with your credentials
3. Verify session persistence
4. Test logout functionality

### Test Admin Panel
1. Login as admin (credentials above)
2. Create a new product
3. Edit an existing product
4. Delete a product
5. Verify changes appear on Products page

### Test Responsive Design
1. Open browser DevTools (F12)
2. Toggle device toolbar
3. Test on different screen sizes
4. Verify mobile menu works
5. Check all layouts adapt properly

### Test JavaScript Features
1. Image slider auto-plays and responds to controls
2. Mobile menu toggles correctly
3. Gallery lightbox opens and closes
4. Form validation shows errors
5. Smooth scrolling works
6. Scroll-to-top button appears

## 📊 Database Schema

### Users Table
```sql
- user_id (INT, PRIMARY KEY, AUTO_INCREMENT)
- username (VARCHAR 50, UNIQUE)
- email (VARCHAR 100, UNIQUE)
- password (VARCHAR 255, HASHED)
- full_name (VARCHAR 100)
- created_at (TIMESTAMP)
```

### Products Table
```sql
- product_id (INT, PRIMARY KEY, AUTO_INCREMENT)
- product_name (VARCHAR 100)
- category (VARCHAR 50)
- price (DECIMAL 10,2)
- description (TEXT)
- specifications (TEXT)
- image_url (VARCHAR 255)
- stock_quantity (INT)
- featured (BOOLEAN)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

## 🐛 Troubleshooting

### Issue: Pages show blank or PHP errors
**Solution**:
- Ensure Apache is running in XAMPP
- Check PHP error logs in XAMPP Control Panel
- Verify file paths are correct

### Issue: Database connection error
**Solution**:
- Ensure MySQL is running in XAMPP
- Verify database was imported correctly
- Check `php/db_connect.php` settings

### Issue: Images not showing
**Solution**:
- Check `images` folder exists
- Verify image filenames match database
- See ASSETS_GUIDE.md for image setup
- Placeholders will show if images are missing

### Issue: Admin panel not accessible
**Solution**:
- Login with admin credentials
- Clear browser cookies/cache
- Check session is active

### Issue: CSS or JS not loading
**Solution**:
- Clear browser cache (Ctrl+F5)
- Check file paths in HTML
- Verify files exist in css/ and js/ folders

## 📦 Submission Package

For final submission, create a RAR file named:
`AIU_WP1_Project_Cn_StudentName_ID.rar`

Include:
1. All source code files
2. Database SQL file (`db/razer_website.sql`)
3. README.md and ASSETS_GUIDE.md
4. Project report (Word and PDF)
5. Screenshots of working website

### Report Should Include:
- Cover page with student information
- Project description
- Technologies used
- Features implemented
- Screenshots of all pages
- Code snippets with comments
- Challenges and solutions
- Conclusion

## 🎓 Learning Outcomes

This project demonstrates proficiency in:
- HTML5 semantic markup
- CSS3 layouts (Grid, Flexbox)
- Responsive web design
- JavaScript DOM manipulation
- PHP server-side programming
- MySQL database management
- CRUD operations
- User authentication
- Security best practices
- Code organization and documentation

## 📞 Support

If you encounter issues:
1. Check the troubleshooting section above
2. Review code comments for guidance
3. Verify XAMPP services are running
4. Check browser console for errors (F12)

## 📄 License

This is an educational project created for WP1 Final Project requirements.

## 🙏 Acknowledgments

- Razer Inc. for brand inspiration
- WP1 course materials and requirements
- Gaming community for design inspiration

---

**Project Created**: December 2025
**Course**: Web Programming 1 (WP1)
**Institution**: American International University
**Submission Date**: January 13, 2026

**⭐ Good luck with your project! For Gamers. By Gamers.**
