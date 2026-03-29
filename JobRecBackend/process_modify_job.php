<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the updated job details from the form
    $job_id = $_POST['job_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $company_type = $_POST['company_type'];
    $actual_pay = $_POST['actual_pay'];

    // Prepare the update statement
    $stmt = $conn->prepare("UPDATE jobs SET title = ?, description = ?, company_type = ?, actual_pay = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $title, $description, $company_type, $actual_pay, $job_id);

    // Execute the statement and check if successful
    if ($stmt->execute()) {
        // Redirect to admin dashboard after successful update
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Error updating job: " . $conn->error;
    }
}
?>
