# Razer Website - Assets Guide

This guide will help you download and organize the necessary images for the Razer website project.

## 📁 Required Images

The website requires the following images to be placed in the `images` folder:

### Product Images
- `blade15.jpg` - Razer Blade 15 laptop
- `deathadder_v3.jpg` - Razer DeathAdder V3 mouse
- `blackwidow_v4.jpg` - Razer BlackWidow V4 Pro keyboard
- `kraken_v3_pro.jpg` - Razer Kraken V3 Pro headset
- `viper_v3.jpg` - Razer Viper V3 Pro mouse
- `huntsman_v2.jpg` - Razer Huntsman V2 keyboard

### Slider Images
- `slider1.jpg` - Hero slider image 1 (gaming laptop setup)
- `slider2.jpg` - Hero slider image 2 (gaming peripherals)
- `slider3.jpg` - Hero slider image 3 (RGB setup)

### Gallery Images
- `gallery1.jpg` - Gaming setup photo 1
- `gallery2.jpg` - Gaming setup photo 2
- `gallery3.jpg` - Gaming setup photo 3
- `gallery4.jpg` - Gaming setup photo 4
- `gallery5.jpg` - Gaming setup photo 5
- `gallery6.jpg` - Gaming setup photo 6

### News Images
- `news1.jpg` - News article image 1
- `news2.jpg` - News article image 2
- `news3.jpg` - News article image 3

### About Page Images
- `about-razer.jpg` - Razer about section image
- `razer-history.jpg` - Company history image
- `ceo.jpg` - CEO photo
- `cto.jpg` - CTO photo
- `cmo.jpg` - CMO photo

## 🔍 Where to Find Images

### Option 1: Official Razer Website (Recommended)
Visit the official Razer website to download high-quality product images:

1. **Razer Official Website**: https://www.razer.com
   - Navigate to individual product pages
   - Right-click on product images and save them
   - Ensure you're downloading high-resolution images

2. **Product Categories**:
   - Laptops: https://www.razer.com/gaming-laptops
   - Mice: https://www.razer.com/gaming-mice
   - Keyboards: https://www.razer.com/gaming-keyboards
   - Headsets: https://www.razer.com/gaming-headsets

### Option 2: Razer Press Kit
Razer provides official press images:
- Visit: https://press.razer.com
- Download official product photography
- These images are high quality and officially approved

### Option 3: Stock Photo Websites
For generic gaming setup images (gallery and slider):

1. **Unsplash**: https://unsplash.com
   - Search: "gaming setup", "razer", "gaming desk", "rgb gaming"
   - Free to use, high quality

2. **Pexels**: https://www.pexels.com
   - Search: "gaming", "esports", "gaming computer"
   - Free commercial use

3. **Pixabay**: https://pixabay.com
   - Search: "gaming setup", "pc gaming"
   - Free for commercial use

### Option 4: Use Placeholders (For Testing)
The website already has placeholder fallbacks built-in. If an image fails to load, it will show a placeholder automatically. You can test the site with placeholders first, then add real images later.

## 📝 Image Specifications

### Recommended Sizes:
- **Product Images**: 600x500px minimum (landscape orientation)
- **Slider Images**: 1200x600px minimum (wide format)
- **Gallery Images**: 600x600px minimum (square format)
- **News Images**: 400x300px minimum (landscape)
- **About Images**: 800x600px minimum

### File Format:
- Use **JPG** format for photos (smaller file size)
- Use **PNG** format if transparency is needed
- Optimize images for web (keep file size under 500KB per image)

### Image Optimization:
Use online tools to compress images before uploading:
- TinyPNG: https://tinypng.com
- Squoosh: https://squoosh.app

## 📂 How to Add Images to the Project

### Step 1: Create Images Folder
The `images` folder should already exist in your project. If not:
```bash
mkdir images
```

### Step 2: Download Images
Download images from the sources mentioned above.

### Step 3: Rename Images
Rename your downloaded images to match the required filenames listed above.

### Step 4: Place Images in Folder
Copy all renamed images into the `C:\Users\Loay\Desktop\web1\images` folder.

### Step 5: Update Database (Product Images)
If you add new product images with different filenames:
1. Login to the admin panel: http://localhost/web1/admin.php
2. Edit the product
3. Update the "Image URL" field to match your image filename
4. Click "Update Product"

## 🎨 Creating Your Own Images

If you want to create custom graphics:

### Tools:
- **Canva** (Free): https://www.canva.com
- **GIMP** (Free): https://www.gimp.org
- **Photopea** (Free Online): https://www.photopea.com

### Design Guidelines:
- Use Razer's color scheme: Black (#111111) and Green (#00FF00)
- Keep designs minimalist and modern
- Ensure text is readable
- Use high contrast for better visibility

## ⚠️ Important Notes

1. **Copyright**: Ensure you have the right to use any images you download. For educational projects like this, fair use may apply, but always credit sources when possible.

2. **File Names**: Image filenames are case-sensitive on some servers. Use lowercase and avoid spaces.

3. **File Paths**: Images are referenced as `images/filename.jpg` in the code. Make sure your files are in the correct folder.

4. **Testing**: After adding images, test the website to ensure all images load correctly:
   - Homepage slider
   - Product pages
   - Gallery
   - About page

5. **Backup**: Keep backup copies of your images in case you need to restore them.

## 🔧 Troubleshooting

### Images Not Showing?
1. Check that the image filename matches exactly (including extension)
2. Verify the image is in the `images` folder
3. Check file permissions (should be readable)
4. Clear browser cache (Ctrl+F5)
5. Check browser console (F12) for error messages

### Placeholder Images
The site will automatically show placeholders if images are missing. This is intentional for development purposes.

## 📞 Need Help?

If you encounter issues with images:
1. Check the browser console for errors (F12 > Console tab)
2. Verify image paths in the code
3. Ensure XAMPP is running and serving files correctly

---

**Note**: This is an educational project. In a production environment, you would use a Content Delivery Network (CDN) for better performance and implement proper image optimization pipelines.
