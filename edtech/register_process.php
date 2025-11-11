<?php
// register_process.php
include 'includes/db_connect.php'; 

if (isset($_POST['register'])) {
    
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password']; 

    // Hash the password for secure storage
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL statement (prevents SQL Injection)
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $fullname, $email, $password_hash);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Registration successful! Please log in.";
        header("Location: login.html");
        exit();
    } else {
        // Error handling (e.g., MySQL error 1062 is duplicate entry for UNIQUE fields like email)
        if ($conn->errno == 1062) {
             $_SESSION['error'] = "This email is already registered.";
        } else {
            $_SESSION['error'] = "Registration failed. Please try again.";
        }
        header("Location: register.html");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: register.html");
    exit();
}
?>