<?php
// Check if the form is submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and get form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));
    
    // Basic validation to ensure all fields are filled
    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        
        // Define the recipient email address
        $to = 'chaneqiim@gmail.com';  // Replace with your own email address
        
        // Set the email headers
        $headers = "From: " . $email . "\r\n" .
                   "Reply-To: " . $email . "\r\n" .
                   "Content-Type: text/plain; charset=UTF-8";
        
        // Create the email subject and body
        $email_subject = "New Contact Form Submission: " . $subject;
        $email_body = "You have received a new message from the contact form:\n\n" .
                      "Name: " . $name . "\n" .
                      "Email: " . $email . "\n" .
                      "Subject: " . $subject . "\n" .
                      "Message: " . $message . "\n";
        
        // Send the email using PHP's mail() function
        if (mail($to, $email_subject, $email_body, $headers)) {
            echo "Message sent successfully.";  // Success message
        } else {
            echo "Error sending message.";  // Error message
        }
    } else {
        // If validation fails, show this message
        echo "All fields are required!";
    }
}
?>
