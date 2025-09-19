<?php
session_start();
include('config.php');

// Check if the user is logged in and is an admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch teachers from the database for the Add Course functionality
$teacher_query = "SELECT * FROM teacher_db";
$teachers = $conn->query($teacher_query);

// Fetch total earnings
$total_earnings_query = "SELECT SUM(price) AS total_earnings FROM user_courses uc
                         JOIN courses c ON uc.course_id = c.id";
$total_earnings_result = $conn->query($total_earnings_query);
$total_earnings = $total_earnings_result->fetch_assoc();

// Handle search query
$search_email = "";
if (isset($_GET['search_email'])) {
    $search_email = $_GET['search_email'];
}

// Fetch the purchases, including user_id and course_id (with email search filter)
$purchases_query = "SELECT u.name AS user_name, u.email, c.course_name, c.price, uc.enrolled_at, uc.user_id, uc.course_id
                    FROM user_courses uc
                    JOIN users u ON uc.user_id = u.id
                    JOIN courses c ON uc.course_id = c.id";

// If there's a search, add the WHERE clause
if (!empty($search_email)) {
    $purchases_query .= " WHERE u.email LIKE '%" . $conn->real_escape_string($search_email) . "%'";
}

$purchases = $conn->query($purchases_query);

// Check for any query error
if (!$purchases) {
    die("Error in purchases query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="stylesadmin.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Admin Navigation -->
    <div class="admin-nav">
        <img src="images/byte.png" alt="Logo" class="logo-top" />
        <h2>Admin Dashboard</h2>
        <nav>
            <ul>
                <li><a href="admin_dashboard.php">Home</a></li>
                <li><a href="add_teacher.php">Add Teacher</a></li>
                <li><a href="add_course.php">Add Course</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Admin Content -->
    <div class="admin-content">
        <h3>Welcome, Admin!</h3>
        <p>Manage Courses and Teachers below:</p>

        <div class="admin-buttons">
            <a href="add_teacher.php" class="btn btn-success btn-sm">Add Teacher</a>
            <a href="add_course.php" class="btn btn-primary btn-sm">Add Course</a>
        </div>

        <h3>Existing Teachers</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Qualification</th>
                    <th>Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($teacher = $teachers->fetch_assoc()): ?>
                    <tr>
                        <td><?= $teacher['id'] ?></td>
                        <td><?= $teacher['name'] ?></td>
                        <td><?= $teacher['qualification'] ?></td>
                        <td><img src="upload/<?= $teacher['photo'] ?>" width="50" height="50" alt="Teacher Photo"></td>
                        <td>
                            <a href="edit_teacher.php?id=<?= $teacher['id'] ?>" class="btn btn-warning btn-sm">Edit</a> 
                            <a href="delete_teacher.php?id=<?= $teacher['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this teacher?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h3>Existing Courses</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Teacher</th>
                    <th>Course Photo</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $course_query = "SELECT courses.id, courses.course_name, teacher_db.name AS teacher_name, courses.course_photo FROM courses
                                 JOIN teacher_db ON courses.teacher_id = teacher_db.id";
                $courses = $conn->query($course_query);

                while ($course = $courses->fetch_assoc()): ?>
                    <tr>
                        <td><?= $course['id'] ?></td>
                        <td><?= $course['course_name'] ?></td>
                        <td><?= $course['teacher_name'] ?></td>
                        <td><img src="upload/courses/<?= $course['course_photo'] ?>" width="50" height="50" alt="Course Photo"></td>
                        <td>
                            <a href="edit_course.php?id=<?= $course['id'] ?>" class="btn btn-warning btn-sm">Edit</a> 
                            <a href="delete_course.php?id=<?= $course['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
                            <a href="add_quiz.php?course_id=<?= $course['id'] ?>" class="btn btn-info btn-sm">Add Quiz</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h3>Purchased Courses</h3>

        <!-- Search Form -->
        <form method="GET" class="form-inline mb-4">
            <input type="text" name="search_email" class="form-control" placeholder="Search by email" value="<?= htmlspecialchars($search_email) ?>">
            <button type="submit" class="btn btn-primary ml-2">Search</button>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>User Name</th>
                    <th>User Email</th>
                    <th>Course Name</th>
                    <th>Price</th>
                    <th>Purchase Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                while ($purchase = $purchases->fetch_assoc()): 
                    $user_id = $purchase['user_id'];
                    $course_id = $purchase['course_id'];
                ?>
                    <tr>
                        <td><?= $purchase['user_name'] ?></td>
                        <td><?= $purchase['email'] ?></td>
                        <td><?= $purchase['course_name'] ?></td>
                        <td><?= $purchase['price'] ?></td>
                        <td><?= $purchase['enrolled_at'] ?></td>
                        <td>
                            <a href="delete_purchase.php?user_id=<?= $user_id ?>&course_id=<?= $course_id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this purchase?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h3>Total Earnings</h3>
        <p>Total earnings from all courses: $<?= number_format($total_earnings['total_earnings'], 2) ?></p>
    </div>

    <!-- Include Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
