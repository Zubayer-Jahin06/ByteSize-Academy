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

// Get the course details
$course_query = "SELECT * FROM courses WHERE id = $course_id";
$course_result = $conn->query($course_query);
$course = $course_result->fetch_assoc();

if (!$course) {
    die("Course not found.");
}

// Get the quiz questions for the course
$quiz_query = "SELECT * FROM quizzes WHERE course_id = $course_id LIMIT 5";
$quiz_result = $conn->query($quiz_query);
$questions = $quiz_result->fetch_all(MYSQLI_ASSOC);

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $total_score = 0;
    $time_taken = $_POST['time_taken']; // Time taken to complete the quiz in seconds

    // Loop through the quiz questions and check the answers
    foreach ($questions as $index => $question) {
        $user_answer = $_POST['question_' . $question['id']];

        // Check if the user's answer is correct
        if ($user_answer == $question['correct_option']) {
            $total_score += 1;
        }
    }

    // Insert into user_quiz_attempts
    $insert_query = "INSERT INTO user_quiz_attempts (user_id, course_id, quiz_score, time_taken)
                     VALUES ($user_id, $course_id, $total_score, $time_taken)";

    if ($conn->query($insert_query) === TRUE) {
        // Update quiz_score and course_completed in user_courses
        $update_query = "UPDATE user_courses 
                         SET quiz_score = $total_score, course_completed = 1 
                         WHERE user_id = $user_id AND course_id = $course_id";

        if ($conn->query($update_query) === TRUE) {
            header("Location: certificate.php?course_id=$course_id&score=$total_score");
exit();

        } else {
            echo "<div class='error-msg'>Quiz submitted but failed to update course completion: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='error-msg'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz - <?= $course['course_name'] ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            padding: 20px;
        }
        .quiz-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 70%;
            margin: auto;
        }
        h2 {
            text-align: center;
        }
        .question {
            margin-bottom: 20px;
        }
        .question label {
            display: block;
            margin: 5px 0;
        }
        .question input {
            margin-right: 10px;
        }
        .timer {
            font-size: 18px;
            text-align: right;
            margin-bottom: 20px;
        }
        .submit-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #218838;
        }
        .success-msg, .error-msg {
            text-align: center;
            padding: 12px;
            margin: 10px auto;
            width: 60%;
            border-radius: 5px;
        }
        .success-msg {
            background-color: #28a745;
            color: white;
        }
        .error-msg {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>

    <div class="quiz-container">
        <h2>Quiz for: <?= htmlspecialchars($course['course_name']) ?></h2>

        <form method="POST" id="quizForm">
            <div class="timer" id="timer">Time Left: 5:00</div>

            <?php foreach ($questions as $index => $question): ?>
                <div class="question">
                    <p><strong><?= $index + 1 ?>. <?= htmlspecialchars($question['question']) ?></strong></p>
                    <label>
                        <input type="radio" name="question_<?= $question['id'] ?>" value="A" required>
                        <?= htmlspecialchars($question['option_a']) ?>
                    </label>
                    <label>
                        <input type="radio" name="question_<?= $question['id'] ?>" value="B">
                        <?= htmlspecialchars($question['option_b']) ?>
                    </label>
                    <label>
                        <input type="radio" name="question_<?= $question['id'] ?>" value="C">
                        <?= htmlspecialchars($question['option_c']) ?>
                    </label>
                    <label>
                        <input type="radio" name="question_<?= $question['id'] ?>" value="D">
                        <?= htmlspecialchars($question['option_d']) ?>
                    </label>
                </div>
            <?php endforeach; ?>

            <input type="hidden" name="time_taken" id="time_taken">
            <button type="submit" class="submit-btn">Submit Quiz</button>
        </form>
    </div>

    <script>
        // Timer functionality
        let timeLeft = 300; // 5 minutes in seconds
        const timerElement = document.getElementById('timer');
        const timeTakenInput = document.getElementById('time_taken');

        const countdown = setInterval(() => {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            timerElement.textContent = `Time Left: ${minutes}:${seconds < 10 ? '0' + seconds : seconds}`;

            if (timeLeft <= 0) {
                clearInterval(countdown);
                document.getElementById('quizForm').submit(); // Auto-submit on timeout
            } else {
                timeLeft--;
            }
        }, 1000);

        // Capture time taken when the form is submitted
        document.getElementById('quizForm').onsubmit = function() {
            timeTakenInput.value = 300 - timeLeft;
        };
    </script>

</body>
</html>
