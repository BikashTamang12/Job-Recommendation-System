<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "db.php";

// Fetch all jobs from the database
$result = $conn->query("SELECT * FROM jobs");

if (!$result) {
    die("Database query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        h3 {
            margin-top: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        td {
            background-color: #f9f9f9;
        }

        a {
            text-decoration: none;
            color: #4CAF50;
            margin-right: 15px;
        }

        a:hover {
            text-decoration: underline;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .add-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #008CBA;
            color: white;
            border-radius: 5px;
            margin-top: 20px;
            text-decoration: none;
        }

        .add-btn:hover {
            background-color: #007bb5;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <h3>Job Listings</h3>
        <table>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Company Type</th>
                <th>Actual Pay</th>
                <th>Actions</th>
            </tr>
            <?php while ($job = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($job['title']); ?></td>
                <td><?php echo htmlspecialchars($job['description']); ?></td>
                <td><?php echo htmlspecialchars($job['company_type']); ?></td>
                <td><?php echo htmlspecialchars($job['actual_pay']); ?></td>
                <td class="actions">
                    <a href="modify_job.php?id=<?php echo $job['id']; ?>" class="btn">Edit</a>
                    <a href="delete_job.php?id=<?php echo $job['id']; ?>" class="btn" onclick="return confirm('Are you sure you want to delete this job?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="add_job.php" class="add-btn">Add New Job</a>
    </div>
</body>
</html>
