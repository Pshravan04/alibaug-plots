<?php
ob_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate
    $name  = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));

    if (empty($name) || empty($email) || empty($phone)) {
        exit("⚠️ All fields are required and email must be valid.");
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'rock83694@gmail.com';           // Your Gmail
        $mail->Password   = 'eigvmkokcvihyboz';              // App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender and Recipients
        $mail->setFrom('rock83694@gmail.com', 'Website Lead');

        // Add all recipients
        $mail->addAddress('tgmmayur@gmail.com');
        $mail->addAddress('thegrowthmonks@gmail.com');
        $mail->addAddress('salesconnect.teambb@gmail.com');

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'New Lead - Hiranandani Alibaug Sands';
        $mail->Body    = "
            <h2>New Website Enquiry</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Source:</strong> alibaugsandsofficial.com</p>
        ";

        $mail->AltBody = "New Enquiry:\nName: $name\nEmail: $email\nPhone: $phone";

        $mail->send();

        // Redirect on success
        header("Location: thankyou.html");
        exit();

    } catch (Exception $e) {
        echo "❌ Email sending failed: {$mail->ErrorInfo}";
    }

} else {
    echo "⚠️ Invalid request: Form must be submitted via POST.";
}
