<?php
session_start();
include('config.php');

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get courses and teachers from the database
$course_query = "SELECT * FROM courses";
$courses = $conn->query($course_query);

// Fetch user details from the session
$user_id = $_SESSION['user_id'];
$user_query = "SELECT * FROM users WHERE id = $user_id";
$user_result = $conn->query($user_query);
$user = $user_result->fetch_assoc();

// Fetch purchased courses by the user
$purchased_courses_query = "SELECT c.* FROM courses c
                             JOIN user_courses uc ON c.id = uc.course_id
                             WHERE uc.user_id = $user_id";
$purchased_courses = $conn->query($purchased_courses_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Course Portal</title>
    <link rel="stylesheet" href="styleshome.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        /* (CSS styles unchanged for brevity) */
        /* ... (same styles as before) ... */

        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
        }

        .popup-content {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 700px;
            text-align: left;
            overflow-y: auto;
        }

        .popup-content h2 {
            margin-bottom: 10px;
        }

        .popup-content p {
            font-size: 1em;
            line-height: 1.5em;
            margin-bottom: 10px;
        }

        .popup-content button {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            margin-top: 10px;
        }

        .popup-content button:hover {
            background-color: #c0392b;
        }

        .profile-btn {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .profile-btn img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-left: 20px;
        }

        .profile-popup {
            display: none;
            background-color: #2c3e50;
            padding: 20px;
            position: absolute;
            top: 60px;
            right: 0;
            width: 200px;
            border-radius: 8px;
        }

        .profile-popup button {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            cursor: pointer;
        }

        .profile-popup button:hover {
            background-color: #c0392b;
        }

        .profile-popup p {
            color: #ecf0f1;
            margin-bottom: 10px;
        }

        .course-card {
            background-color: #34495e;
            padding: 15px;
            border-radius: 8px;
            color: white;
            text-align: center;
            margin: 15px;
        }

        .course-card img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .course-card button {
            background-color: #1abc9c;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .course-card button:hover {
            background-color: #16a085;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <div class="navbar">
        <img src="images/byte.png" alt="Logo" class="logo-top" />
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#myCourses">My Courses</a></li>
            </ul>
        </nav>

        <!-- Profile Picture Button -->
        <div class="profile-btn" onclick="toggleProfilePopup()">
            <img src="upload/<?= $user['photo'] ?>" alt="Profile Picture">
        </div>
    </div>

    <!-- Profile Popup -->
    <div id="profilePopup" class="profile-popup">
        <p><strong>Name:</strong> <?= $user['name'] ?></p>
        <p><strong>Email:</strong> <?= $user['email'] ?></p>
        <p><strong>Phone:</strong> <?= $user['phone'] ?></p>
        <button onclick="logout()">Logout</button>
    </div>

    <!-- Background Image Section -->
    <div class="background-image">
        <h1>Welcome to the ByteSize Academy</h1>
    </div>

    <!-- Search Courses -->
    <section id="searchCourses" style="padding: 50px 0; text-align: center; color: #ecf0f1;">
        <input type="text" id="searchInput" placeholder="Search Courses..." onkeyup="searchCourses()">
    </section>

    <!-- Courses Section -->
    <section id="courses">
        <h2>Our Courses</h2>
        <div class="courses-list" id="coursesList">
            <?php 
            if ($courses->num_rows > 0) {
                while ($course = $courses->fetch_assoc()) {
                    echo "<div class='course-card' data-course-id='" . $course['id'] . "'>";
                    echo "<img src='upload/courses/" . $course['course_photo'] . "' alt='" . $course['course_name'] . "' />";
                    echo "<h3>" . $course['course_name'] . "</h3>";
                    echo "<button onclick='showCourseDetails(" . $course['id'] . ")'>View Course</button>";
                    $purchased_query = "SELECT * FROM user_courses WHERE user_id = $user_id AND course_id = " . $course['id'];
                    $purchased_result = $conn->query($purchased_query);
                    if ($purchased_result->num_rows == 0) {
                        echo "<button onclick='purchaseCourse(" . $course['id'] . ")'>Purchase</button>";
                    }
                    echo "</div>";
                }
            } else {
                echo "<p>No courses available at the moment.</p>";
            }
            ?>
        </div>
    </section>

    <!-- My Courses Section -->
    <section id="myCourses" style="text-align: center;">
        <h2>Your Courses</h2>
        <div class="courses-list" style="display: flex; flex-wrap: wrap; justify-content: center;">
            <?php 
            if ($purchased_courses->num_rows > 0) {
                while ($course = $purchased_courses->fetch_assoc()) {
                    echo "<div class='course-card'>";
                    echo "<img src='upload/courses/" . $course['course_photo'] . "' alt='" . $course['course_name'] . "' />";
                    echo "<h3>" . $course['course_name'] . "</h3>";
                    echo "<button onclick='goToDashboard(" . $course['id'] . ")'>View Course</button>";
                    echo "</div>";
                }
            } else {
                echo "<p>You have not purchased any courses yet.</p>";
            }
            ?>
        </div>
    </section>

    <!-- Course Details Popup -->
    <div class="popup" id="buyCoursePopup">
        <div class="popup-content">
            <!-- Content loaded dynamically -->
        </div>
    </div>

    <script>
        // Toggle profile popup
        function toggleProfilePopup() {
            const popup = document.getElementById('profilePopup');
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
        }

        // Logout
        function logout() {
            window.location.href = 'logout.php';
        }

        // Show Course Details (for unpurchased)
        function showCourseDetails(courseId) {
            fetch(`get_course_details.php?id=${courseId}`)
                .then(response => response.json())
                .then(data => {
                    let popupContent = document.querySelector('.popup-content');
                    popupContent.innerHTML = `
                        <h2>${data.course_name}</h2>
                        <p><strong>Course Details:</strong> ${data.course_details}</p>
                        <div class="course-details">
                            <p><strong>Number of Videos:</strong> ${data.course_video ? data.course_video.split(',').length : 0}</p>
                            <p><strong>Number of PDFs:</strong> ${data.course_pdf ? data.course_pdf.split(',').length : 0}</p>
                            <p><strong>Number of Assignments:</strong> ${data.course_assignment ? data.course_assignment.split(',').length : 0}</p>
                        </div>
                        <button class="close-btn" onclick="closePopup()">Close</button>
                    `;
                    document.getElementById('buyCoursePopup').style.display = 'flex';
                });
        }

        // Close popup
        function closePopup() {
            document.getElementById('buyCoursePopup').style.display = 'none';
        }

        // Purchase Course
        function purchaseCourse(courseId) {
            window.location.href = `purchase_course.php?course_id=${courseId}`;
        }

        // Search Courses
        function searchCourses() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const courses = document.querySelectorAll('.course-card');
            courses.forEach(course => {
                const courseName = course.querySelector('h3').textContent.toLowerCase();
                course.style.display = courseName.includes(input) ? 'block' : 'none';
            });
        }

        // Go to Dashboard (for purchased courses)
        function goToDashboard(courseId) {
            window.location.href = `course_dashboard.php?course_id=${courseId}`;
        }
    </script>
</body>
</html>
