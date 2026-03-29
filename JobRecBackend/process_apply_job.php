<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $job_id = $_POST['job_id'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $skills = $_POST['skills'];

    // Insert application into the applications table
    $stmt = $conn->prepare("INSERT INTO applications (job_id, user_id, full_name, email, phone, skills) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $job_id, $_SESSION['user_id'], $full_name, $email, $phone, $skills);
    $stmt->execute();

    // Redirect back to the user dashboard
    header("Location: user_dashboard.php");
    exit();
}
?>
