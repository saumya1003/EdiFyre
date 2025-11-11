<?php
// index.php
include 'includes/db_connect.php'; 
include 'includes/head.php'; 

generate_head('Home | EdiFyre'); 

// --- Course Data (Ideally fetched from a 'courses' MySQL table) ---
$courses = [
    ['title' => 'Web Development Bootcamp', 'desc' => 'Master HTML, CSS, JavaScript, and a back-end framework.', 'image' => 'web-dev-bootcamp.jpg'],
    ['title' => 'Data Science with Python', 'desc' => 'Learn data analysis, visualization, and machine learning using Python.', 'image' => 'data-science.jpg'],
    ['title' => 'Mobile App Design (UX/UI)', 'desc' => 'Design intuitive and engaging user interfaces for iOS and Android.', 'image' => 'ui-ux-design.jpg'],
];
?>

<main>
    <section class="hero">
        <h1>Where Learning Catches Fire.</h1>
        <p>We don't just teach you skills; we awaken the passionate professional within.To be edified is to be transformed. 
            The fire is the action, the discipline, the commitment to change.</p>
    </section>

    <section class="course-listing">
        <h2>Popular Courses</h2>
        <div class="course-container">
            <?php foreach ($courses as $course): ?>
                <div class="course-card">
                    <img src="assests/images/<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
                    <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                    <p><?php echo htmlspecialchars($course['desc']); ?></p>
                    <a href="course_details.php?name=<?php echo urlencode($course['title']); ?>" class="btn">View Course</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    
    <div id="chatbot-container">
        <button id="chatbot-toggle">🤖 Course Helper</button>
        <div id="chatbot-window" class="hidden">
            <div id="chat-messages">
                <p class="bot-message">Hello! Tell me what you want to learn, e.g., "I need a data science course."</p>
            </div>
            <input type="text" id="chat-input" placeholder="Type your interest...">
            <button id="chat-send">Send</button>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>