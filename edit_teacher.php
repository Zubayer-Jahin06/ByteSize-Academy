<?php
session_start();
include('config.php');

// Fetch teacher details
if (isset($_GET['id'])) {
    $teacher_id = $_GET['id'];
    $sql = "SELECT * FROM teacher_db WHERE id='$teacher_id'";
    $result = $conn->query($sql);
    $teacher = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $qualification = $_POST['qualification'];
    $photo = $teacher['photo']; // Use existing photo by default

    // Handle new photo upload if available
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $newPhoto = $_FILES['photo']['name'];
        $target_dir = "upload/";
        $target_file = $target_dir . basename($newPhoto);
        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_file_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($image_file_type, $allowed_file_types)) {
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
                $photo = $newPhoto; // Only update if upload succeeds
            } else {
                echo "<div class='error-msg'>Error uploading photo.</div>";
            }
        } else {
            echo "<div class='error-msg'>Only image files (JPG, JPEG, PNG, GIF) are allowed for the photo.</div>";
        }
    }

    // Update the teacher info (with new or old photo)
    $sql = "UPDATE teacher_db SET name='$name', qualification='$qualification', photo='$photo' WHERE id='$teacher_id'";
    if ($conn->query($sql) === TRUE) {
        header('Location: admin_dashboard.php');
        exit();
    } else {
        echo "<div class='error-msg'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Teacher</title>
    <link rel="stylesheet" href="stylesedit.css"> <!-- Correct path to your stylesheet -->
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
        <h2>Edit Teacher</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" value="<?= $teacher['name'] ?>" required><br>
            <input type="text" name="qualification" value="<?= $teacher['qualification'] ?>" required><br>
            <input type="file" name="photo"><br>
            <button type="submit">Update Teacher</button>
        </form>
        <a href="admin_dashboard.php" class="back-to-dashboard">Back to Admin Dashboard</a>
    </div>
</body>
</html>
