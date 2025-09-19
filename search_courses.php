<?php
include('config.php');

if (isset($_GET['search_term'])) {
    $search_term = $_GET['search_term'];
    $query = "SELECT * FROM courses WHERE course_name LIKE '%$search_term%'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        while ($course = $result->fetch_assoc()) {
            echo "<div class='course-card'>";
            echo "<img src='upload/courses/" . $course['course_photo'] . "' alt='" . $course['course_name'] . "' />";
            echo "<h3>" . $course['course_name'] . "</h3>";
            echo "<button onclick='showCourseDetails(" . $course['id'] . ")'>View Course</button>";
            echo "</div>";
        }
    } else {
        echo "<p>No courses found matching your search.</p>";
    }
}
?>
