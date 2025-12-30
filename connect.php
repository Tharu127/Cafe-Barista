<?php
/**
 * Contact Form Handler (Alternative)
 * Processes and validates contact form submissions for contactus table
 */

// Start session for flash messages
session_start();

// Include database configuration
require_once 'conf.php';

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Contact.php');
    exit();
}

// Initialize error array
$errors = [];

// Validate and sanitize input data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['mail']) ? trim($_POST['mail']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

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
        'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
        'mail' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
        'message' => htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
    ];
    header('Location: Contact.php');
    exit();
}

// Prepare SQL statement using prepared statements to prevent SQL injection
// CID is auto-increment, so we don't need to specify it
$sql = "INSERT INTO contactus (Name, Email, Message) VALUES (?, ?, ?)";

// Prepare the statement
$stmt = $con->prepare($sql);

if ($stmt === false) {
    error_log("Prepare failed: " . $con->error);
    $_SESSION['form_error'] = 'Database error occurred. Please try again later.';
    header('Location: Contact.php');
    exit();
}

// Bind parameters (s = string, s = string, s = string)
$stmt->bind_param("sss", $name, $email, $message);

// Execute the statement
if ($stmt->execute()) {
    // Success - set success message
    $_SESSION['form_success'] = 'Thank you for your message! Your contact information has been recorded successfully.';
    
    // Close statement
    $stmt->close();
    
    // Redirect back to contact page
    header('Location: Contact.php');
    exit();
} else {
    // Log the error for debugging (don't expose to user)
    error_log("Execute failed: " . $stmt->error);
    
    // Close statement
    $stmt->close();
    
    // Set generic error message
    $_SESSION['form_error'] = 'Sorry, there was an error processing your request. Please try again later.';
    header('Location: Contact.php');
    exit();
}

// Close database connection (handled by conf.php, but good practice)
$con->close();
?>