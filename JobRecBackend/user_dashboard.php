<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

include "db.php";

// Fetch all jobs from the database
$result = $conn->query("SELECT * FROM jobs");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        h3 {
            text-align: center;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }

        a {
            text-decoration: none;
            color: #4CAF50;
            font-weight: bold;
        }

        a:hover {
            color: #45a049;
        }

        .footer {
            text-align: center;
            padding: 10px;
            background-color: #f4f4f4;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Dashboard</h2>
        <h3>Available Jobs</h3>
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
                <td>
                    <a href="apply_job.php?id=<?php echo $job['id']; ?>">Apply</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    
    <div class="footer">
        <p>&copy; 2025 Mentis Job System. All rights reserved.</p>
    </div>
</body>
</html>
