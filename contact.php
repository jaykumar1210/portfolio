<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); header('Allow: POST'); exit; }
foreach (['name','email','subject','message'] as $field) {
    if (!isset($_POST[$field]) || !is_string($_POST[$field])) { http_response_code(400); exit('Invalid form submission.'); }
}
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);
if (!$name || !$subject || !$message || !filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/', $email . $subject) ||
    strlen($name)>200 || strlen($subject)>200 || strlen($message)>10000) {
    http_response_code(422); exit('Please enter valid contact details and a message.');
}
$to = "1210jaypatel@gmail.com";
$from = getenv('CONTACT_FROM') ?: $to;
if (!filter_var($from,FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/',$from)) { http_response_code(500); exit('Mail configuration error.'); }
$headers = "From: $from\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";
$body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
if (mail($to, $subject, $body, $headers)) {
    echo "<script>alert('Message sent successfully!'); window.location.href='index.html#contact';</script>";
} else {
    http_response_code(502);
    echo "<script>alert('Message could not be sent. Please try again later.'); window.location.href='index.html#contact';</script>";
}
