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

// Check if an ID was passed in the URL
if (isset($_GET['id'])) {
    $enrollment_id = $_GET['id'];

    // Delete the enrollment record
    $sql = "DELETE FROM enrollments WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $enrollment_id);

    $stmt->execute();
}

// Redirect back to My Classes page
header("Location: my_classes.php");
exit();
?>
