<?php
/**
 * About Us Page - Razer Website
 *
 * This is the additional required page featuring:
 * - Company history and mission
 * - Team information
 * - Values and achievements
 * - Contact information
 *
 * @package RazerWebsite
 * @author WP1 Final Project
 */

// Start session
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about Razer - the leading global lifestyle brand for gamers. Discover our history, mission, and commitment to excellence.">
    <title>About Us - Razer</title>

    <!-- Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- ============================================
         HEADER AND NAVIGATION
         ============================================ -->
    <header>
        <nav class="container">
            <!-- Logo -->
            <div class="logo">
                RAZER<span>.</span>
            </div>

            <!-- Mobile Menu Toggle -->
            <div class="menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <!-- Navigation Links -->
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="about.php" class="active">About</a></li>
                <?php if (isset($_SESSION['username'])): ?>
                    <?php if ($_SESSION['username'] === 'admin'): ?>
                        <li><a href="admin.php">Admin Panel</a></li>
                    <?php endif; ?>
                    <li><a href="php/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- ============================================
         HERO SECTION
         ============================================ -->
    <section class="hero">
        <div class="hero-content">
            <h1>About Razer</h1>
            <p>For Gamers. By Gamers. Since 2005.</p>
        </div>
    </section>

    <!-- ============================================
         COMPANY STORY SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Our Story</h2>

        <div class="about-content">
            <div class="about-text">
                <h3 style="color: var(--razer-green);">The Beginning</h3>
                <p>
                    Razer™ was founded in 2005 by CEO Min-Liang Tan and President Robert "RazerGuy" Krakoff with a
                    mission to create the world's best gaming hardware. What started as a passion project in a small
                    San Diego garage has grown into a global phenomenon.
                </p>
                <p>
                    Our first product, the Razer Boomslang mouse, revolutionized gaming with its 2000 DPI optical
                    sensor - a game-changing innovation that set new standards for precision and performance.
                </p>
            </div>

            <div class="about-image">
                <img src="images/razer-history.webp" alt="Razer History" onerror="this.src='https://via.placeholder.com/500x350/111111/00FF00?text=Our+Journey'">
            </div>
        </div>
    </section>

    <!-- ============================================
         MISSION & VISION SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Mission & Vision</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-lg);">
            <!-- Mission -->
            <div style="background-color: var(--razer-gray); padding: var(--spacing-lg); border-radius: 8px; border-left: 4px solid var(--razer-green);">
                <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">Our Mission</h3>
                <p style="color: var(--text-gray); line-height: 1.8;">
                    To provide gamers with the most advanced and innovative gaming hardware, software, and services
                    that enhance their gaming experience and help them achieve peak performance.
                </p>
            </div>

            <!-- Vision -->
            <div style="background-color: var(--razer-gray); padding: var(--spacing-lg); border-radius: 8px; border-left: 4px solid var(--razer-green);">
                <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">Our Vision</h3>
                <p style="color: var(--text-gray); line-height: 1.8;">
                    To be the most recognized and respected brand in gaming, creating a complete ecosystem of products
                    and services that seamlessly integrate to deliver the ultimate gaming lifestyle.
                </p>
            </div>
        </div>
    </section>

    <!-- ============================================
         CORE VALUES SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Core Values</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--spacing-md);">
            <!-- Value 1: Innovation -->
            <div class="product-card" style="text-align: center;">
                <div style="font-size: 3rem; color: var(--razer-green); margin-bottom: var(--spacing-sm);">⚡</div>
                <div class="product-info">
                    <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">Innovation</h3>
                    <p style="color: var(--text-gray);">
                        We constantly push boundaries, developing cutting-edge technology that gives gamers a competitive edge.
                    </p>
                </div>
            </div>

            <!-- Value 2: Quality -->
            <div class="product-card" style="text-align: center;">
                <div style="font-size: 3rem; color: var(--razer-green); margin-bottom: var(--spacing-sm);">⭐</div>
                <div class="product-info">
                    <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">Quality</h3>
                    <p style="color: var(--text-gray);">
                        Every product undergoes rigorous testing to ensure it meets our exacting standards for performance and durability.
                    </p>
                </div>
            </div>

            <!-- Value 3: Community -->
            <div class="product-card" style="text-align: center;">
                <div style="font-size: 3rem; color: var(--razer-green); margin-bottom: var(--spacing-sm);">🎮</div>
                <div class="product-info">
                    <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">Community</h3>
                    <p style="color: var(--text-gray);">
                        We listen to our community and incorporate their feedback into our product development process.
                    </p>
                </div>
            </div>

            <!-- Value 4: Passion -->
            <div class="product-card" style="text-align: center;">
                <div style="font-size: 3rem; color: var(--razer-green); margin-bottom: var(--spacing-sm);">🔥</div>
                <div class="product-info">
                    <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">Passion</h3>
                    <p style="color: var(--text-gray);">
                        We are gamers ourselves, and our passion for gaming drives everything we do.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         ACHIEVEMENTS SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Key Achievements</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-md); text-align: center;">
            <div style="background-color: var(--razer-gray); padding: var(--spacing-md); border-radius: 8px;">
                <h3 style="color: var(--razer-green); font-size: 3rem; margin-bottom: 5px;">18+</h3>
                <p style="color: var(--text-gray);">Offices Worldwide</p>
            </div>

            <div style="background-color: var(--razer-gray); padding: var(--spacing-md); border-radius: 8px;">
                <h3 style="color: var(--razer-green); font-size: 3rem; margin-bottom: 5px;">100M+</h3>
                <p style="color: var(--text-gray);">Users Globally</p>
            </div>

            <div style="background-color: var(--razer-gray); padding: var(--spacing-md); border-radius: 8px;">
                <h3 style="color: var(--razer-green); font-size: 3rem; margin-bottom: 5px;">200+</h3>
                <p style="color: var(--text-gray);">Awards Won</p>
            </div>

            <div style="background-color: var(--razer-gray); padding: var(--spacing-md); border-radius: 8px;">
                <h3 style="color: var(--razer-green); font-size: 3rem; margin-bottom: 5px;">15K+</h3>
                <p style="color: var(--text-gray);">Team Members</p>
            </div>
        </div>
    </section>

    <!-- ============================================
         LEADERSHIP TEAM SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Leadership Team</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--spacing-lg);">
            <!-- Leader 1 -->
            <div style="text-align: center;">
                <div style="width: 150px; height: 150px; margin: 0 auto var(--spacing-sm); border-radius: 50%; overflow: hidden; border: 3px solid var(--razer-green);">
                    <img src="images/ceo.jpg" alt="CEO" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/150/222222/00FF00?text=CEO'">
                </div>
                <h3 style="color: var(--razer-green); margin-bottom: 5px;">Min-Liang Tan</h3>
                <p style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: var(--spacing-xs);">Co-Founder & CEO</p>
                <p style="color: var(--text-gray); font-size: 0.85rem; line-height: 1.6;">
                    Visionary leader driving Razer's innovation and global expansion in gaming technology.
                </p>
            </div>

            <!-- Leader 2 -->
            <div style="text-align: center;">
                <div style="width: 150px; height: 150px; margin: 0 auto var(--spacing-sm); border-radius: 50%; overflow: hidden; border: 3px solid var(--razer-green);">
                    <img src="images/cto.webp" alt="CTO" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/150/222222/00FF00?text=CTO'">
                </div>
                <h3 style="color: var(--razer-green); margin-bottom: 5px;">Sarah Chen</h3>
                <p style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: var(--spacing-xs);">Chief Technology Officer</p>
                <p style="color: var(--text-gray); font-size: 0.85rem; line-height: 1.6;">
                    Leading our engineering teams in developing next-generation gaming hardware and software.
                </p>
            </div>

            <!-- Leader 3 -->
            <div style="text-align: center;">
                <div style="width: 150px; height: 150px; margin: 0 auto var(--spacing-sm); border-radius: 50%; overflow: hidden; border: 3px solid var(--razer-green);">
                    <img src="images/cmo.webp" alt="CMO" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/150/222222/00FF00?text=CMO'">
                </div>
                <h3 style="color: var(--razer-green); margin-bottom: 5px;">Marcus Rodriguez</h3>
                <p style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: var(--spacing-xs);">Chief Marketing Officer</p>
                <p style="color: var(--text-gray); font-size: 0.85rem; line-height: 1.6;">
                    Connecting Razer with gaming communities worldwide through innovative marketing strategies.
                </p>
            </div>
        </div>
    </section>

    <!-- ============================================
         CONTACT SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Get In Touch</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--spacing-lg);">
            <!-- Headquarters -->
            <div style="background-color: var(--razer-gray); padding: var(--spacing-lg); border-radius: 8px;">
                <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">🏢 Headquarters</h3>
                <p style="color: var(--text-white); margin-bottom: var(--spacing-xs);">Razer USA Ltd.</p>
                <p style="color: var(--text-gray); line-height: 1.6;">
                    620 Folsom Street<br>
                    San Francisco, CA 94107<br>
                    United States
                </p>
            </div>

            <!-- Contact Info -->
            <div style="background-color: var(--razer-gray); padding: var(--spacing-lg); border-radius: 8px;">
                <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">📞 Contact</h3>
                <p style="color: var(--text-white); margin-bottom: var(--spacing-xs);">Email:</p>
                <p style="color: var(--text-gray); margin-bottom: var(--spacing-sm);">
                    <a href="mailto:info@razer.com" style="color: var(--razer-green);">info@razer.com</a>
                </p>
                <p style="color: var(--text-white); margin-bottom: var(--spacing-xs);">Phone:</p>
                <p style="color: var(--text-gray);">
                    <a href="tel:+18001234567" style="color: var(--razer-green);">+1 (800) 123-4567</a>
                </p>
            </div>

            <!-- Support -->
            <div style="background-color: var(--razer-gray); padding: var(--spacing-lg); border-radius: 8px;">
                <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">💬 Support</h3>
                <p style="color: var(--text-gray); margin-bottom: var(--spacing-sm); line-height: 1.6;">
                    Need help with your Razer products? Our support team is here to assist you.
                </p>
                <a href="#" class="btn btn-small">Contact Support</a>
            </div>
        </div>
    </section>

    <!-- ============================================
         CALL TO ACTION
         ============================================ -->
    <section class="hero" style="padding: var(--spacing-lg) 0;">
        <div class="hero-content">
            <h2>Ready to Level Up Your Gaming?</h2>
            <p>Explore our complete range of gaming products and join millions of gamers worldwide.</p>
            <div class="btn-group">
                <a href="products.php" class="btn">Browse Products</a>
                <a href="signup.php" class="btn btn-secondary">Create Account</a>
            </div>
        </div>
    </section>

    <!-- ============================================
         FOOTER
         ============================================ -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <!-- About Section -->
                <div class="footer-section">
                    <h3>About Razer</h3>
                    <p style="color: var(--text-gray);">
                        The world's leading lifestyle brand for gamers, with award-winning hardware and
                        millions of fans worldwide.
                    </p>
                    <div class="social-links mt-1">
                        <a href="#" aria-label="Facebook">FB</a>
                        <a href="#" aria-label="Twitter">TW</a>
                        <a href="#" aria-label="Instagram">IG</a>
                        <a href="#" aria-label="YouTube">YT</a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="products.php">Products</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="login.php">Login</a></li>
                    </ul>
                </div>

                <!-- Products -->
                <div class="footer-section">
                    <h3>Products</h3>
                    <ul>
                        <li><a href="products.php?category=Laptop">Gaming Laptops</a></li>
                        <li><a href="products.php?category=Mouse">Gaming Mice</a></li>
                        <li><a href="products.php?category=Keyboard">Keyboards</a></li>
                        <li><a href="products.php?category=Headset">Headsets</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <ul>
                        <li style="color: var(--text-gray);">Irvine, California, USA</li>
                        <li><a href="mailto:info@razer.com">info@razer.com</a></li>
                        <li><a href="tel:+18001234567">+1 (800) 123-4567</a></li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="footer-bottom">
                <p>&copy; 2025 Razer Inc. All rights reserved. | WP1 Final Project</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="js/script.js"></script>
</body>
</html>
