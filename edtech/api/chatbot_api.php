<?php
// api/chatbot_api.php
// Handles requests from the front-end chatbot

header('Content-Type: application/json');

// 1. Get the JSON payload from the JavaScript request body
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if ($data === null && $json_data !== "") {
    // If decoding fails, output an error for debugging (REMOVE LATER)
    $response = ['suggestion' => 'Error: Invalid JSON format received by API.'];
    echo json_encode($response);
    exit;
}

$user_message = isset($data['message']) ? strtolower($data['message']) : '';

$response = [
    'suggestion' => "I didn't quite catch that. Try asking about a specific skill, like 'data science' or 'web development'."
];

// 2. Simple Keyword Matching Logic
if (strpos($user_message, 'data') !== false || strpos($user_message, 'python') !== false || strpos($user_message, 'analysis') !== false) {
    $response['suggestion'] = "Our most popular option is the **Data Science with Python** course. It's the perfect path to advanced analysis.";
} 
else if (strpos($user_message, 'web') !== false || strpos($user_message, 'coding') !== false || strpos($user_message, 'html') !== false) {
    $response['suggestion'] = "The **Web Development Bootcamp** will take you from zero to expert in front-end and back-end coding.";
} 
else if (strpos($user_message, 'design') !== false || strpos($user_message, 'ui') !== false || strpos($user_message, 'ux') !== false) {
    $response['suggestion'] = "Looking to create beautiful apps? Check out our **Mobile App Design (UX/UI)** course.";
}
else if (strpos($user_message, 'hello') !== false || strpos($user_message, 'hi') !== false) {
    $response['suggestion'] = "Hello there! I'm Edifyre's Course Helper. What are you hoping to learn today?";
}

// 3. Send the JSON response back to the JavaScript
echo json_encode($response);
?>