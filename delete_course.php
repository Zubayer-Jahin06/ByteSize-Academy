<?php
session_start();
include('config.php');

// Check if course ID is provided
if (isset($_GET['id'])) {
    $course_id = $_GET['id'];
    $sql = "DELETE FROM courses WHERE id='$course_id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-msg'>Course deleted successfully!</div>";
        header('Location: admin_dashboard.php');
        exit();
    } else {
        echo "<div class='error-msg'>Error: " . $conn->error . "</div>";
    }
} else {
    echo "<div class='error-msg'>No course ID provided!</div>";
}
?>
