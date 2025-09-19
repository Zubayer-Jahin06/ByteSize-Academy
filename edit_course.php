<?php
session_start();
include('config.php');

// Get course ID from URL
$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($course_id <= 0) {
    die("Invalid course ID.");
}

// Fetch existing course details
$course_query = "SELECT * FROM courses WHERE id = $course_id";
$courses = $conn->query($course_query);
$course = $courses->fetch_assoc();
if (!$course) {
    die("Course not found.");
}

// Fetch teachers
$teachers = $conn->query("SELECT * FROM teacher_db");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = $_POST['course_name'];
    $course_details = $_POST['course_details'];
    $teacher_id = $_POST['teacher_id'];
    $price = $_POST['price'];

    $course_photo = $course['course_photo'];
    $course_video = $course['course_video'];
    $course_video2 = $course['course_video2'];
    $course_pdf = $course['course_pdf'];
    $course_pdf2 = $course['course_pdf2'];
    $course_assignment = $course['course_assignment'];
    $course_assignment2 = $course['course_assignment2'];

    $upload_dir = "upload/courses/";

    // Photo upload
    if (!empty($_FILES['course_photo']['name'])) {
        $photo_name = basename($_FILES['course_photo']['name']);
        $photo_path = $upload_dir . $photo_name;
        if (move_uploaded_file($_FILES['course_photo']['tmp_name'], $photo_path)) {
            $course_photo = $photo_name;
        }
    }

    // Video uploads
    if (!empty($_FILES['course_video']['name'][0])) {
        $video_files = [];
        foreach ($_FILES['course_video']['name'] as $k => $vname) {
            $vpath = $upload_dir . basename($vname);
            if (move_uploaded_file($_FILES['course_video']['tmp_name'][$k], $vpath)) {
                $video_files[] = basename($vname);
            }
        }
        $course_video = implode(',', $video_files);
    }

    if (!empty($_FILES['course_video2']['name'][0])) {
        $video_files2 = [];
        foreach ($_FILES['course_video2']['name'] as $k => $vname) {
            $vpath = $upload_dir . basename($vname);
            if (move_uploaded_file($_FILES['course_video2']['tmp_name'][$k], $vpath)) {
                $video_files2[] = basename($vname);
            }
        }
        $course_video2 = implode(',', $video_files2);
    }

    // PDF uploads
    if (!empty($_FILES['course_pdf']['name'])) {
        $pdf_name = basename($_FILES['course_pdf']['name']);
        $pdf_path = $upload_dir . $pdf_name;
        if (move_uploaded_file($_FILES['course_pdf']['tmp_name'], $pdf_path)) {
            $course_pdf = $pdf_name;
        }
    }

    if (!empty($_FILES['course_pdf2']['name'])) {
        $pdf_name2 = basename($_FILES['course_pdf2']['name']);
        $pdf_path2 = $upload_dir . $pdf_name2;
        if (move_uploaded_file($_FILES['course_pdf2']['tmp_name'], $pdf_path2)) {
            $course_pdf2 = $pdf_name2;
        }
    }

    // Assignment uploads
    if (!empty($_FILES['course_assignment']['name'])) {
        $assign_name = basename($_FILES['course_assignment']['name']);
        $assign_path = $upload_dir . $assign_name;
        if (move_uploaded_file($_FILES['course_assignment']['tmp_name'], $assign_path)) {
            $course_assignment = $assign_name;
        }
    }

    if (!empty($_FILES['course_assignment2']['name'])) {
        $assign_name2 = basename($_FILES['course_assignment2']['name']);
        $assign_path2 = $upload_dir . $assign_name2;
        if (move_uploaded_file($_FILES['course_assignment2']['tmp_name'], $assign_path2)) {
            $course_assignment2 = $assign_name2;
        }
    }

    // Update DB
    $sql = "UPDATE courses SET 
        course_name='$course_name',
        course_details='$course_details',
        course_photo='$course_photo',
        course_video='$course_video',
        course_video2='$course_video2',
        course_pdf='$course_pdf',
        course_pdf2='$course_pdf2',
        course_assignment='$course_assignment',
        course_assignment2='$course_assignment2',
        teacher_id='$teacher_id',
        price='$price'
        WHERE id=$course_id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!-- HTML Form -->

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesedit.css">
    <title>Edit Course</title>
    
    <title>Edit Course</title>
</head>
<body>
    <h2>Edit Course</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Course Name:</label>
        <input type="text" name="course_name" value="<?= $course['course_name'] ?>" required><br>

        <label>Course Details:</label>
        <textarea name="course_details" required><?= $course['course_details'] ?></textarea><br>

        <label>Current Photo:</label><br>
        <img src="upload/courses/<?= $course['course_photo'] ?>" width="120"><br>
        <input type="file" name="course_photo"><br>

        <label>Videos:</label>
        <?= $course['course_video'] ?><br>
        <input type="file" name="course_video[]" multiple><br>

        <label>Second Videos:</label>
        <?= $course['course_video2'] ?><br>
        <input type="file" name="course_video2[]" multiple><br>

        <label>PDF:</label>
        <?= $course['course_pdf'] ?><br>
        <input type="file" name="course_pdf"><br>

        <label>Second PDF:</label>
        <?= $course['course_pdf2'] ?><br>
        <input type="file" name="course_pdf2"><br>

        <label>Assignment:</label>
        <?= $course['course_assignment'] ?><br>
        <input type="file" name="course_assignment"><br>

        <label>Second Assignment:</label>
        <?= $course['course_assignment2'] ?><br>
        <input type="file" name="course_assignment2"><br>

        <label>Teacher:</label>
        <select name="teacher_id" required>
            <option value="">Select</option>
            <?php while($t = $teachers->fetch_assoc()): ?>
                <option value="<?= $t['id'] ?>" <?= $t['id'] == $course['teacher_id'] ? 'selected' : '' ?>>
                    <?= $t['name'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        <label>Price:</label>
        <input type="number" name="price" value="<?= $course['price'] ?>" required><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
