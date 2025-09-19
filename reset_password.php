<?php
session_start();
include('config.php');

// Check if the OTP has expired (60 seconds timeout)
$current_time = time();
$otp_time = $_SESSION['reset_otp_timestamp'];  // Timestamp when OTP was generated
$otp_expiry_time = 60;  // OTP expires after 60 seconds

if (($current_time - $otp_time) > $otp_expiry_time) {
    echo "<div class='error-msg'>Your OTP has expired. Please request a new OTP.</div>";
    session_destroy();  // Destroy the session to prevent reuse of expired OTP
    exit();
}

// Handle password reset form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_otp = $_POST['otp'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

    // Check if the OTP entered is correct
    if ($entered_otp == $_SESSION['reset_otp']) {
        // OTP is valid, update the user's password in the database
        $email = $_SESSION['email'];  // Retrieve email from session
        $sql = "UPDATE users SET password='$new_password' WHERE email='$email'";

        // Debugging: Output SQL query to check if it's correct
        echo "SQL Query: " . $sql . "<br>";

        if ($conn->query($sql) === TRUE) {
            echo "<div class='success-msg'>Password reset successful! You can now log in.</div>";
            header('Location: login.php');
            exit();
        } else {
            // If there's an error with the query, print the error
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
    <title>Reset Password</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        // Set the time limit for OTP validity (60 seconds)
        var countdownTime = 60;
        var countdownTimer = setInterval(function() {
            if (countdownTime <= 0) {
                clearInterval(countdownTimer);
                document.getElementById('otp-timer').innerHTML = "OTP Expired!";
            } else {
                document.getElementById('otp-timer').innerHTML = "OTP expires in " + countdownTime + " seconds.";
            }
            countdownTime -= 1;
        }, 1000);
    </script>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Reset Password</h2>
            <form method="POST">
                <input type="text" name="otp" placeholder="Enter OTP" required><br>
                <input type="password" name="new_password" placeholder="Enter new password" required><br>
                <button type="submit">Reset Password</button>
            </form>

            <!-- Timer showing the countdown for OTP expiration -->
            <p id="otp-timer">OTP expires in 60 seconds.</p>
        </div>
    </div>
</body>
</html>
