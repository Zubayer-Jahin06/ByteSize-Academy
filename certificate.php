<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$score = isset($_GET['score']) ? (int)$_GET['score'] : 0;

// Get user and course name
$user_query = $conn->query("SELECT name, email FROM users WHERE id = $user_id");
$user = $user_query->fetch_assoc();

$course_query = $conn->query("SELECT course_name FROM courses WHERE id = $course_id");
$course = $course_query->fetch_assoc();

$percentage = ($score / 5) * 100;

// Manually include PHPMailer files with correct paths
require 'PHPMailer-PHPMailer-19debc7/src/PHPMailer.php';
require 'PHPMailer-PHPMailer-19debc7/src/SMTP.php';
require 'PHPMailer-PHPMailer-19debc7/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Send email with PHPMailer
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP(); // Use SMTP
    $mail->Host = 'smtp.gmail.com';  // Set the SMTP server
    $mail->SMTPAuth = true;
    $mail->Username = 'jahinzubayer5@gmail.com';      // Your Gmail email
    $mail->Password = 'mgnx ejqy wlfk nnhq';           // App password (Generate an app-specific password for security)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587; // TCP port to connect to

    // Sender and receiver settings
    $mail->setFrom('jahinzubayer5@gmail.com', 'ByteSize Academy');
    $mail->addAddress($user['email'], $user['name']); // Add recipient (user's email)

  
    // Email content
    $mail->isHTML(true);
    $mail->Subject = 'Congratulations on Completing Your Course!';
    $mail->Body = "
    <h2>Dear {$user['name']},</h2>
    <p>Congratulations on completing the course <strong>{$course['course_name']}</strong> with a score of <strong>{$percentage}%</strong>!</p>
    <p>Attached is your certificate. We are proud to have you as a learner at ByteSize Academy.</p>
    <p>Best regards,<br>ByteSize Academy</p>";



    // Send the email
    $mail->send();
    echo "<div class='success-msg' style='text-align:center; font-family:sans-serif; color:green; margin-top:30px;'>Certificate sent to <strong>{$user['email']}</strong>.</div>";
} catch (Exception $e) {
    echo "<div class='error-msg' style='text-align:center; font-family:sans-serif; color:red; margin-top:30px;'>Mailer Error: {$mail->ErrorInfo}</div>";
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Certificate of Completion</title>
    <style>
        body {
    font-family: 'Georgia', serif;
    background-color: #f7f7f7;
    padding: 40px;
    text-align: center;
}

.certificate {
    border: 10px ; /* Green border for a professional look */
    padding: 30px;
  
    background-image: url('images/certificate.png'); /* Path to your background image */
    background-size: cover; /* Ensures the image covers the certificate */
    background-position: center center; /* Centers the image */
    width: 70%;
    margin: auto;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    border-radius: 15px;
    background-blend-mode: overlay; /* Makes sure the background image blends with the content */
}


.certificate h1 {
    font-size: 48px;
    font-weight: bold;
    margin-bottom: 10px;
    color:rgb(193, 139, 31); /* Green color for title */
}

.certificate h2 {
    font-size: 28px;
    margin-top: 5px;
    font-weight: 600;
    color: #333; /* Darker text color for contrast */
}

.certificate p {
    font-size: 20px;
    margin: 20px 0;
    color: #555; /* Light grey text for a subtle appearance */
}

.certificate h2:nth-child(3), .certificate h2:nth-child(5) {
    font-size: 26px;
    font-weight: bold;
    color: rgb(193, 139, 31); /* Green for score and course title */
}

.logo {
    width: 120px;
    margin-bottom: 30px;
}

.certificate-footer {
    margin-top: 40px;
    font-size: 18px;
    color: #777;
}

.certificate-footer p {
    margin-top: 5px;
    font-style: italic;
}

    </style>
</head>
<body>
    <div class="certificate">
        <img src="images/byte.png" alt="ByteSize Academy" class="logo">
        <h1>Certificate of Completion</h1>
        <h2><?= htmlspecialchars($course['course_name']) ?></h2>
        <p>This is to certify that</p>
        <h2><?= htmlspecialchars($user['name']) ?></h2>
        <p>has successfully completed the quiz with a score of</p>
        <h2> (<?= $percentage ?>%)</h2>
        <p>Issued by <strong>ByteSize Academy</strong></p>
    </div>
</body>
</html>
