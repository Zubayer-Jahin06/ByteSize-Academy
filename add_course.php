<?php
session_start();
include('config.php');

// Check if the user is logged in and is an admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Get teacher list from the database
$teacher_query = "SELECT * FROM teacher_db";
$teachers = $conn->query($teacher_query);

// Handle course form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_name = $_POST['course_name'];
    $course_details = $_POST['course_details'];
    $teacher_id = $_POST['teacher_id'];
    $price = $_POST['price']; // Capture the price

    // Handle photo upload
    if (isset($_FILES['course_photo']) && $_FILES['course_photo']['error'] == 0) {
        $course_photo = $_FILES['course_photo']['name'];
        $target_dir = "upload/courses/";
        $target_file = $target_dir . basename($course_photo);
        $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_file_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($image_file_type, $allowed_file_types)) {
            if (move_uploaded_file($_FILES['course_photo']['tmp_name'], $target_file)) {
                // Handle multiple video uploads
                $course_video = '';
                $course_video2 = '';

                if (isset($_FILES['course_video']) && $_FILES['course_video']['error'][0] == 0) {
                    $course_video = [];
                    foreach ($_FILES['course_video']['name'] as $key => $name) {
                        $file_tmp = $_FILES['course_video']['tmp_name'][$key];
                        $file_name = $_FILES['course_video']['name'][$key];
                        $file_target = $target_dir . basename($file_name);
                        move_uploaded_file($file_tmp, $file_target);
                        $course_video[] = $file_name;
                    }
                    $course_video = implode(',', $course_video); // Store as comma-separated string
                }

                // Handle second video upload
                if (isset($_FILES['course_video2']) && $_FILES['course_video2']['error'][0] == 0) {
                    $course_video2 = [];
                    foreach ($_FILES['course_video2']['name'] as $key => $name) {
                        $file_tmp = $_FILES['course_video2']['tmp_name'][$key];
                        $file_name = $_FILES['course_video2']['name'][$key];
                        $file_target = $target_dir . basename($file_name);
                        move_uploaded_file($file_tmp, $file_target);
                        $course_video2[] = $file_name;
                    }
                    $course_video2 = implode(',', $course_video2); // Store as comma-separated string
                }

                // Handle multiple PDFs
                $course_pdf = '';
                if (isset($_FILES['course_pdf']) && $_FILES['course_pdf']['error'][0] == 0) {
                    $course_pdf = [];
                    foreach ($_FILES['course_pdf']['name'] as $key => $name) {
                        $file_tmp = $_FILES['course_pdf']['tmp_name'][$key];
                        $file_name = $_FILES['course_pdf']['name'][$key];
                        $file_target = $target_dir . basename($file_name);
                        move_uploaded_file($file_tmp, $file_target);
                        $course_pdf[] = $file_name;
                    }
                    $course_pdf = implode(',', $course_pdf); // Store as comma-separated string
                }

                // Handle second PDF upload
                $course_pdf2 = '';
                if (isset($_FILES['course_pdf2']) && $_FILES['course_pdf2']['error'][0] == 0) {
                    $course_pdf2 = [];
                    foreach ($_FILES['course_pdf2']['name'] as $key => $name) {
                        $file_tmp = $_FILES['course_pdf2']['tmp_name'][$key];
                        $file_name = $_FILES['course_pdf2']['name'][$key];
                        $file_target = $target_dir . basename($file_name);
                        move_uploaded_file($file_tmp, $file_target);
                        $course_pdf2[] = $file_name;
                    }
                    $course_pdf2 = implode(',', $course_pdf2); // Store as comma-separated string
                }

                // Handle multiple assignments
                $course_assignment = '';
                if (isset($_FILES['course_assignment']) && $_FILES['course_assignment']['error'][0] == 0) {
                    $course_assignment = [];
                    foreach ($_FILES['course_assignment']['name'] as $key => $name) {
                        $file_tmp = $_FILES['course_assignment']['tmp_name'][$key];
                        $file_name = $_FILES['course_assignment']['name'][$key];
                        $file_target = $target_dir . basename($file_name);
                        move_uploaded_file($file_tmp, $file_target);
                        $course_assignment[] = $file_name;
                    }
                    $course_assignment = implode(',', $course_assignment); // Store as comma-separated string
                }

                // Handle second assignment upload
                $course_assignment2 = '';
                if (isset($_FILES['course_assignment2']) && $_FILES['course_assignment2']['error'][0] == 0) {
                    $course_assignment2 = [];
                    foreach ($_FILES['course_assignment2']['name'] as $key => $name) {
                        $file_tmp = $_FILES['course_assignment2']['tmp_name'][$key];
                        $file_name = $_FILES['course_assignment2']['name'][$key];
                        $file_target = $target_dir . basename($file_name);
                        move_uploaded_file($file_tmp, $file_target);
                        $course_assignment2[] = $file_name;
                    }
                    $course_assignment2 = implode(',', $course_assignment2); // Store as comma-separated string
                }

                // Insert course details into the database
                $sql = "INSERT INTO courses (course_name, course_details, course_photo, course_video, course_video2, course_pdf, course_pdf2, course_assignment, course_assignment2, teacher_id, price)
                        VALUES ('$course_name', '$course_details', '$course_photo', '$course_video', '$course_video2', '$course_pdf', '$course_pdf2', '$course_assignment', '$course_assignment2', '$teacher_id', '$price')";

                if ($conn->query($sql) === TRUE) {
                    echo "<div class='success-msg'>Course added successfully!</div>";
                } else {
                    echo "<div class='error-msg'>Error: " . $conn->error . "</div>";
                }
            } else {
                echo "<div class='error-msg'>Error uploading course photo.</div>";
            }
        } else {
            echo "<div class='error-msg'>Only image files (JPG, JPEG, PNG, GIF) are allowed for the course photo.</div>";
        }
    } else {
        echo "<div class='error-msg'>No course photo uploaded.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course</title>
    <link rel="stylesheet" href="stylesadmin.css">
</head>
<body>
    <div class="container">
        <img src="images/byte.png" alt="Logo" class="logo-top" />
        <div class="form-container">
            <h2>Add Course</h2>
            <form method="POST" enctype="multipart/form-data">
                <!-- Course Name -->
                <label for="course_name">Course Name:</label>
                <input type="text" id="course_name" name="course_name" placeholder="Enter the course name" required><br>
                
                <!-- Course Details -->
                <label for="course_details">Course Details:</label>
                <textarea id="course_details" name="course_details" placeholder="Enter course details" required></textarea><br>
                
                <!-- Course Photo -->
                <label for="course_photo">Course Photo (Image File - JPG, JPEG, PNG, GIF):</label>
                <input type="file" id="course_photo" name="course_photo" accept=".jpg,.jpeg,.png,.gif" required><br>

                <!-- Course Video -->
                <label for="course_video">Course Video (Multiple - MP4, AVI):</label>
                <input type="file" id="course_video" name="course_video[]" accept=".mp4,.avi" multiple><br>
                
                <!-- Second Video -->
                <label for="course_video2">Second Course Video (Multiple - MP4, AVI):</label>
                <input type="file" id="course_video2" name="course_video2[]" accept=".mp4,.avi" multiple><br>
                
                <!-- Course PDF -->
                <label for="course_pdf">Course PDF (Multiple - PDF):</label>
                <input type="file" id="course_pdf" name="course_pdf[]" accept=".pdf" multiple><br>

                <!-- Second PDF -->
                <label for="course_pdf2">Second Course PDF (Multiple - PDF):</label>
                <input type="file" id="course_pdf2" name="course_pdf2[]" accept=".pdf" multiple><br>
                
                <!-- Course Assignment -->
                <label for="course_assignment">Course Assignment (Multiple - DOCX, PDF):</label>
                <input type="file" id="course_assignment" name="course_assignment[]" accept=".pdf,.docx" multiple><br>

                <!-- Second Assignment -->
                <label for="course_assignment2">Second Course Assignment (Multiple - DOCX, PDF):</label>
                <input type="file" id="course_assignment2" name="course_assignment2[]" accept=".pdf,.docx" multiple><br>

                <!-- Teacher Selection -->
                <label for="teacher_id">Select Teacher:</label>
                <select id="teacher_id" name="teacher_id" required>
                    <option value="">Select Teacher</option>
                    <?php while($teacher = $teachers->fetch_assoc()): ?>
                        <option value="<?= $teacher['id'] ?>"><?= $teacher['name'] ?> (<?= $teacher['qualification'] ?>)</option>
                    <?php endwhile; ?>
                </select><br>

                <!-- Course Price -->
                <label for="price">Course Price:</label>
                <input type="number" id="price" name="price" placeholder="Enter course price" required><br>
                
                <button type="submit">Add Course</button>
            </form>
            <a href="admin_dashboard.php" class="back-to-dashboard">Back to Admin Dashboard</a>
        </div>
    </div>
</body>
</html>
