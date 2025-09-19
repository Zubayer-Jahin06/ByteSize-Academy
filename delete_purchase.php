<?php
session_start();
include('config.php');

// Check if the user is logged in and is an admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Check if user_id and course_id are provided in the GET parameters
if (isset($_GET['user_id']) && isset($_GET['course_id'])) {
    // Sanitize the inputs to prevent SQL injection
    $user_id = (int)$_GET['user_id'];
    $course_id = (int)$_GET['course_id'];

    // Prepare the DELETE query using placeholders
    $delete_query = "DELETE FROM user_courses WHERE user_id = ? AND course_id = ?";
    
    // Prepare the statement
    if ($stmt = $conn->prepare($delete_query)) {
        // Bind the parameters
        $stmt->bind_param("ii", $user_id, $course_id);
        
        // Execute the query
        if ($stmt->execute()) {
            echo "<div class='success-msg'>Course purchase deleted successfully!</div>";
            header('Location: admin_dashboard.php');
            exit();
        } else {
            echo "<div class='error-msg'>Error deleting course purchase: " . $stmt->error . "</div>";
        }
        
        // Close the statement
        $stmt->close();
    } else {
        echo "<div class='error-msg'>Error preparing the SQL query: " . $conn->error . "</div>";
    }
} else {
    echo "<div class='error-msg'>Invalid request. Missing parameters.</div>";
}
?>
