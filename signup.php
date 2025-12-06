<?php
/**
 * Sign Up Page - Razer Website
 *
 * This page handles user registration with:
 * - Comprehensive PHP form validation
 * - Password hashing
 * - Duplicate checking
 * - Database insertion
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
$errors = array();
$success = '';
$form_data = array(
    'username' => '',
    'email' => '',
    'full_name' => ''
);

// Process signup form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form data
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $full_name = sanitizeInput($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Store form data for repopulation
    $form_data['username'] = $username;
    $form_data['email'] = $email;
    $form_data['full_name'] = $full_name;

    // Validation flag
    $is_valid = true;

    // Validate username
    if (empty($username)) {
        $errors[] = 'Username is required';
        $is_valid = false;
    } elseif (!validateUsername($username)) {
        $errors[] = 'Username must be 3-50 characters, alphanumeric and underscores only';
        $is_valid = false;
    } else {
        // Check if username already exists
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $errors[] = 'Username already exists. Please choose another one.';
            $is_valid = false;
        }
        $stmt->close();
    }

    // Validate email
    if (empty($email)) {
        $errors[] = 'Email is required';
        $is_valid = false;
    } elseif (!validateEmail($email)) {
        $errors[] = 'Invalid email format';
        $is_valid = false;
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $errors[] = 'Email already registered. Please use another email or login.';
            $is_valid = false;
        }
        $stmt->close();
    }

    // Validate full name
    if (empty($full_name)) {
        $errors[] = 'Full name is required';
        $is_valid = false;
    } elseif (strlen($full_name) < 3 || strlen($full_name) > 100) {
        $errors[] = 'Full name must be between 3 and 100 characters';
        $is_valid = false;
    }

    // Validate password
    if (empty($password)) {
        $errors[] = 'Password is required';
        $is_valid = false;
    } elseif (!validatePassword($password)) {
        $errors[] = 'Password must be at least 6 characters';
        $is_valid = false;
    }

    // Validate password confirmation
    if (empty($confirm_password)) {
        $errors[] = 'Please confirm your password';
        $is_valid = false;
    } elseif ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
        $is_valid = false;
    }

    // If all validations passed, create user account
    if ($is_valid) {
        // Hash password securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare SQL statement to insert new user
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);

        // Execute the statement
        if ($stmt->execute()) {
            // Registration successful
            $success = 'Account created successfully! You can now login.';

            // Auto-login the user
            $user_id = $stmt->insert_id;
            loginUser($user_id, $username);

            // Redirect to homepage after 2 seconds
            header('Refresh: 2; url=index.php');

            // Clear form data
            $form_data = array('username' => '', 'email' => '', 'full_name' => '');
        } else {
            $errors[] = 'Registration failed. Please try again later.';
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
    <meta name="description" content="Create a Razer account to unlock exclusive features and content.">
    <title>Sign Up - Razer</title>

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
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php" class="active">Sign Up</a></li>
            </ul>
        </nav>
    </header>

    <!-- ============================================
         SIGN UP FORM SECTION
         ============================================ -->
    <section class="container" style="min-height: 70vh; display: flex; align-items: center; justify-content: center; padding: var(--spacing-lg) 0;">
        <div class="form-container">
            <h2 class="text-center" style="color: var(--razer-green); margin-bottom: var(--spacing-md);">
                Create Your Account
            </h2>

            <p class="text-center" style="color: var(--text-gray); margin-bottom: var(--spacing-lg);">
                Join the Razer community and unlock exclusive features.
            </p>

            <!-- Display Success Message -->
            <?php if (!empty($success)): ?>
                <div class="success-message">
                    <strong>Success!</strong> <?php echo htmlspecialchars($success); ?>
                    <br><small>Redirecting to homepage...</small>
                </div>
            <?php endif; ?>

            <!-- Display Error Messages -->
            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin-top: var(--spacing-xs); margin-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Sign Up Form with PHP Validation -->
            <form method="POST" action="signup.php" data-validate="true">
                <!-- Username Field -->
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?php echo htmlspecialchars($form_data['username']); ?>"
                        placeholder="Choose a username"
                        required
                        autocomplete="username"
                    >
                    <small style="color: var(--text-gray); display: block; margin-top: 5px;">
                        3-50 characters, alphanumeric and underscores only
                    </small>
                </div>

                <!-- Email Field -->
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($form_data['email']); ?>"
                        placeholder="your.email@example.com"
                        required
                        autocomplete="email"
                    >
                    <small style="color: var(--text-gray); display: block; margin-top: 5px;">
                        We'll never share your email with anyone
                    </small>
                </div>

                <!-- Full Name Field -->
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="<?php echo htmlspecialchars($form_data['full_name']); ?>"
                        placeholder="John Doe"
                        required
                        autocomplete="name"
                    >
                    <small style="color: var(--text-gray); display: block; margin-top: 5px;">
                        3-100 characters
                    </small>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create a strong password"
                        required
                        autocomplete="new-password"
                    >
                    <small style="color: var(--text-gray); display: block; margin-top: 5px;">
                        Minimum 6 characters
                    </small>
                </div>

                <!-- Confirm Password Field -->
                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Re-enter your password"
                        required
                        autocomplete="new-password"
                    >
                    <small style="color: var(--text-gray); display: block; margin-top: 5px;">
                        Must match the password above
                    </small>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn" style="width: 100%; margin-top: var(--spacing-md);">
                    Create Account
                </button>
            </form>

            <!-- Additional Links -->
            <div style="margin-top: var(--spacing-md); text-align: center;">
                <p style="color: var(--text-gray);">
                    Already have an account?
                    <a href="login.php" style="color: var(--razer-green); font-weight: bold;">Login Here</a>
                </p>
            </div>

            <!-- Terms Notice -->
            <div style="margin-top: var(--spacing-lg); padding: var(--spacing-sm); background-color: rgba(255, 255, 255, 0.05); border-radius: 8px;">
                <p style="color: var(--text-gray); font-size: 0.85rem; text-align: center;">
                    By creating an account, you agree to our Terms of Service and Privacy Policy.
                    This is a demonstration project for educational purposes.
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
