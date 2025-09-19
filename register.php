<?php
session_start();
include('config.php');

// Manually include PHPMailer files with correct paths
require 'PHPMailer-PHPMailer-19debc7/src/PHPMailer.php';
require 'PHPMailer-PHPMailer-19debc7/src/SMTP.php';
require 'PHPMailer-PHPMailer-19debc7/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo = $_FILES['photo']['name'];
        $target_dir = "upload/";
        $target_file = $target_dir . basename($photo);
        // Check if the file is an image (basic validation)
        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_file_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($image_file_type, $allowed_file_types)) {
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                // Store user data in session before redirect
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $_SESSION['phone'] = $phone;
                $_SESSION['dob'] = $dob;
                $_SESSION['password'] = $password;
                $_SESSION['photo'] = $photo;

                // Generate OTP
                $otp = rand(100000, 999999);
                $otp_timestamp = time();  // Get the current time in seconds

                // Send OTP to user's email
                $mail = new PHPMailer(true);
                try {
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';  // Use Gmail's SMTP server
                    $mail->SMTPAuth = true;
                    $mail->Username = 'jahinzubayer5@gmail.com';  // Your Gmail email
                    $mail->Password = 'mgnx ejqy wlfk nnhq';  // Your Gmail app password (not your regular Gmail password)
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    // Recipients
                    $mail->setFrom('jahinzubayer5@gmail.com', 'Your Website');
                    $mail->addAddress($email);  // Send OTP to the user's email

                    // Content
                    $mail->isHTML(true);
                    $mail->Subject = 'Your OTP for Registration';
                    $mail->Body    = 'Your OTP for registration is: <b>' . $otp . '</b>';

                    // Send the email
                    $mail->send();
                    // Store OTP and timestamp in session for verification
                    $_SESSION['otp'] = $otp;
                    $_SESSION['otp_timestamp'] = $otp_timestamp;  // Store the time when OTP is generated
                    $_SESSION['otp_verified'] = false;  // Flag for OTP verification

                    // Redirect to OTP verification page
                    header('Location: verify_otp.php');
                    exit();
                } catch (Exception $e) {
                    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                }
            } else {
                echo "<div class='error-msg'>Error uploading photo.</div>";
            }
        } else {
            echo "<div class='error-msg'>Only image files (JPG, JPEG, PNG, GIF) are allowed.</div>";
        }
    } else {
        echo "<div class='error-msg'>No photo uploaded.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link rel="stylesheet" href="styleslogin.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  />
</head>
<body>
  <div class="wrapper">
    <img src="images/byte.png" alt="Logo" class="logo-top" />

    <div class="container">
      <div class="form-container">
        <h2>Register</h2>
        <form method="POST" enctype="multipart/form-data">
          <div class="input-group">
            <i class="fa fa-user"></i>
            <input type="text" name="name" placeholder="Full Name" required />
          </div>
          <div class="input-group">
            <i class="fa fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required />
          </div>
          <div class="input-group">
            <i class="fa fa-phone"></i>
            <input type="text" name="phone" placeholder="Phone Number" required />
          </div>
          <div class="input-group">
            <i class="fa fa-calendar"></i>
            <input type="date" name="dob" required />
          </div>
          <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required />
          </div>
          <div class="input-group">
            <i class="fa fa-image"></i>
            <input type="file" name="photo" required />
          </div>
          <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
      </div>
    </div>
  </div>
</body>
</html>

