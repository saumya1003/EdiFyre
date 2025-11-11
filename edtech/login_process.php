<?php
// login_process.php
include 'includes/db_connect.php'; 

if (isset($_POST['login'])) {
    
    $email = $_POST['email'];
    $password = $_POST['password']; 

    // Prepare statement to fetch user by email
    $stmt = $conn->prepare("SELECT id, full_name, password_hash FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $stored_hash = $user['password_hash'];

        // Verify the password
        if (password_verify($password, $stored_hash)) {
            
            // Success! Set session variables
            $_SESSION['loggedin'] = TRUE;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            
            header("Location: dashboard.php");
            exit();

        } else {
            // Invalid password
            $_SESSION['login_error'] = "Invalid email or password.";
            header("Location: login.html");
            exit();
        }
    } else {
        // No user found with that email
        $_SESSION['login_error'] = "Invalid email or password.";
        header("Location: login.html");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: login.html");
    exit();
}
?>