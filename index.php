<?php
/**
 * Homepage - Razer Website
 *
 * This is the main landing page featuring:
 * - Logo and Navigation
 * - Hero section with slider
 * - About company
 * - Latest news
 * - Product showcase
 * - Gallery
 * - Call-to-action
 * - Map
 * - Footer
 *
 * @package RazerWebsite
 * @author WP1 Final Project
 */

// Start session for user authentication
session_start();

// Include database connection
require_once 'php/db_connect.php';

// Fetch featured products from database
$featured_sql = "SELECT * FROM products WHERE featured = TRUE LIMIT 4";
$featured_result = $conn->query($featured_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Razer - For Gamers. By Gamers. Explore cutting-edge gaming laptops, mice, keyboards, and headsets.">
    <meta name="keywords" content="Razer, gaming, laptop, mouse, keyboard, headset, gaming gear">
    <title>Razer - For Gamers. By Gamers.</title>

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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="about.php">About</a></li>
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
         HERO SECTION WITH IMAGE SLIDER
         ============================================ -->
    <section class="hero">
        <div class="slider-container">
            <!-- Slider Images -->
            <div class="slider">
                <!-- Slide 1 -->
                <div class="slide">
                    <img src="images/slider1.jpg" alt="Razer Blade Gaming Laptop" onerror="this.src='https://via.placeholder.com/900x500/111111/00FF00?text=Razer+Blade+15'">
                    <div class="slide-caption">
                        <h2>Razer Blade 15</h2>
                        <p>Power meets portability in the ultimate gaming laptop</p>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="slide">
                    <img src="images/slider2.webp" alt="Razer Gaming Peripherals" onerror="this.src='https://via.placeholder.com/900x500/111111/00FF00?text=Gaming+Peripherals'">
                    <div class="slide-caption">
                        <h2>Ultimate Gaming Setup</h2>
                        <p>Elevate your game with precision-engineered peripherals</p>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="slide">
                    <img src="images/slider3.webp" alt="Razer Chroma RGB" onerror="this.src='https://via.placeholder.com/900x500/111111/00FF00?text=Razer+Chroma+RGB'">
                    <div class="slide-caption">
                        <h2>Razer Chroma RGB</h2>
                        <p>16.8 million colors to personalize your setup</p>
                    </div>
                </div>
            </div>

            <!-- Slider Controls -->
            <button class="slider-btn prev">&lt;</button>
            <button class="slider-btn next">&gt;</button>
        </div>

        <!-- Slider Dots Navigation -->
        <div class="slider-dots"></div>

        <!-- Hero Content -->
        <div class="hero-content">
            <h1>FOR GAMERS. BY GAMERS.</h1>
            <p>Experience gaming excellence with cutting-edge technology designed for champions.</p>
            <div class="btn-group">
                <a href="products.php" class="btn">Explore Products</a>
                <a href="#about" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
    </section>

    <!-- ============================================
         ABOUT COMPANY SECTION
         ============================================ -->
    <section id="about" class="container">
        <h2 class="section-title">About Razer</h2>

        <div class="about-content">
            <div class="about-text">
                <h3>The Leading Global Lifestyle Brand for Gamers</h3>
                <p>
                    Razer™ is the world's leading lifestyle brand for gamers. The three-headed snake trademark
                    of Razer is one of the most recognized logos in the global gaming and esports communities.
                </p>
                <p>
                    With a fan base that spans every continent, the company has designed and built the world's
                    largest gamer-focused ecosystem of hardware, software and services. Razer's award-winning
                    hardware includes high-performance gaming peripherals and Blade gaming laptops.
                </p>
                <p>
                    Founded in 2005 and dual-headquartered in Irvine, California and Singapore, Razer has 18
                    offices worldwide and is recognized as the leading brand for gamers in the USA, Europe and China.
                </p>
                <a href="about.php" class="btn">Read Our Full Story</a>
            </div>

            <div class="about-image">
                <img src="images/about-razer.jpg" alt="Razer Gaming Setup" onerror="this.src='https://via.placeholder.com/500x400/111111/00FF00?text=Razer+Gaming'">
            </div>
        </div>
    </section>

    <!-- ============================================
         LATEST NEWS SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Latest News</h2>

        <div class="news-container">
            <!-- News Item 1 -->
            <div class="news-card">
                <img src="images/news1.jpg" class="news-image" alt="New Product Launch" onerror="this.src='https://via.placeholder.com/400x200/222222/00FF00?text=New+Launch'">
                <div class="news-content">
                    <div class="news-date">December 1, 2025</div>
                    <h3 class="news-title">Razer Unveils Next-Gen Blade 15</h3>
                    <p class="news-excerpt">
                        Experience unprecedented power with the latest Intel processors and NVIDIA RTX graphics.
                        The new Blade 15 sets a new standard for gaming laptops.
                    </p>
                </div>
            </div>

            <!-- News Item 2 -->
            <div class="news-card">
                <img src="images/news2.webp" class="news-image" alt="Esports Tournament" onerror="this.src='https://via.placeholder.com/400x200/222222/00FF00?text=Esports'">
                <div class="news-content">
                    <div class="news-date">November 28, 2025</div>
                    <h3 class="news-title">Razer Partners with Major Esports League</h3>
                    <p class="news-excerpt">
                        We're proud to announce our partnership with the world's leading esports organization,
                        bringing pro-grade gear to competitive gamers worldwide.
                    </p>
                </div>
            </div>

            <!-- News Item 3 -->
            <div class="news-card">
                <img src="images/news3.webp" class="news-image" alt="Sustainability Initiative" onerror="this.src='https://via.placeholder.com/400x200/222222/00FF00?text=Green+Gaming'">
                <div class="news-content">
                    <div class="news-date">November 20, 2025</div>
                    <h3 class="news-title">Going Green: Razer's Sustainability Commitment</h3>
                    <p class="news-excerpt">
                        Learn about our new eco-friendly initiatives and how we're working to reduce our
                        carbon footprint while delivering top-tier gaming products.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         PRODUCT SHOWCASE SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Featured Products</h2>
        <p class="text-center" style="color: var(--text-gray); max-width: 800px; margin: 0 auto var(--spacing-lg);">
            Discover our most popular gaming gear, engineered for peak performance and designed to give you
            the competitive edge. Each product represents years of innovation and feedback from the gaming community.
        </p>

        <div class="product-grid">
            <?php
            // Display featured products from database
            if ($featured_result && $featured_result->num_rows > 0) {
                while ($product = $featured_result->fetch_assoc()) {
                    ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                             alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                             class="product-image"
                             onerror="this.src='https://via.placeholder.com/280x250/222222/00FF00?text=<?php echo urlencode($product['product_name']); ?>'">
                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                            <h3 class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></h3>
                            <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                            <p class="product-description">
                                <?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?>
                            </p>
                            <a href="products.php?id=<?php echo $product['product_id']; ?>" class="btn btn-small">View Details</a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                // Fallback if no products in database
                echo '<p class="text-center" style="grid-column: 1 / -1;">No featured products available. Please check back soon!</p>';
            }
            ?>
        </div>

        <div class="text-center mt-3">
            <a href="products.php" class="btn btn-secondary">View All Products</a>
        </div>
    </section>

    <!-- ============================================
         GALLERY SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Gaming Gallery</h2>

        <div class="gallery">
            <div class="gallery-item">
                <img src="images/gallery1.jpg" alt="Gaming Setup 1" onerror="this.src='https://via.placeholder.com/300x300/222222/00FF00?text=Setup+1'">
            </div>
            <div class="gallery-item">
                <img src="images/gallery2.webp" alt="Gaming Setup 2" onerror="this.src='https://via.placeholder.com/300x300/222222/00FF00?text=Setup+2'">
            </div>
            <div class="gallery-item">
                <img src="images/gallery3.webp" alt="Gaming Setup 3" onerror="this.src='https://via.placeholder.com/300x300/222222/00FF00?text=Setup+3'">
            </div>
            <div class="gallery-item">
                <img src="images/gallery4.jpg" alt="Gaming Setup 4" onerror="this.src='https://via.placeholder.com/300x300/222222/00FF00?text=Setup+4'">
            </div>
            <div class="gallery-item">
                <img src="images/gallery5.jpg" alt="Gaming Setup 5" onerror="this.src='https://via.placeholder.com/300x300/222222/00FF00?text=Setup+5'">
            </div>
            <div class="gallery-item">
                <img src="images/gallery6.jpg" alt="Gaming Setup 6" onerror="this.src='https://via.placeholder.com/300x300/222222/00FF00?text=Setup+6'">
            </div>
        </div>
    </section>

    <!-- ============================================
         CALL TO ACTION SECTION
         ============================================ -->
    <section class="hero" style="padding: var(--spacing-lg) 0;">
        <div class="hero-content">
            <h2>Join the Razer Community</h2>
            <p>Sign up now and get exclusive access to deals, new product launches, and gaming content.</p>
            <div class="btn-group">
                <a href="signup.php" class="btn">Create Account</a>
                <a href="products.php" class="btn btn-secondary">Shop Now</a>
            </div>
        </div>
    </section>

    <!-- ============================================
         MAP SECTION
         ============================================ -->
    <section class="container">
        <h2 class="section-title">Find Us</h2>
        <p class="text-center" style="color: var(--text-gray); margin-bottom: var(--spacing-md);">
            Visit our headquarters in Irvine, California
        </p>

        <div class="map-container">
            <!-- Embedded Google Map - Razer HQ in Irvine, CA -->
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3321.8888888888888!2d-117.8265!3d33.6846!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzPCsDQxJzA0LjYiTiAxMTfCsDQ5JzM1LjQiVw!5e0!3m2!1sen!2sus!4v1234567890"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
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
                        <li><a href="products.php">Gaming Laptops</a></li>
                        <li><a href="products.php">Gaming Mice</a></li>
                        <li><a href="products.php">Keyboards</a></li>
                        <li><a href="products.php">Headsets</a></li>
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
<?php
// Close database connection
$conn->close();
?>
