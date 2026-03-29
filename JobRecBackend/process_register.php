<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $category = $_POST['category'];
    $experience = $_POST['experience'];
    $skills = $_POST['skills'];

    // Password Validation
    if ($password !== $confirm_password) {
        echo "Passwords do not match!";
        exit();
    }

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Email already exists!";
        exit();
    }

    // Insert user data into the database
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role, category, experience, skills) VALUES (?, ?, ?, 'user', ?, ?, ?)");
    $stmt->bind_param("ssssss", $full_name, $email, $hashed_password, $category, $experience, $skills);
    $stmt->execute();

    // Redirect to login page after successful registration
header("Location: login.php?registered=true");
    exit();
}
?>
