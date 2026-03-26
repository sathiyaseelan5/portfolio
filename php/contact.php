<?php
// contact.php
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

require_once 'config.php';

// Prepare variables and sanitize input
$name = isset($_POST['name']) ? trim(filter_var($_POST['name'], FILTER_SANITIZE_STRING)) : '';
$email = isset($_POST['email']) ? trim(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL)) : '';
$subject = isset($_POST['subject']) ? trim(filter_var($_POST['subject'], FILTER_SANITIZE_STRING)) : 'No Subject';
$message = isset($_POST['message']) ? trim(filter_var($_POST['message'], FILTER_SANITIZE_STRING)) : '';

// Validation
if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Please provide a valid email address.']);
    exit;
}

try {
    // Insert into DB securely using prepared statements
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message
    ]);

    // Send an email (Requires SMTP configuration on your local server like XAMPP)
    $to = "your.email@example.com"; // Replace with your receiving email address
    $headers = "From: " . $email . "\r\n" .
               "Reply-To: " . $email . "\r\n" .
               "X-Mailer: PHP/" . phpversion();

    // Since mail() often fails on localhost without setup, we wrap it
    $mail_sent = @mail($to, $subject, $message, $headers);

    echo json_encode([
        'status' => 'success', 
        'message' => 'Your message has been received! We will be in touch soon.',
        'mail_sent' => $mail_sent // For debugging
    ]);

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'A backend error occurred while saving the message.']);
}
?>
