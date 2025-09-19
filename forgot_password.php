<?php
session_start();
include('config.php');

// Manually include PHPMailer files with correct paths
require 'PHPMailer-PHPMailer-19debc7/src/PHPMailer.php';
require 'PHPMailer-PHPMailer-19debc7/src/SMTP.php';
require 'PHPMailer-PHPMailer-19debc7/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


// Handle the forgot password form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    // Check if the email exists in the database
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Store the email in session for later use
        $_SESSION['email'] = $email;

        // Generate OTP for resetting password
        $otp = rand(100000, 999999);
        $otp_timestamp = time();  // Get the current time for OTP expiry

        // Send OTP to the user's email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'jahinzubayer5@gmail.com';  // Your Gmail email
            $mail->Password = 'mgnx ejqy wlfk nnhq';  // Your Gmail app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('jahinzubayer5@gmail.com', 'Your Website');
            $mail->addAddress($email);  // Send OTP to the user's email

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset OTP';
            $mail->Body    = 'Your OTP to reset your password is: <b>' . $otp . '</b>';

            $mail->send();
            // Store OTP and timestamp in session
            $_SESSION['reset_otp'] = $otp;
            $_SESSION['reset_otp_timestamp'] = $otp_timestamp;

            header('Location: reset_password.php');  // Redirect to reset password page
            exit();
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "<div class='error-msg'>No user found with this email address!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Forgot Password</h2>
            <form method="POST">
                <input type="email" name="email" placeholder="Enter your email" required><br>
                <button type="submit">Request OTP</button>
            </form>
        </div>
    </div>
</body>
</html>
