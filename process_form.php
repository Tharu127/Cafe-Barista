<?php
/**
 * Customer Contact Form Handler
 * Processes and validates customer contact form submissions
 */

// Start session for flash messages
session_start();

// Include database configuration
require_once 'conf.php';

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit();
}

// Initialize error array
$errors = [];

// Validate and sanitize input data
$name = isset($_POST['usr']) ? trim($_POST['usr']) : '';
$email = isset($_POST['eml']) ? trim($_POST['eml']) : '';
$phone = isset($_POST['phn']) ? trim($_POST['phn']) : '';
$message = isset($_POST['comment']) ? trim($_POST['comment']) : '';

// Validate name
if (empty($name)) {
    $errors[] = 'Name is required.';
} elseif (strlen($name) < 2) {
    $errors[] = 'Name must be at least 2 characters long.';
} elseif (strlen($name) > 100) {
    $errors[] = 'Name must not exceed 100 characters.';
} elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $name)) {
    $errors[] = 'Name contains invalid characters.';
}

// Validate email
if (empty($email)) {
    $errors[] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
} elseif (strlen($email) > 255) {
    $errors[] = 'Email must not exceed 255 characters.';
}

// Validate phone (optional but if provided, should be valid)
if (!empty($phone)) {
    // Remove common phone number formatting characters
    $phone_clean = preg_replace('/[^0-9+()-]/', '', $phone);
    if (strlen($phone_clean) < 10 || strlen($phone_clean) > 15) {
        $errors[] = 'Please enter a valid phone number (10-15 digits).';
    }
    $phone = $phone_clean;
}

// Validate message
if (empty($message)) {
    $errors[] = 'Message is required.';
} elseif (strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters long.';
} elseif (strlen($message) > 1000) {
    $errors[] = 'Message must not exceed 1000 characters.';
}

// If there are validation errors, redirect back with error messages
if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_data'] = [
        'usr' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
        'eml' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
        'phn' => htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'),
        'comment' => htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
    ];
    header('Location: index.html');
    exit();
}

// Prepare SQL statement using prepared statements to prevent SQL injection
$sql = "INSERT INTO customer (name, email, phone, message) VALUES (?, ?, ?, ?)";

// Prepare the statement
$stmt = $con->prepare($sql);

if ($stmt === false) {
    error_log("Prepare failed: " . $con->error);
    $_SESSION['form_error'] = 'Database error occurred. Please try again later.';
    header('Location: index.html');
    exit();
}

// Bind parameters (s = string, s = string, s = string, s = string)
$stmt->bind_param("ssss", $name, $email, $phone, $message);

// Execute the statement
if ($stmt->execute()) {
    // Success - set success message
    $_SESSION['form_success'] = 'Thank you for contacting us! Your message has been sent successfully.';
    
    // Close statement
    $stmt->close();
    
    // Redirect back to index page
    header('Location: index.html');
    exit();
} else {
    // Log the error for debugging (don't expose to user)
    error_log("Execute failed: " . $stmt->error);
    
    // Close statement
    $stmt->close();
    
    // Set generic error message
    $_SESSION['form_error'] = 'Sorry, there was an error processing your request. Please try again later.';
    header('Location: index.html');
    exit();
}

// Close database connection (handled by conf.php, but good practice)
$con->close();
?>