<?php
session_start();
include('config.php');

// Fetch the course details and teachers
$course_query = "SELECT * FROM courses";
$courses = $conn->query($course_query);

$teacher_query = "SELECT * FROM teacher_db";
$teachers = $conn->query($teacher_query);

// Handle search functionality if the search_term is set
$search_term = '';
if (isset($_GET['search_term'])) {
    $search_term = $_GET['search_term'];
    $course_query = "SELECT * FROM courses WHERE course_name LIKE '%$search_term%'";
    $courses = $conn->query($course_query);
}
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
        /* Popup styles */
        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8); /* Dark background for the overlay */
            justify-content: center;
            align-items: center;
        }

        .popup-content {
            background: #2c3e50; /* Dark background for the popup */
            color: #ecf0f1; /* Light text color */
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 700px;
            text-align: left;
            overflow-y: auto; /* Allow scrolling if content is too long */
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

        .popup-content a {
            color: #1abc9c;
            text-decoration: none;
        }

        .popup-content a:hover {
            text-decoration: underline;
        }

        /* Search Bar Styles */
        #searchBar {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        #searchBar input {
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            border: 2px solid #1abc9c;
            margin-right: 10px;
            width: 250px;
        }

        #searchBar button {
            padding: 12px 20px;
            font-size: 16px;
            background-color: #1abc9c;
            color: white;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
 <!-- Navigation Bar -->
<div class="navbar">
    <img src="images/byte.png" alt="Logo" class="logo-top" />
    <nav>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="javascript:void(0);" id="buyCourseBtn" onclick="showBuyCoursePopup()">Buy Course</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="#aboutUs">About Us</a></li>
            <li><a href="#contactUs">Contact Us</a></li>
            <li><a href="#faq">FAQ</a></li>
        </ul>
    </nav>
</div>


    <!-- Background Image Section -->
    <div class="background-image">
        <h1>Welcome to the ByteSize Academy</h1>
    </div>



    <!-- Buy Course Popup -->
    <div class="popup" id="buyCoursePopup">
        <div class="popup-content">
            <h2>Want to Buy a Course?</h2>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <p>Please log in to buy a course.</p>
                <a href="login.php" class="btn">Login</a>
            <?php else: ?>
                <p>You are logged in. You can now proceed with purchasing a course.</p>
            <?php endif; ?>
            <button class="close-btn" onclick="closePopup()">Close</button>
        </div>
    </div>
      <section id="searchCourses" style="padding: 50px 0; text-align: center; color: #ecf0f1;">
        <input type="text" id="searchInput" placeholder="Search Courses..." onkeyup="searchCourses()">
    </section>

    <!-- Courses Section -->
    <section id="courses">
        <h2>Our Courses</h2>
        <div class="courses-list">
            <?php 
            // Display courses based on the search query
            if ($courses->num_rows > 0) {
                while ($course = $courses->fetch_assoc()) {
                    echo "<div class='course-card'>";
                    echo "<img src='upload/courses/" . $course['course_photo'] . "' alt='" . $course['course_name'] . "' />";
                    echo "<h3>" . $course['course_name'] . "</h3>";
                    echo "<button onclick='showCourseDetails(" . $course['id'] . ")'>View Course</button>";
                    echo "</div>";
                }
            } else {
                echo "<p>No courses available at the moment.</p>";
            }
            ?>
        </div>
    </section>

    <!-- Teachers Section -->
    <section id="teachers">
        <h2>Meet Our Teachers</h2>
        <div class="teachers-list">
            <?php while ($teacher = $teachers->fetch_assoc()): ?>
                <div class="teacher-card">
                    <img src="upload/<?= $teacher['photo'] ?>" alt="<?= $teacher['name'] ?>" />
                    <h3><?= $teacher['name'] ?></h3>
                    <p><?= $teacher['qualification'] ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- About Us Section -->
  <!-- About Us Section -->
<section id="aboutUs" style="padding: 50px 0; color: #ecf0f1;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 20px; background-color:rgb(25, 23, 21); border-radius: 8px;">
        <h2 style="text-align: center; margin-bottom: 20px;">About Us</h2>
        <p style="text-align: justify; font-size: 1.2em;">
            Welcome to ByteSize Academy, where excellence meets education. Our team consists of highly qualified teachers who are all alumni of <strong>RUET (Rajshahi University of Engineering & Technology)</strong>, ensuring that you receive top-tier education backed by years of expertise and research.
        </p>
        <p style="text-align: justify; font-size: 1.2em;">
            All of our courses are carefully designed and well-defined, catering to a wide range of interests and fields. Whether you're looking to upskill or dive deep into a new subject, our comprehensive courses ensure you get the best learning experience possible.
        </p>
        <p style="text-align: justify; font-size: 1.2em;">
            We are committed to providing continuous support to our students. Our dedicated support team is available <strong>24/7</strong>, ensuring that you can reach out whenever you need assistance, whether it’s course-related inquiries, technical issues, or general queries.
        </p>
        <p style="text-align: justify; font-size: 1.2em;">
            At ByteSize Academy, we believe in making learning accessible, engaging, and above all, supportive. Join us today to unlock your potential!
        </p>
    </div>
</section>

<section id="faq" style="padding: 50px 0; background-color: #0d0d0d; text-align: center; color: #ecf0f1;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 20px;">
        <h2 style="margin-bottom: 20px;">FAQ</h2>
        <div style="background-color: rgb(25, 23, 21); padding: 20px; border-radius: 8px; text-align: left; margin: 0 auto; max-width: 800px;">
            <div style="margin-bottom: 15px;">
                <h3 style="font-size: 1.2em; color: #1abc9c;">1. What courses do you offer?</h3>
                <p style="font-size: 1em; color: #bdc3c7;">We offer a variety of courses in technology, business, and personal development.</p>
            </div>
            <div style="margin-bottom: 15px;">
                <h3 style="font-size: 1.2em; color: #1abc9c;">2. How can I buy a course?</h3>
                <p style="font-size: 1em; color: #bdc3c7;">Select the course and complete the payment process to get access.</p>
            </div>
            <div style="margin-bottom: 15px;">
                <h3 style="font-size: 1.2em; color: #1abc9c;">3. Do you offer certificates for the courses?</h3>
                <p style="font-size: 1em; color: #bdc3c7;">Yes, we provide certificates upon the successful completion of the course.</p>
            </div>
            <div style="margin-bottom: 15px;">
                <h3 style="font-size: 1.2em; color: #1abc9c;">4. Is there a money-back guarantee?</h3>
                <p style="font-size: 1em; color: #bdc3c7;">Yes, we offer a 30-day money-back guarantee if you are not satisfied with the course.</p>
            </div>
        </div>
    </div>
</section>


    <!-- Contact Us Section -->
  <section id="contactUs" style="text-align: center; padding: 50px 0; color: #ecf0f1;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 20px; background-color:rgb(25, 23, 21); border-radius: 8px;">
        <h2>Contact Us</h2>
        <p style="font-size: 1.2em;">For inquiries, email us at: <a href="mailto:support@courseportal.com" style="color: #1abc9c; text-decoration: none;">support@courseportal.com</a></p>
    </div>
</section>


   <script>

    
    // Show Course Details Popup
    function showCourseDetails(courseId) {
        // Fetch course details using Ajax
        fetch(`get_course_details.php?id=${courseId}`)
            .then(response => response.json())
            .then(data => {
                let popupContent = document.querySelector('.popup-content');
                // Check and count each type of file (video, pdf, and assignment)
                
                // Count videos
                let videoCount = 0;
                if (data.course_video) {
                    videoCount = data.course_video.split(',').length;
                }
                if (data.course_video2) {
                    videoCount++;
                }

                // Count PDFs
                let pdfCount = 0;
                if (data.course_pdf) {
                    pdfCount = data.course_pdf.split(',').length;
                }
                if (data.course_pdf2) {
                    pdfCount++;
                }

                // Count assignments
                let assignmentCount = 0;
                if (data.course_assignment) {
                    assignmentCount = data.course_assignment.split(',').length;
                }
                if (data.course_assignment2) {
                    assignmentCount++;
                }

                popupContent.innerHTML = `
                    <h2>${data.course_name}</h2>
                    <p><strong>Course Details:</strong> ${data.course_details}</p>
                    <div class="course-details">
                        <p><strong>Number of Videos:</strong> ${videoCount}</p>
                        <p><strong>Number of PDFs:</strong> ${pdfCount}</p>
                        <p><strong>Number of Assignments:</strong> ${assignmentCount}</p>
                    </div>
                    <button class="close-btn" onclick="closePopup()">Close</button>
                `;
                document.getElementById('buyCoursePopup').style.display = 'flex';
            });
    }

    // Close the popup
    function closePopup() {
        document.getElementById('buyCoursePopup').style.display = 'none';
    }
    

    // Function to show the "Buy Course" popup

    // Show Course Details Popup
    function showBuyCoursePopup() {
        <?php if (!isset($_SESSION['user_id'])): ?>
            // If not logged in, show the alert
            alert('You must log in to buy a course.');
            // Optionally, redirect to the login page:
            // window.location.href = 'login.php'; 
        <?php else: ?>
            // If logged in, show the course buying logic (e.g., redirect to purchase page or continue to purchase)
            alert("Proceed to buy the course.");
        <?php endif; ?>
    }
      function searchCourses() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const courses = document.querySelectorAll('.course-card');
            courses.forEach(course => {
                const courseName = course.querySelector('h3').textContent.toLowerCase();
                if (courseName.includes(input)) {
                    course.style.display = 'block';
                } else {
                    course.style.display = 'none';
                }
            });
        }
    

</script>

</body>
</html>
