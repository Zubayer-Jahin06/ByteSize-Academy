<?php
session_start();
include('config.php');

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

if ($course_id === 0) {
    die("Invalid course ID.");
}

// Fetch course details
$course_query = "SELECT * FROM courses WHERE id = $course_id";
$course_result = $conn->query($course_query);

if (!$course_result || $course_result->num_rows === 0) {
    die("Course not found.");
}

$course = $course_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Dashboard - <?= $course['course_name'] ?></title>
    <link rel="stylesheet" href="styleshome.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* Basic styles for the dashboard */
        .content-card {
            background-color: #34495e;
            padding: 15px;
            border-radius: 8px;
            color: white;
            text-align: center;
            margin: 15px;
        }

        .content-card img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .content-card button {
            background-color: #1abc9c;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .content-card button:hover {
            background-color: #16a085;
        }

        #quizSection {
            text-align: center;
            margin-top: 50px;
        }

        #quizSection button {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #quizSection button:hover {
            background-color: #c0392b;
        }

        /* Adjusted iframe size for PDFs */
        iframe {
            max-width: 80%; /* Adjust width to 80% */
            height: 400px; /* Set height to 400px */
            margin: 0 auto; /* Center the iframe */
            display: block;
        }
    </style>
</head>
<body>
    <!-- Course Dashboard Header -->
    <div class="navbar">
        <img src="images/byte.png" alt="Logo" class="logo-top" />
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="my_courses.php">My Courses</a></li>
            </ul>
        </nav>
    </div>

    <!-- Course Information -->
    <div class="course-container" style="text-align: center; padding: 50px;">
        <h2>Course: <?= $course['course_name'] ?></h2>
        
        

        <!-- Course Contents (Videos, PDFs, Assignments) -->
        <div id="courseContentsContainer">
            <?php 
            // Check and display video content if exists
            if ($course['course_video']) {
                echo "<div class='content-card'>";
                echo "<h3>Course Video 1</h3>";
                echo "<video width='600' controls><source src='upload/courses/{$course['course_video']}' type='video/mp4'></video>";
                echo "</div>";
            } else {
                echo "<p>No videos available for this course.</p>";
            }

            // Check and display second video content if exists
            if ($course['course_video2']) {
                echo "<div class='content-card'>";
                echo "<h3>Course Video 2</h3>";
                echo "<video width='600' controls><source src='upload/courses/{$course['course_video2']}' type='video/mp4'></video>";
                echo "</div>";
            }

            // Check and display PDF content if exists
            if ($course['course_pdf']) {
                echo "<div class='content-card'>";
                echo "<h3>Course PDF</h3>";
                echo "<iframe src='upload/courses/{$course['course_pdf']}'></iframe>";
                echo "</div>";
            } else {
                echo "<p>No PDFs available for this course.</p>";
            }

            // Check and display second PDF content if exists
            if ($course['course_pdf2']) {
                echo "<div class='content-card'>";
                echo "<h3>Course PDF 2</h3>";
                echo "<iframe src='upload/courses/{$course['course_pdf2']}'></iframe>";
                echo "</div>";
            }

            // Check and display assignment content if exists
            if ($course['course_assignment']) {
                echo "<div class='content-card'>";
                echo "<h3>Course Assignment</h3>";
                echo "<p><a href='upload/courses/{$course['course_assignment']}' download>Download Assignment</a></p>";
                echo "</div>";
            } else {
                echo "<p>No assignments available for this course.</p>";
            }

            // Check and display second assignment content if exists
            if ($course['course_assignment2']) {
                echo "<div class='content-card'>";
                echo "<h3>Course Assignment 2</h3>";
                echo "<p><a href='upload/courses/{$course['course_assignment2']}' download>Download Assignment 2</a></p>";
                echo "</div>";
            }
            ?>
        </div>

        <!-- Give Quiz Button -->
        <div id="quizSection">
            <a href="quiz.php?course_id=<?= $course_id ?>"><button>Give Quiz</button></a>
        </div>
    </div>

</body>
</html>
