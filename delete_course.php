<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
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

    <h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>

    <p>You are now logged in.</p>

    <a href="logout.php">Logout</a>
</body>
</html>
