<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $company_type = $_POST['company_type'];
    $actual_pay = $_POST['actual_pay'];

    // Validate job details
    if (empty($title) || empty($description) || empty($company_type) || empty($actual_pay)) {
        echo "All fields are required!";
        exit();
    }

    // Insert job details into the jobs table
    $stmt = $conn->prepare("INSERT INTO jobs (title, description, company_type, actual_pay) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $title, $description, $company_type, $actual_pay);
    $stmt->execute();

    // Redirect back to admin dashboard
    header("Location: admin_dashboard.php");
    exit();
}
?>
