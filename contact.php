<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = isset($_POST["name"]) ? strip_tags(trim($_POST["name"])) : "Website visitor";
    $email = isset($_POST["email"]) ? filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL) : "";
    $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";
    $recipient = "contact@unipathbd.com";
    $subject = "Unipath website enquiry";
    $email_content = "Name: $name\nEmail: $email\n\nMessage:\n$message\n";
    $headers = "From: $name <$email>";
    if (mail($recipient, $subject, $email_content, $headers)) {
        http_response_code(200);
        echo "Thank you. Your message has been sent to Unipath.";
    } else {
        http_response_code(500);
        echo "Sorry, the message could not be sent. Please contact Unipath on WhatsApp: 01978922279.";
    }
} else {
    http_response_code(403);
    echo "Please submit the contact form or contact Unipath on WhatsApp: 01978922279.";
}
?>
