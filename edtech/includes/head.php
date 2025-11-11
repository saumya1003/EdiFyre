<?php
// /includes/head.php

// CORRECTED LINE: Removed the extra comma after "EdTech Platform"
function generate_head($title = "EdiFyre", $body_class = "") {
    
    // Check login status for dynamic navigation
    $is_logged_in = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === TRUE;
    
    echo '<!DOCTYPE html>';
    echo '<html lang="en">';
    echo '<head>';
    echo '    <meta charset="UTF-8">';
    echo '    <meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '    <title>' . htmlspecialchars($title) . '</title>';
    echo '    <link rel="stylesheet" href="assests/css/style.css">';
    echo '</head>';
    
    // Applying the custom body class
    echo '<body class="' . htmlspecialchars($body_class) . '">'; 
    
    echo '<header>';
    echo '    <h1>EdiFyre</h1>';
    echo '    <nav>';
    echo '        <button id="theme-toggle" title="Switch Theme">🌙</button>';
    echo '        <a href="index.php">Home</a>';
    if ($is_logged_in) {
        echo '        <a href="dashboard.php">Dashboard</a>';
        echo '        <a href="logout.php">Logout</a>';
    } else {
        echo '        <a href="login.php">Login</a>';
        echo '        <a href="register.php">Register</a>';
    }
    echo '    </nav>';
    echo '</header>';
}
?>