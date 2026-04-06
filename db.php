<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$db = new Database();
$conn = $db->connect();

$message = "";

// 1. Load courses FIRST
$sql = "SELECT id, course_name, course_code FROM courses";
$stmt = $conn->prepare($sql);
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Only run INSERT when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $course_id = $_POST['course_id'];

    $sql = "INSERT INTO enrollments (user_id, course_id) VALUES (:user_id, :course_id)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':course_id', $course_id);

    if ($stmt->execute()) {
        $message = "Course added successfully!";
    } else {
        $message = "Error adding course.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
</head>
<body>

<nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="register_class.php">Register</a> |
    <a href="add_course.php">Add Course</a> |
    <a href="my_classes.php">My Classes</a> |
    <a href="logout.php">Logout</a>
</nav>

<hr>

<h2>Add a Course</h2>

<?php if (!empty($message)) : ?>
    <p><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Select a course:</label><br>

    <select name="course_id" required>
        <option value="">-- Choose a course --</option>
        <?php foreach ($courses as $course) : ?>
            <option value="<?php echo $course['id']; ?>">
                <?php echo $course['course_code'] . " - " . $course['course_name']; ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>
    <button type="submit">Add Course</button>
</form>

</body>
</html>
