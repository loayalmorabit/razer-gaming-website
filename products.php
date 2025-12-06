<?php
/**
 * Products Page - Razer Website
 *
 * This page displays all products with:
 * - Large product images
 * - Detailed product information
 * - Category filtering
 * - Individual product details view
 *
 * @package RazerWebsite
 * @author WP1 Final Project
 */

// Start session
session_start();

// Include database connection
require_once 'php/db_connect.php';

// Check if viewing single product
$single_product = null;
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    $single_sql = "SELECT * FROM products WHERE product_id = $product_id";
    $single_result = $conn->query($single_sql);
    if ($single_result && $single_result->num_rows > 0) {
        $single_product = $single_result->fetch_assoc();
    }
}

// Get category filter
$category_filter = isset($_GET['category']) ? $_GET['category'] : 'all';

// Build SQL query based on filter
if ($category_filter === 'all') {
    $products_sql = "SELECT * FROM products ORDER BY featured DESC, product_name ASC";
} else {
    $category_filter = $conn->real_escape_string($category_filter);
    $products_sql = "SELECT * FROM products WHERE category = '$category_filter' ORDER BY featured DESC, product_name ASC";
}

$products_result = $conn->query($products_sql);

// Get all categories for filter
$categories_sql = "SELECT DISTINCT category FROM products ORDER BY category ASC";
$categories_result = $conn->query($categories_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse Razer's complete catalog of gaming products including laptops, mice, keyboards, and headsets.">
    <title><?php echo $single_product ? htmlspecialchars($single_product['product_name']) . ' - Razer' : 'Products - Razer'; ?></title>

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
                <li><a href="products.php" class="active">Products</a></li>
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

    <?php if ($single_product): ?>
        <!-- ============================================
             SINGLE PRODUCT DETAIL VIEW
             ============================================ -->
        <section class="container" style="padding-top: var(--spacing-lg);">
            <!-- Back Button -->
            <a href="products.php" class="btn btn-secondary" style="margin-bottom: var(--spacing-md);">&larr; Back to All Products</a>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-lg); margin-top: var(--spacing-md);">
                <!-- Product Image -->
                <div>
                    <img src="<?php echo htmlspecialchars($single_product['image_url']); ?>"
                         alt="<?php echo htmlspecialchars($single_product['product_name']); ?>"
                         style="width: 100%; border-radius: 8px; background-color: var(--razer-gray); padding: var(--spacing-md);"
                         onerror="this.src='https://via.placeholder.com/600x500/222222/00FF00?text=<?php echo urlencode($single_product['product_name']); ?>'">
                </div>

                <!-- Product Details -->
                <div>
                    <div class="product-category" style="font-size: 1rem; margin-bottom: var(--spacing-xs);">
                        <?php echo htmlspecialchars($single_product['category']); ?>
                    </div>

                    <h1 style="color: var(--text-white); margin-bottom: var(--spacing-sm);">
                        <?php echo htmlspecialchars($single_product['product_name']); ?>
                    </h1>

                    <div class="product-price" style="font-size: 2.5rem; margin-bottom: var(--spacing-md);">
                        $<?php echo number_format($single_product['price'], 2); ?>
                    </div>

                    <div style="margin-bottom: var(--spacing-md);">
                        <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">Description</h3>
                        <p style="color: var(--text-gray); line-height: 1.8; font-size: 1.1rem;">
                            <?php echo nl2br(htmlspecialchars($single_product['description'])); ?>
                        </p>
                    </div>

                    <?php if ($single_product['specifications']): ?>
                    <div style="margin-bottom: var(--spacing-md);">
                        <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">Technical Specifications</h3>
                        <div style="background-color: var(--razer-gray); padding: var(--spacing-md); border-radius: 8px; border-left: 4px solid var(--razer-green);">
                            <p style="color: var(--text-white); line-height: 1.8; white-space: pre-line;">
                                <?php echo htmlspecialchars($single_product['specifications']); ?>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div style="margin-bottom: var(--spacing-md);">
                        <h3 style="color: var(--razer-green); margin-bottom: var(--spacing-sm);">Availability</h3>
                        <p style="color: var(--text-gray); font-size: 1.1rem;">
                            <?php
                            if ($single_product['stock_quantity'] > 0) {
                                echo '<span style="color: var(--razer-green); font-weight: bold;">In Stock</span> (' . $single_product['stock_quantity'] . ' units available)';
                            } else {
                                echo '<span style="color: #ff6666; font-weight: bold;">Out of Stock</span>';
                            }
                            ?>
                        </p>
                    </div>

                    <div class="btn-group" style="margin-top: var(--spacing-lg);">
                        <button class="btn" onclick="alert('Thank you for your interest! This is a demo project.')">Add to Cart</button>
                        <button class="btn btn-secondary" onclick="alert('Product details have been bookmarked!')">Bookmark</button>
                    </div>
                </div>
            </div>

            <!-- Related Products Section -->
            <div style="margin-top: var(--spacing-xl);">
                <h2 class="section-title">More from <?php echo htmlspecialchars($single_product['category']); ?></h2>

                <?php
                // Fetch related products from same category
                $related_sql = "SELECT * FROM products WHERE category = '" . $conn->real_escape_string($single_product['category']) . "' AND product_id != " . $single_product['product_id'] . " LIMIT 3";
                $related_result = $conn->query($related_sql);
                ?>

                <div class="product-grid">
                    <?php
                    if ($related_result && $related_result->num_rows > 0) {
                        while ($related = $related_result->fetch_assoc()) {
                            ?>
                            <div class="product-card">
                                <img src="<?php echo htmlspecialchars($related['image_url']); ?>"
                                     alt="<?php echo htmlspecialchars($related['product_name']); ?>"
                                     class="product-image"
                                     onerror="this.src='https://via.placeholder.com/280x250/222222/00FF00?text=<?php echo urlencode($related['product_name']); ?>'">
                                <div class="product-info">
                                    <div class="product-category"><?php echo htmlspecialchars($related['category']); ?></div>
                                    <h3 class="product-name"><?php echo htmlspecialchars($related['product_name']); ?></h3>
                                    <p class="product-price">$<?php echo number_format($related['price'], 2); ?></p>
                                    <a href="products.php?id=<?php echo $related['product_id']; ?>" class="btn btn-small">View Details</a>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p style="grid-column: 1 / -1; text-align: center; color: var(--text-gray);">No related products found.</p>';
                    }
                    ?>
                </div>
            </div>
        </section>

    <?php else: ?>
        <!-- ============================================
             ALL PRODUCTS LISTING VIEW
             ============================================ -->
        <section class="hero" style="padding: var(--spacing-lg) 0;">
            <div class="hero-content">
                <h1>Our Products</h1>
                <p>Explore the complete range of Razer gaming gear</p>
            </div>
        </section>

        <section class="container">
            <!-- Category Filter -->
            <div style="text-align: center; margin-bottom: var(--spacing-lg);">
                <h3 style="margin-bottom: var(--spacing-md); color: var(--razer-green);">Filter by Category</h3>

                <div class="btn-group">
                    <a href="products.php?category=all"
                       class="btn <?php echo $category_filter === 'all' ? '' : 'btn-secondary'; ?>">
                        All Products
                    </a>

                    <?php
                    if ($categories_result && $categories_result->num_rows > 0) {
                        while ($cat = $categories_result->fetch_assoc()) {
                            $active = ($category_filter === $cat['category']) ? '' : 'btn-secondary';
                            ?>
                            <a href="products.php?category=<?php echo urlencode($cat['category']); ?>"
                               class="btn <?php echo $active; ?>">
                                <?php echo htmlspecialchars($cat['category']); ?>
                            </a>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="product-grid">
                <?php
                if ($products_result && $products_result->num_rows > 0) {
                    while ($product = $products_result->fetch_assoc()) {
                        ?>
                        <div class="product-card">
                            <!-- Product Image (Large) -->
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                                 alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                 class="product-image"
                                 onerror="this.src='https://via.placeholder.com/280x250/222222/00FF00?text=<?php echo urlencode($product['product_name']); ?>'">

                            <!-- Product Information -->
                            <div class="product-info">
                                <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>

                                <h3 class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></h3>

                                <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>

                                <p class="product-description">
                                    <?php echo htmlspecialchars(substr($product['description'], 0, 120)) . '...'; ?>
                                </p>

                                <!-- Stock Status -->
                                <p style="font-size: 0.9rem; margin-top: var(--spacing-xs);">
                                    <?php
                                    if ($product['stock_quantity'] > 0) {
                                        echo '<span style="color: var(--razer-green);">✓ In Stock</span>';
                                    } else {
                                        echo '<span style="color: #ff6666;">✗ Out of Stock</span>';
                                    }
                                    ?>
                                </p>

                                <a href="products.php?id=<?php echo $product['product_id']; ?>"
                                   class="btn btn-small"
                                   style="margin-top: var(--spacing-sm); display: block; text-align: center;">
                                    View Full Details
                                </a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p style="grid-column: 1 / -1; text-align: center; color: var(--text-gray); font-size: 1.2rem;">No products found in this category.</p>';
                }
                ?>
            </div>
        </section>
    <?php endif; ?>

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

    <!-- Responsive styling for product detail view -->
    <style>
        @media (max-width: 768px) {
            section > div[style*="grid-template-columns: 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</body>
</html>
<?php
// Close database connection
$conn->close();
?>
