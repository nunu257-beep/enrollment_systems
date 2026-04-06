<?php
session_start();

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

// Connect to database
$db = new Database();
$conn = $db->connect();

$user_id = $_SESSION['user_id'];

// Fetch classes the user is registered for
$sql = "SELECT enrollments.id AS enrollment_id, courses.course_name, courses.course_code
        FROM enrollments
        JOIN courses ON enrollments.course_id = courses.id
        WHERE enrollments.user_id = :user_id";

$stmt = $conn->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Classes</title>
</head>
<body>

    <h2>My Registered Classes</h2>

    <?php if (empty($classes)) : ?>
        <p>You are not registered for any classes yet.</p>
    <?php else : ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Action</th>
            </tr>

            <?php foreach ($classes as $class) : ?>
                <tr>
                    <td><?php echo $class['course_code']; ?></td>
                    <td><?php echo $class['course_name']; ?></td>
                    <td>
                        <a href="delete_course.php?id=<?php echo $class['enrollment_id']; ?>">
                            Drop Class
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <br>
    <a href="register_class.php">Register for a Class</a> |
    <a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
