<?php 
// login.php

// 1. Includes database connection and starts the session
// This is necessary to check for and display session-based errors.
include 'includes/db_connect.php'; 
include 'includes/head.php'; 

// 2. Generates the HTML header and starts the body tag.
// The 'auth-page' class applies the background image defined in style.css.
generate_head('Login - EdTech', 'auth-page'); 
?>

<main class="form-container">
    <h2>Welcome Back!</h2>
    
    <p class="quote-form-header">"Find Your Intellectual Flame."</p>
    
    <?php 
        // 3. PHP Logic to display a login error message from the session
        if (isset($_SESSION['login_error'])) {
            echo '<p class="error-message">' . htmlspecialchars($_SESSION['login_error']) . '</p>';
            // Clear the error message after displaying it
            unset($_SESSION['login_error']); 
        }
    ?>
    
    <form action="login_process.php" method="POST">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" name="login">Login</button>
    </form>
    
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</main>

<?php 
// 4. Includes the reusable footer and closes the body/html tags
include 'includes/footer.php'; 
?>