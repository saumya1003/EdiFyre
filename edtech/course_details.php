<?php
// course_details.php
include 'includes/db_connect.php'; 
include 'includes/head.php'; 

// Simple dynamic content based on URL parameter (e.g., ?name=...)
$course_name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : "Premium Course Title";
$course_price = 499.00; 

generate_head($course_name . ' | EdTech');
?>

<main>
    <section class="course-details" style="max-width: 800px; margin: 40px auto; padding: 20px; background: white; border-radius: 8px;">
        <h2 style="color: #007bff;"><?php echo $course_name; ?></h2>
        
        <p>This comprehensive course dives deep into modern techniques and advanced skills relevant to the <?php echo $course_name; ?> field.</p>
        
        <div class="pricing-box" style="background: #e9ecef; padding: 20px; border-radius: 6px; margin-top: 20px; text-align: center;">
            <h3>Price: $<?php echo number_format($course_price, 2); ?></h3>
            
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === TRUE): ?>
                
                <button id="enroll-button" class="btn" style="background: #28a745; color: white; padding: 12px 25px; border: none; border-radius: 4px; cursor: pointer; font-size: 18px; margin-top: 15px;">
                    Enroll Now (Payment Gateway Placeholder)
                </button>
                
                <form id="payment-form" action="payment_process.php" method="POST" style="display:none;">
                    <input type="hidden" name="course_name" value="<?php echo $course_name; ?>">
                    <input type="hidden" name="amount" value="<?php echo $course_price * 100; ?>"> 
                    <input type="hidden" name="stripeToken" id="stripeToken">
                </form>

            <?php else: ?>
                <p style="margin-top: 15px;">Please <a href="login.html">login</a> or <a href="register.html">register</a> to enroll in this course.</p>
            <?php endif; ?>
        </div>
    </section>
</main>
