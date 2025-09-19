<?php
session_start();
include('config.php');

// Handle teacher form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $qualification = $_POST['qualification'];

    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo = $_FILES['photo']['name'];
        $target_dir = "upload/";
        $target_file = $target_dir . basename($photo);
        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_file_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($image_file_type, $allowed_file_types)) {
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                $sql = "INSERT INTO teacher_db (name, qualification, photo) VALUES ('$name', '$qualification', '$photo')";
                if ($conn->query($sql) === TRUE) {
                    echo "<div class='success-msg'>Teacher added successfully!</div>";
                } else {
                    echo "<div class='error-msg'>Error: " . $conn->error . "</div>";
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Teacher</title>
    <link rel="stylesheet" href="stylesadmin.css">
    <style>
        .back-to-dashboard {
            background-color:rgb(219, 172, 52);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            display: inline-block;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }

        .back-to-dashboard:hover {
            background-color:rgb(185, 156, 41);
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="images/byte.png" alt="Logo" class="logo-top" />
        <div class="form-container">
            <h2>Add Teacher</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Teacher Name" required><br>
                <input type="text" name="qualification" placeholder="Teacher Qualification" required><br>
                <input type="file" name="photo" required><br>
                <button type="submit">Add Teacher</button>
            </form>

            <!-- Back to Dashboard Button -->
            <a href="admin_dashboard.php" class="back-to-dashboard">Back to Admin Dashboard</a>
        </div>
    </div>
</body>
</html>
