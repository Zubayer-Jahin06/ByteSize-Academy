<?php
session_start();
include('config.php');

// Check if OTP is not yet verified and if OTP exists in the session
if (!isset($_SESSION['otp']) || isset($_SESSION['otp_verified']) && $_SESSION['otp_verified'] === true) {
    header('Location: login.php');
    exit();
}

// Check if the OTP has expired (60 seconds timeout)
$current_time = time();
$otp_time = $_SESSION['otp_timestamp'];  // Timestamp when OTP was generated
$otp_expiry_time = 60;  // OTP expires after 60 seconds

if (($current_time - $otp_time) > $otp_expiry_time) {
    echo "<div class='error-msg'>Your OTP has expired. Please request a new OTP.</div>";
    session_destroy();  // Destroy the session to prevent reuse of expired OTP
    exit();
}

// Make sure all the necessary session variables are available
if (!isset($_SESSION['name'], $_SESSION['phone'], $_SESSION['dob'], $_SESSION['password'], $_SESSION['photo'])) {
    echo "Missing user data in session. Please try again.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_otp = $_POST['otp'];

    // Verify the OTP entered by the user
    if ($entered_otp == $_SESSION['otp']) {
        // OTP is correct, mark as verified
        $_SESSION['otp_verified'] = true;

        // Get user data from session
        $name = $_SESSION['name'];
        $email = $_SESSION['email'];  // Email should have been stored in session
        $phone = $_SESSION['phone'];
        $dob = $_SESSION['dob'];
        $password = $_SESSION['password'];
        $photo = $_SESSION['photo'];  // Get photo name from session

        // Insert user data into the database
        $sql = "INSERT INTO users (name, email, phone, dob, password, photo) 
                VALUES ('$name', '$email', '$phone', '$dob', '$password', '$photo')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<div class='success-msg'>Registration successful! You can now log in.</div>";
            header('Location: login.php');
            exit();
        } else {
            echo "<div class='error-msg'>Error: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='error-msg'>Invalid OTP. Please try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Verify OTP</h2>
            <form method="POST">
                <input type="text" name="otp" placeholder="Enter OTP" required><br>
                <button type="submit">Verify OTP</button>
            </form>
        </div>
    </div>
</body>
</html>
