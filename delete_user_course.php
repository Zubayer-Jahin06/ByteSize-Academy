<?php
include('config.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM user_courses WHERE id = $id";
    if ($conn->query($sql)) {
        header('Location: admin_dashboard.php');
    } else {
        echo "Failed to delete.";
    }
}
?>
