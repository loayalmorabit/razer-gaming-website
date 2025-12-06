<?php
/**
 * Admin Panel - Razer Website
 *
 * This page provides CRUD operations for managing products:
 * - CREATE: Add new products
 * - READ: View all products
 * - UPDATE: Edit existing products
 * - DELETE: Remove products
 *
 * Changes sync to database and reflect on user-facing pages
 *
 * @package RazerWebsite
 * @author WP1 Final Project
 */

// Start session
session_start();

// Include required files
require_once 'php/db_connect.php';
require_once 'php/auth.php';

// Require admin access
requireAdmin();

// Initialize variables
$message = '';
$message_type = '';
$edit_product = null;

// ============================================
// HANDLE CRUD OPERATIONS
// ============================================

// DELETE Operation
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $product_id = intval($_GET['delete']);

    // Prepare and execute delete query
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        $message = 'Product deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error deleting product: ' . $conn->error;
        $message_type = 'error';
    }

    $stmt->close();
}

// EDIT - Load product for editing
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $product_id = intval($_GET['edit']);

    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $edit_product = $result->fetch_assoc();
    }

    $stmt->close();
}

// CREATE and UPDATE Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // Get and sanitize form data
    $product_name = sanitizeInput($_POST['product_name'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $description = sanitizeInput($_POST['description'] ?? '');
    $specifications = sanitizeInput($_POST['specifications'] ?? '');
    $image_url = sanitizeInput($_POST['image_url'] ?? '');
    $stock_quantity = intval($_POST['stock_quantity'] ?? 0);
    $featured = isset($_POST['featured']) ? 1 : 0;

    // Validation
    $errors = array();

    if (empty($product_name)) $errors[] = 'Product name is required';
    if (empty($category)) $errors[] = 'Category is required';
    if ($price <= 0) $errors[] = 'Price must be greater than 0';
    if (empty($description)) $errors[] = 'Description is required';

    if (empty($errors)) {
        if ($_POST['action'] === 'create') {
            // CREATE - Insert new product
            $stmt = $conn->prepare("INSERT INTO products (product_name, category, price, description, specifications, image_url, stock_quantity, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsssii", $product_name, $category, $price, $description, $specifications, $image_url, $stock_quantity, $featured);

            if ($stmt->execute()) {
                $message = 'Product created successfully!';
                $message_type = 'success';
            } else {
                $message = 'Error creating product: ' . $conn->error;
                $message_type = 'error';
            }

            $stmt->close();

        } elseif ($_POST['action'] === 'update' && isset($_POST['product_id'])) {
            // UPDATE - Edit existing product
            $product_id = intval($_POST['product_id']);

            $stmt = $conn->prepare("UPDATE products SET product_name = ?, category = ?, price = ?, description = ?, specifications = ?, image_url = ?, stock_quantity = ?, featured = ? WHERE product_id = ?");
            $stmt->bind_param("ssdsssiii", $product_name, $category, $price, $description, $specifications, $image_url, $stock_quantity, $featured, $product_id);

            if ($stmt->execute()) {
                $message = 'Product updated successfully!';
                $message_type = 'success';
                $edit_product = null; // Clear edit mode
            } else {
                $message = 'Error updating product: ' . $conn->error;
                $message_type = 'error';
            }

            $stmt->close();
        }
    } else {
        $message = implode('<br>', $errors);
        $message_type = 'error';
    }
}

// READ - Fetch all products
$products_sql = "SELECT * FROM products ORDER BY product_id DESC";
$products_result = $conn->query($products_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Razer</title>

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
                <li><a href="about.php">About</a></li>
                <li><a href="admin.php" class="active">Admin Panel</a></li>
                <li><a href="php/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
            </ul>
        </nav>
    </header>

    <!-- ============================================
         ADMIN PANEL CONTENT
         ============================================ -->
    <section class="container" style="padding-top: var(--spacing-lg);">
        <!-- Admin Header -->
        <div class="admin-header">
            <div>
                <h1 style="color: var(--razer-green); margin-bottom: 5px;">Admin Dashboard</h1>
                <p style="color: var(--text-gray);">Manage products and inventory</p>
            </div>
            <div class="admin-controls">
                <a href="index.php" class="btn btn-secondary">View Site</a>
                <button onclick="toggleProductForm(true)" class="btn">Add New Product</button>
            </div>
        </div>

        <!-- Display Messages -->
        <?php if (!empty($message)): ?>
            <div class="<?php echo $message_type === 'success' ? 'success-message' : 'error-message'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- ============================================
             PRODUCT FORM (CREATE/UPDATE)
             ============================================ -->
        <div id="productForm" style="<?php echo $edit_product ? 'display: block;' : 'display: none;'; ?> background-color: var(--razer-gray); padding: var(--spacing-lg); border-radius: 8px; margin-bottom: var(--spacing-lg);">
            <h2 style="color: var(--razer-green); margin-bottom: var(--spacing-md);">
                <?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?>
            </h2>

            <form method="POST" action="admin.php">
                <!-- Hidden fields -->
                <input type="hidden" name="action" value="<?php echo $edit_product ? 'update' : 'create'; ?>">
                <?php if ($edit_product): ?>
                    <input type="hidden" name="product_id" value="<?php echo $edit_product['product_id']; ?>">
                <?php endif; ?>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--spacing-md);">
                    <!-- Product Name -->
                    <div class="form-group">
                        <label for="product_name">Product Name *</label>
                        <input type="text" id="product_name" name="product_name"
                               value="<?php echo $edit_product ? htmlspecialchars($edit_product['product_name']) : ''; ?>"
                               required>
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Laptop" <?php echo ($edit_product && $edit_product['category'] === 'Laptop') ? 'selected' : ''; ?>>Laptop</option>
                            <option value="Mouse" <?php echo ($edit_product && $edit_product['category'] === 'Mouse') ? 'selected' : ''; ?>>Mouse</option>
                            <option value="Keyboard" <?php echo ($edit_product && $edit_product['category'] === 'Keyboard') ? 'selected' : ''; ?>>Keyboard</option>
                            <option value="Headset" <?php echo ($edit_product && $edit_product['category'] === 'Headset') ? 'selected' : ''; ?>>Headset</option>
                        </select>
                    </div>

                    <!-- Price -->
                    <div class="form-group">
                        <label for="price">Price (USD) *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0"
                               value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>"
                               required>
                    </div>

                    <!-- Stock Quantity -->
                    <div class="form-group">
                        <label for="stock_quantity">Stock Quantity *</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" min="0"
                               value="<?php echo $edit_product ? $edit_product['stock_quantity'] : '0'; ?>"
                               required>
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="4" required><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                </div>

                <!-- Specifications -->
                <div class="form-group">
                    <label for="specifications">Technical Specifications</label>
                    <textarea id="specifications" name="specifications" rows="4"><?php echo $edit_product ? htmlspecialchars($edit_product['specifications']) : ''; ?></textarea>
                </div>

                <!-- Image URL -->
                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="text" id="image_url" name="image_url"
                           value="<?php echo $edit_product ? htmlspecialchars($edit_product['image_url']) : ''; ?>"
                           placeholder="images/product.jpg">
                    <small style="color: var(--text-gray); display: block; margin-top: 5px;">
                        Example: images/blade15.jpg or full URL
                    </small>
                </div>

                <!-- Featured Checkbox -->
                <div class="form-group">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="featured" value="1"
                               <?php echo ($edit_product && $edit_product['featured']) ? 'checked' : ''; ?>
                               style="width: auto; margin-right: 10px;">
                        <span>Feature this product on homepage</span>
                    </label>
                </div>

                <!-- Form Buttons -->
                <div style="display: flex; gap: var(--spacing-sm); margin-top: var(--spacing-md);">
                    <button type="submit" class="btn">
                        <?php echo $edit_product ? 'Update Product' : 'Create Product'; ?>
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="toggleProductForm(false)">
                        Cancel
                    </button>
                </div>
            </form>
        </div>

        <!-- ============================================
             PRODUCTS TABLE (READ/DELETE)
             ============================================ -->
        <div class="data-table">
            <h2 style="color: var(--razer-green); padding: var(--spacing-md); margin: 0;">
                All Products (<?php echo $products_result ? $products_result->num_rows : 0; ?>)
            </h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($products_result && $products_result->num_rows > 0) {
                        while ($product = $products_result->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?php echo $product['product_id']; ?></td>
                                <td>
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                                         alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;"
                                         onerror="this.src='https://via.placeholder.com/60x60/222222/00FF00?text=No+Image'">
                                </td>
                                <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                <td style="color: var(--razer-green); font-weight: bold;">
                                    $<?php echo number_format($product['price'], 2); ?>
                                </td>
                                <td>
                                    <?php
                                    if ($product['stock_quantity'] > 0) {
                                        echo '<span style="color: var(--razer-green);">' . $product['stock_quantity'] . '</span>';
                                    } else {
                                        echo '<span style="color: #ff6666;">Out of Stock</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php echo $product['featured'] ? '<span style="color: var(--razer-green);">✓ Yes</span>' : '<span style="color: var(--text-gray);">No</span>'; ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="admin.php?edit=<?php echo $product['product_id']; ?>"
                                           class="btn btn-small btn-edit">
                                            Edit
                                        </a>
                                        <a href="admin.php?delete=<?php echo $product['product_id']; ?>"
                                           class="btn btn-small btn-delete"
                                           onclick="return confirmDelete('<?php echo htmlspecialchars($product['product_name']); ?>')">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--text-gray);">
                                No products found. Click "Add New Product" to get started.
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Statistics Section -->
        <div style="margin-top: var(--spacing-lg); display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-md);">
            <?php
            // Calculate statistics
            $total_products = $products_result ? $products_result->num_rows : 0;
            $total_value_sql = "SELECT SUM(price * stock_quantity) as total_value FROM products";
            $total_value_result = $conn->query($total_value_sql);
            $total_value = $total_value_result ? $total_value_result->fetch_assoc()['total_value'] : 0;

            $out_of_stock_sql = "SELECT COUNT(*) as count FROM products WHERE stock_quantity = 0";
            $out_of_stock_result = $conn->query($out_of_stock_sql);
            $out_of_stock = $out_of_stock_result ? $out_of_stock_result->fetch_assoc()['count'] : 0;

            $featured_sql = "SELECT COUNT(*) as count FROM products WHERE featured = 1";
            $featured_result = $conn->query($featured_sql);
            $featured_count = $featured_result ? $featured_result->fetch_assoc()['count'] : 0;
            ?>

            <div style="background-color: var(--razer-gray); padding: var(--spacing-md); border-radius: 8px; border-left: 4px solid var(--razer-green);">
                <h3 style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: 5px;">Total Products</h3>
                <p style="color: var(--razer-green); font-size: 2rem; font-weight: bold; margin: 0;"><?php echo $total_products; ?></p>
            </div>

            <div style="background-color: var(--razer-gray); padding: var(--spacing-md); border-radius: 8px; border-left: 4px solid var(--razer-green);">
                <h3 style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: 5px;">Inventory Value</h3>
                <p style="color: var(--razer-green); font-size: 2rem; font-weight: bold; margin: 0;">$<?php echo number_format($total_value, 2); ?></p>
            </div>

            <div style="background-color: var(--razer-gray); padding: var(--spacing-md); border-radius: 8px; border-left: 4px solid #ff6666;">
                <h3 style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: 5px;">Out of Stock</h3>
                <p style="color: #ff6666; font-size: 2rem; font-weight: bold; margin: 0;"><?php echo $out_of_stock; ?></p>
            </div>

            <div style="background-color: var(--razer-gray); padding: var(--spacing-md); border-radius: 8px; border-left: 4px solid var(--razer-green);">
                <h3 style="color: var(--text-gray); font-size: 0.9rem; margin-bottom: 5px;">Featured Products</h3>
                <p style="color: var(--razer-green); font-size: 2rem; font-weight: bold; margin: 0;"><?php echo $featured_count; ?></p>
            </div>
        </div>
    </section>

    <!-- ============================================
         FOOTER
         ============================================ -->
    <footer style="margin-top: var(--spacing-xl);">
        <div class="container">
            <div class="footer-bottom" style="padding: var(--spacing-md) 0;">
                <p>&copy; 2025 Razer Inc. All rights reserved. | Admin Panel | WP1 Final Project</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="js/script.js"></script>

    <!-- Responsive Table Styling -->
    <style>
        @media (max-width: 768px) {
            .data-table {
                overflow-x: auto;
            }

            .data-table table {
                min-width: 800px;
            }

            #productForm > form > div[style*="grid-template-columns"] {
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
