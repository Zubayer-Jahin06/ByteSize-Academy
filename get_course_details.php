<?php
session_start();
include('config.php');

// Check if course_id is set in the URL
if (isset($_GET['id'])) {
    $course_id = $_GET['id'];

    // Fetch course details from the database
    $sql = "SELECT * FROM courses WHERE id = $course_id";
    $result = $conn->query($sql);
    $course = $result->fetch_assoc();

    // Return the course details as JSON
    echo json_encode([
        'course_name' => $course['course_name'],
        'course_details' => $course['course_details'],
        'course_photo' => $course['course_photo'],
        'course_video' => $course['course_video'], // First video
        'course_video2' => $course['course_video2'], // Second video
        'course_pdf' => $course['course_pdf'], // First PDF
        'course_pdf2' => $course['course_pdf2'], // Second PDF
        'course_assignment' => $course['course_assignment'], // First assignment
        'course_assignment2' => $course['course_assignment2'], // Second assignment
    ]);
}
?>
