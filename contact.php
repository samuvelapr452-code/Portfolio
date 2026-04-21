<?php
$errors = [];
$myemail = 'you@yoursite.com';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize inputs
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validation
    if (!$name || !$email || !$subject || !$message) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    // If no errors → send mail
    if (empty($errors)) {

        $to = $myemail;
        $email_subject = htmlspecialchars($subject);

        $email_body = "Name: $name\n";
        $email_body .= "Email: $email\n";
        $email_body .= "Subject: $subject\n\n";
        $email_body .= "Message:\n$message\n";

        $headers = "From: $myemail\r\n";
        $headers .= "Reply-To: $email\r\n";

        if (mail($to, $email_subject, $email_body, $headers)) {
            echo "Message sent successfully!";
        } else {
            echo "Failed to send message.";
        }

    } else {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    }
}
?>