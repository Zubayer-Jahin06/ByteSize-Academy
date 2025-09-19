<?php
session_start();
include('config.php');

// Check if the user is logged in and is an admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Get course ID
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

// Check if course exists
$course_query = "SELECT * FROM courses WHERE id = $course_id";
$course_result = $conn->query($course_query);

if ($course_result->num_rows === 0) {
    die("Course not found.");
}

$course = $course_result->fetch_assoc();

// Handle quiz form submission for 5 questions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Loop through each question (from question 1 to question 5)
    for ($i = 1; $i <= 5; $i++) {
        $question = $_POST["question_$i"];
        $option_a = $_POST["option_a_$i"];
        $option_b = $_POST["option_b_$i"];
        $option_c = $_POST["option_c_$i"];
        $option_d = $_POST["option_d_$i"];
        $correct_option = $_POST["correct_option_$i"];

        // Insert quiz question into the database
        $insert_query = "INSERT INTO quizzes (course_id, question, option_a, option_b, option_c, option_d, correct_option)
                         VALUES ('$course_id', '$question', '$option_a', '$option_b', '$option_c', '$option_d', '$correct_option')";

        if ($conn->query($insert_query) !== TRUE) {
            echo "<div class='error-msg'>Error adding question $i: " . $conn->error . "</div>";
        }
    }

    // Success message after adding all questions
    echo "<div class='success-msg'>Quiz questions added successfully!</div>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Quiz for Course: <?= $course['course_name'] ?></title>
    <link rel="stylesheet" href="stylesadmin.css">
</head>
<body>
    <div class="container">
        <img src="images/byte.png" alt="Logo" class="logo-top" />
        <div class="form-container">
            <h2>Add Quiz for: <?= $course['course_name'] ?></h2>
            <form method="POST">
                <!-- Loop through 5 questions -->
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <h3>Question <?= $i ?></h3>
                    <label for="question_<?= $i ?>">Question:</label>
                    <textarea name="question_<?= $i ?>" id="question_<?= $i ?>" placeholder="Enter the quiz question" required></textarea><br>

                    <label for="option_a_<?= $i ?>">Option A:</label>
                    <input type="text" name="option_a_<?= $i ?>" placeholder="Enter option A" required><br>

                    <label for="option_b_<?= $i ?>">Option B:</label>
                    <input type="text" name="option_b_<?= $i ?>" placeholder="Enter option B" required><br>

                    <label for="option_c_<?= $i ?>">Option C:</label>
                    <input type="text" name="option_c_<?= $i ?>" placeholder="Enter option C" required><br>

                    <label for="option_d_<?= $i ?>">Option D:</label>
                    <input type="text" name="option_d_<?= $i ?>" placeholder="Enter option D" required><br>

                    <label for="correct_option_<?= $i ?>">Correct Option:</label>
                    <select name="correct_option_<?= $i ?>" required>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select><br><br>
                <?php endfor; ?>

                <button type="submit">Add Questions</button>
            </form>
            <a href="admin_dashboard.php" class="back-to-dashboard">Back to Admin Dashboard</a>
        </div>
    </div>
</body>
</html>
