<?php
// register.php

// 1. Includes database connection and starts the session
// Necessary for session management (e.g., storing success messages).
include 'includes/db_connect.php'; 
include 'includes/head.php';

// 2. Generates the HTML header and starts the body tag.
// The 'auth-page' class applies the background image defined in style.css.
generate_head('Register - EdiFyre', 'auth-page'); 
?>

<main class="form-container">
    <h2>Create an Account</h2>
    
    <p class="quote-form-header">"Start the Spark."</p>

    <?php 
        // Display registration success or failure messages if redirected
        if (isset($_SESSION['error'])) {
            echo '<p class="error-message">' . htmlspecialchars($_SESSION['error']) . '</p>';
            unset($_SESSION['error']); 
        }
    ?>

    <form action="register_process.php" method="POST">
        <div class="form-group">
            <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" name="register">Register</button>
    </form>
    
    <p>Already have an account? <a href="login.php">Login here</a></p>
</main>

<?php 
// 3. Includes the reusable footer and closes the body/html tags
include 'includes/footer.php'; 
?>