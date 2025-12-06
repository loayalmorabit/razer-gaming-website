# 🚀 Quick Start Guide - Razer Website

Get your Razer website up and running in 5 minutes!

## ⚡ Fast Setup (5 Steps)

### Step 1: Start XAMPP (1 minute)
1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**
4. Wait for both to show green "Running" status

### Step 2: Import Database (2 minutes)
1. Open browser and go to: **http://localhost/phpmyadmin**
2. Click **"Import"** tab at the top
3. Click **"Choose File"** button
4. Navigate to: `C:\Users\Loay\Desktop\web1\db\razer_website.sql`
5. Click **"Go"** button at bottom
6. Wait for success message: "Import has been successfully finished"

### Step 3: Copy Project to XAMPP (1 minute)
**Option A - If not already there:**
1. Copy the entire `web1` folder
2. Paste it into: `C:\xampp\htdocs\`
3. Final path should be: `C:\xampp\htdocs\web1\`

**Option B - If already in htdocs:**
- You're all set! Skip to Step 4.

### Step 4: Open Website (30 seconds)
1. Open your web browser (Chrome/Firefox recommended)
2. Go to: **http://localhost/web1/**
3. You should see the Razer homepage!

### Step 5: Test Admin Panel (30 seconds)
1. Click **"Login"** in navigation
2. Enter:
   - Username: `admin`
   - Password: `admin123`
3. Click **"Login"**
4. Click **"Admin Panel"** in navigation
5. You should see the product management dashboard!

## ✅ Verify Everything Works

### Check Homepage ✓
- [ ] Slider auto-plays
- [ ] Featured products show (4 products)
- [ ] Gallery has 6 images
- [ ] News section displays
- [ ] Map appears at bottom

### Check Products Page ✓
- [ ] Products load from database
- [ ] Category filters work
- [ ] Click on product shows details
- [ ] Related products appear

### Check Authentication ✓
- [ ] Can create new account
- [ ] Can login with credentials
- [ ] Username shows in navbar when logged in
- [ ] Logout works

### Check Admin Panel ✓
- [ ] Can view all products
- [ ] Can add new product
- [ ] Can edit existing product
- [ ] Can delete product (with confirmation)
- [ ] Changes appear on Products page immediately

## 🎨 Add Images (Optional)

Images will show placeholders by default. To add real images:

1. Create/verify `images` folder exists: `C:\Users\Loay\Desktop\web1\images\`
2. Download images (see **ASSETS_GUIDE.md** for sources)
3. Save images with these exact names:
   - `blade15.jpg`
   - `deathadder_v3.jpg`
   - `blackwidow_v4.jpg`
   - `kraken_v3_pro.jpg`
   - `slider1.jpg`, `slider2.jpg`, `slider3.jpg`
   - `gallery1.jpg` through `gallery6.jpg`
   - `news1.jpg`, `news2.jpg`, `news3.jpg`
4. Refresh browser (Ctrl+F5)

**Note**: Placeholders are intentional for testing. Add real images when ready!

## 🎯 Quick Tests

### Test 1: Create Product
1. Login as admin
2. Click "Add New Product"
3. Fill in:
   - Product Name: "Test Mouse"
   - Category: "Mouse"
   - Price: 99.99
   - Description: "A test product"
   - Stock: 10
4. Click "Create Product"
5. Should see success message
6. New product appears in table

### Test 2: Edit Product
1. Find any product in admin table
2. Click "Edit" button
3. Change the price
4. Click "Update Product"
5. Verify price changed in table

### Test 3: Delete Product
1. Find the test product you created
2. Click "Delete" button
3. Confirm in popup dialog
4. Product should disappear from table

### Test 4: View Changes
1. Open new tab
2. Go to: http://localhost/web1/products.php
3. Your changes from admin should be visible
4. Products sync between admin and public pages!

### Test 5: Responsive Design
1. Press **F12** to open DevTools
2. Click **Toggle Device Toolbar** icon (or Ctrl+Shift+M)
3. Select different devices (iPhone, iPad, etc.)
4. Check:
   - Mobile menu appears (hamburger icon)
   - Layouts adapt to screen size
   - Everything is readable

### Test 6: JavaScript Features
1. On homepage, watch slider auto-play
2. Click prev/next buttons on slider
3. Click hamburger menu on mobile view
4. Click gallery image to open lightbox
5. Scroll down - scroll-to-top button appears
6. Test form validation (try submitting empty login form)

## 🔧 Common Issues

### "Access Denied" Database Error
**Fix**: Check MySQL is running in XAMPP, restart if needed

### Blank Page
**Fix**: Check Apache is running, verify project is in `C:\xampp\htdocs\web1\`

### 404 Not Found
**Fix**: Use `http://localhost/web1/` (not `http://localhost:8080/` or other port)

### Admin Panel Says "Access Denied"
**Fix**: Make sure you're logged in with username `admin` and password `admin123`

### Changes Not Showing
**Fix**: Hard refresh browser with Ctrl+F5 to clear cache

## 📱 Mobile Testing

To test on your phone:
1. Find your computer's IP address:
   - Open Command Prompt
   - Type: `ipconfig`
   - Look for "IPv4 Address" (e.g., 192.168.1.5)
2. On your phone, connect to same Wi-Fi network
3. Open browser and go to: `http://YOUR_IP/web1/`
   - Example: `http://192.168.1.5/web1/`
4. Test mobile responsiveness on real device!

## 🎉 You're All Set!

Your Razer website is now fully functional with:
- ✅ 6 pages (Homepage, Products, Login, Signup, Admin, About)
- ✅ Responsive design
- ✅ Database integration
- ✅ User authentication
- ✅ Admin CRUD operations
- ✅ 8+ JavaScript features
- ✅ Professional Razer theme

## 📚 Next Steps

1. **Read README.md** for complete documentation
2. **Read ASSETS_GUIDE.md** to add real images
3. **Customize content** to make it your own
4. **Test thoroughly** before submission
5. **Take screenshots** for your project report
6. **Write project report** with code comments

## 🎓 For Submission

When ready to submit:
1. Export database:
   - Open phpMyAdmin
   - Click "razer_website" database
   - Click "Export" tab
   - Click "Go" (save the .sql file)
2. Create project report (Word + PDF)
3. Take screenshots of all pages
4. Compress everything into RAR file:
   - `AIU_WP1_Project_Cn_YourName_YourID.rar`

## 💡 Pro Tips

- **Backup regularly**: Copy your `web1` folder to another location
- **Test in multiple browsers**: Chrome, Firefox, Edge
- **Check on mobile**: Use DevTools device emulation
- **Read comments**: Code has detailed comments explaining everything
- **Experiment**: Try adding your own features!

---

**Need help?** Check README.md for detailed troubleshooting.

**Questions about images?** See ASSETS_GUIDE.md.

**Happy coding! 🚀**
