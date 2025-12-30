<?php
// Start session to retrieve flash messages
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Cafe Barista</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="page-header">
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="About Us.html">About</a></li>
                <li><a href="menu.html">Menu</a></li>
                <li><a href="Contact.php">Contact</a></li>
            </ul>
        </nav>
        <h1>Contact Us</h1>
    </header>
    <section id="contact" class="section">
        <div class="container">
            <h2 class="section-title">Get in Touch</h2>
            <p class="new">If you have any questions or need assistance, please don't hesitate to contact us using the information below:</p>
            
            <?php
            // Display success message
            if (isset($_SESSION['form_success'])) {
                echo '<div class="form-message success-message" style="background-color: #d4edda; color: #155724; padding: 15px; margin: 20px 0; border: 1px solid #c3e6cb; border-radius: 5px;">';
                echo '<strong>Success!</strong> ' . htmlspecialchars($_SESSION['form_success'], ENT_QUOTES, 'UTF-8');
                echo '</div>';
                unset($_SESSION['form_success']);
            }
            
            // Display error message
            if (isset($_SESSION['form_error'])) {
                echo '<div class="form-message error-message" style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 20px 0; border: 1px solid #f5c6cb; border-radius: 5px;">';
                echo '<strong>Error!</strong> ' . htmlspecialchars($_SESSION['form_error'], ENT_QUOTES, 'UTF-8');
                echo '</div>';
                unset($_SESSION['form_error']);
            }
            
            // Display validation errors
            if (isset($_SESSION['form_errors']) && !empty($_SESSION['form_errors'])) {
                echo '<div class="form-message error-message" style="background-color: #f8d7da; color: #721c24; padding: 15px; margin: 20px 0; border: 1px solid #f5c6cb; border-radius: 5px;">';
                echo '<strong>Please correct the following errors:</strong><ul style="margin: 10px 0 0 20px;">';
                foreach ($_SESSION['form_errors'] as $error) {
                    echo '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
                }
                echo '</ul></div>';
                unset($_SESSION['form_errors']);
            }
            
            // Retrieve form data if validation failed (to repopulate form)
            $formData = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : ['name' => '', 'email' => '', 'message' => ''];
            if (isset($_SESSION['form_data'])) {
                unset($_SESSION['form_data']);
            }
            ?>
            
            <div class="contact-info">
                <p><strong>Address:</strong> 147/2 Niki Street, Cityville, State</p>
                <p><strong>Phone:</strong> (123) 456-7890</p>
                <p><strong>Email:</strong> <a href="mailto:info@cafebarista.com">info@cafebarista.com</a></p>
            </div>
            <div class="contact-form">
                <h3>Send Us a Message</h3>
                <form action="doInsert.php" method="POST">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="4" required><?php echo htmlspecialchars($formData['message'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                    
                    <input type="submit" value="Send Message">
                </form>
                <br>
                <form action="doInsert2.php" method="POST">
                    <input type="submit" value="Review Feedbacks">
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p><b>&copy; 2023 CAFE BARISTA. All rights reserved.</b></p>
    </footer>
</body>
</html>

