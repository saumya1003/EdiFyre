<?php
// dashboard.php
include 'includes/db_connect.php'; 
include 'includes/head.php'; 

// CRITICAL: Protection Check - If not logged in, redirect
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: login.html");
    exit;
}

generate_head('Dashboard | EdTech');
?>

<main>
    <section style="padding: 40px; text-align: center;">
        <h2>Welcome to Your Dashboard, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
        <p>This is your personalized space. Here you can view your progress and enrolled courses.</p>
        
        <div style="margin-top: 30px;">
            <h3>Your Enrolled Courses</h3>
            <p>You are currently enrolled in <strong>Web Development Bootcamp</strong>. (Placeholder)</p>
        </div>

        <a href="logout.php" style="display: inline-block; margin-top: 30px; padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 4px;">Logout</a>
    </section>
</main>

<?php include 'includes/footer.php'; ?>