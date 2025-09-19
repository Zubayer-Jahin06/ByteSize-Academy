<?php
session_start();
include('config.php');

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = $_GET['course_id'];

// Fetch user details (phone number)
$user_query = "SELECT email, phone FROM users WHERE id = $user_id";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();
$user_email = $user['email'];
$user_phone = $user['phone']; // Get phone number

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Make sure that the phone and pin are passed in POST
    if (isset($_POST['phone']) && isset($_POST['pin'])) {
        $entered_phone = $_POST['phone'];
        $entered_pin = $_POST['pin'];

        // Validate phone number and PIN
        if ($entered_phone == $user_phone && $entered_pin == '1234') {
            // If the phone and PIN match, proceed to purchase the course
            $insert_query = "INSERT INTO user_courses (user_id, course_id) VALUES ($user_id, $course_id)";
            
            if ($conn->query($insert_query) === TRUE) {
                echo "<div class='success-msg'>Course purchased successfully!</div>";
                header('Location: index.php'); // Redirect back to the main page
                exit();
            } else {
                echo "<div class='error-msg'>Error purchasing course. Please try again.</div>";
            }
        } else {
            echo "<div class='error-msg'>Invalid phone number or PIN. Please try again.</div>";
        }
    } else {
        echo "<div class='error-msg'>Phone and PIN fields are required.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Purchase</title>
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: white;
            font-family: Arial, sans-serif;
            color: white;
            text-align: center;
            height: 100vh;
        }

        /* Logo at the top */
        .logo {
            margin-top: 50px;
            display: block;
            margin-left: auto;
            margin-right: auto;
            width: 150px;
            height: auto;
        }

        /* Form Box */
        .form-container {
            background-color:rgb(227, 47, 110); /* Pink box */
            padding: 30px;
            width: 350px;
            margin: 0 auto;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgb(255, 255, 255);
        }

        h2 {
            margin-bottom: 20px;
        }

        label {
            font-size: 16px;
            margin-bottom: 5px;
            display: inline-block;
            text-align: left;
            width: 100%;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            background-color: #e6e6e6;
        }

        button {
            background-color:rgb(144, 144, 144); /* Button color */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: rgb(126, 125, 125);
        }

        .error-msg {
            color: red;
            font-size: 14px;
            margin-top: 15px;
        }

        .success-msg {
            color: green;
            font-size: 14px;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <!-- Logo -->
    <img src="upload/bkash.png" alt="Logo" class="logo">

    <!-- Form Box -->
    <div class="form-container">
        <h2>Enter Your Phone Number and PIN</h2>
        <form method="POST">
            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" required><br>

            <label for="pin">PIN:</label>
            <input type="password" name="pin" required><br>

            <button type="submit">Verify and Purchase Course</button>
        </form>
    </div>

</body>
</html>
