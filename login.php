<?php
/**
 * Login Page - Razer Website
 *
 * This page handles user authentication with:
 * - PHP form validation
 * - Password verification
 * - Session management
 * - Error handling
 *
 * @package RazerWebsite
 * @author WP1 Final Project
 */

// Start session
session_start();

// Include required files
require_once 'php/db_connect.php';
require_once 'php/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

// Initialize variables
$error = '';
$username = '';

// Process login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form data
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation flag
    $is_valid = true;

    // Validate username
    if (empty($username)) {
        $error = 'Username is required';
        $is_valid = false;
    } elseif (!validateUsername($username)) {
        $error = 'Invalid username format';
        $is_valid = false;
    }

    // Validate password
    if ($is_valid && empty($password)) {
        $error = 'Password is required';
        $is_valid = false;
    } elseif ($is_valid && !validatePassword($password)) {
        $error = 'Password must be at least 6 characters';
        $is_valid = false;
    }

    // If validation passed, check credentials
    if ($is_valid) {
        // Prepare SQL statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT user_id, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if user exists
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Password is correct - create session
                loginUser($user['user_id'], $user['username']);

                // Check for redirect URL
                if (isset($_SESSION['redirect_after_login'])) {
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header('Location: ' . $redirect);
                } else {
                    // Default redirect to homepage
                    header('Location: index.php');
                }
                exit();
            } else {
                $error = 'Invalid username or password';
            }
        } else {
            $error = 'Invalid username or password';
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login to your Razer account to access exclusive features and content.">
    <title>Login - Razer</title>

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
                <li><a href="login.php" class="active">Login</a></li>
                <li><a href="signup.php">Sign Up</a></li>
            </ul>
        </nav>
    </header>

    <!-- ============================================
         LOGIN FORM SECTION
         ============================================ -->
    <section class="container" style="min-height: 70vh; display: flex; align-items: center; justify-content: center;">
        <div class="form-container">
            <h2 class="text-center" style="color: var(--razer-green); margin-bottom: var(--spacing-md);">
                Login to Your Account
            </h2>

            <p class="text-center" style="color: var(--text-gray); margin-bottom: var(--spacing-lg);">
                Welcome back! Please enter your credentials to continue.
            </p>

            <!-- Display Error Message -->
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Login Form with PHP Validation -->
            <form method="POST" action="login.php" data-validate="true">
                <!-- Username Field -->
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?php echo htmlspecialchars($username); ?>"
                        placeholder="Enter your username"
                        required
                        autocomplete="username"
                    >
                    <small style="color: var(--text-gray); display: block; margin-top: 5px;">
                        3-50 characters, alphanumeric and underscores only
                    </small>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        autocomplete="current-password"
                    >
                    <small style="color: var(--text-gray); display: block; margin-top: 5px;">
                        Minimum 6 characters
                    </small>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn" style="width: 100%; margin-top: var(--spacing-md);">
                    Login
                </button>
            </form>

            <!-- Additional Links -->
            <div style="margin-top: var(--spacing-md); text-align: center;">
                <p style="color: var(--text-gray);">
                    Don't have an account?
                    <a href="signup.php" style="color: var(--razer-green); font-weight: bold;">Sign Up Here</a>
                </p>
            </div>

            <!-- Demo Credentials Info -->
            <div style="margin-top: var(--spacing-lg); padding: var(--spacing-md); background-color: rgba(0, 255, 0, 0.05); border-radius: 8px; border: 1px solid var(--razer-green);">
                <h4 style="color: var(--razer-green); margin-bottom: var(--spacing-xs);">Demo Credentials</h4>
                <p style="color: var(--text-gray); margin-bottom: 5px;">
                    <strong>Admin Account:</strong><br>
                    Username: <code style="color: var(--razer-green);">admin</code><br>
                    Password: <code style="color: var(--razer-green);">admin123</code>
                </p>
                <p style="color: var(--text-gray); font-size: 0.85rem; margin-top: var(--spacing-xs);">
                    Note: This is a demonstration project. In production, change default credentials.
                </p>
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
<?php
// Close database connection
$conn->close();
?>
