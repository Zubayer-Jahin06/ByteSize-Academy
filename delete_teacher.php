<?php
session_start();
include('config.php');

// Check if teacher ID is provided
if (isset($_GET['id'])) {
    $teacher_id = $_GET['id'];
    $sql = "DELETE FROM teacher_db WHERE id='$teacher_id'";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success-msg'>Teacher deleted successfully!</div>";
        header('Location: admin_dashboard.php');
        exit();
    } else {
        echo "<div class='error-msg'>Error: " . $conn->error . "</div>";
    }
} else {
    echo "<div class='error-msg'>No teacher ID provided!</div>";
}
?>
