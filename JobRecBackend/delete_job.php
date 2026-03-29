<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "db.php";

if (isset($_GET['id'])) {
    $job_id = $_GET['id'];

    // Start a transaction
    $conn->begin_transaction();

    try {
        // First, delete applications associated with the job
        $stmt = $conn->prepare("DELETE FROM applications WHERE job_id = ?");
        $stmt->bind_param("i", $job_id);
        $stmt->execute();

        // Then, delete the job
        $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
        $stmt->bind_param("i", $job_id);
        $stmt->execute();

        // Commit the transaction
        $conn->commit();

        // Redirect to the admin dashboard
        header("Location: admin_dashboard.php");
        exit();
    } catch (Exception $e) {
        // If an error occurs, roll back the transaction
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Job ID is missing.";
}
?>
