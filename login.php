<?php
session_start();
include('config.php');

$error_msg = '';  // To store error messages

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to check if the email exists in the admins table
    $sql = "SELECT * FROM admins WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // If user exists in the admins table, fetch user data
        $user = $result->fetch_assoc();
        
        // **Admin login** - No password hashing for admin
        if ($password == $user['password']) {
            // If the password matches, store user data in session
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['name'];

            // Redirect to admin dashboard
            header('Location: admin_dashboard.php');
            exit();
        } else {
            $error_msg = "Invalid password!";
        }
    } else {
        // Query to check if the email exists in the users table (for non-admin users)
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // If user exists in the users table, fetch user data
            $user = $result->fetch_assoc();
            
            // **User login** - Password hashing for regular users
            if (password_verify($password, $user['password'])) {
                // If the password is correct, store user data in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // Redirect to the user's home page or dashboard
                header('Location: index.php');
                exit();
            } else {
                $error_msg = "Invalid password!";
            }
        } else {
            $error_msg = "No user found with this email address!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - ByteSize Academy</title>
  <link rel="stylesheet" href="styleslogin.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body>
  <div class="wrapper">
    <!-- Logo on top -->
    <img src="images/byte.png" alt="Logo" class="logo-top" />

    <?php if ($error_msg): ?>
    <div class="error-container">
      <p class="error-msg"><?php echo $error_msg; ?></p>
    </div>
    <?php endif; ?>

    <div class="container">
      <div class="form-container">
        <h2>Login</h2>
        <form method="POST">
          <div class="input-group">
            <i class="fa fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required />
          </div>
          <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required />
          </div>
          <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register</a></p>
        <p><a href="forgot_password.php">Forgot Password?</a></p>
      </div>
    </div>
  </div>
</body>
</html>
