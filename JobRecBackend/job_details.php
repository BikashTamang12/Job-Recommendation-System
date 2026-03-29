<?php
session_start();
include "db.php";

// Get job ID from the URL
if (isset($_GET['id'])) {
    $job_id = $_GET['id'];
    
    // Fetch job details from the database
    $stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result->fetch_assoc();
    
    if (!$job) {
        echo "Job not found!";
        exit();
    }
} else {
    echo "No job selected!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        .job-detail {
            margin-bottom: 20px;
        }

        .job-detail label {
            font-weight: bold;
        }

        .apply-btn {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .apply-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Job Details</h2>
        <div class="job-detail">
            <label>Job Title: </label>
            <p><?php echo htmlspecialchars($job['title']); ?></p>
        </div>
        <div class="job-detail">
            <label>Description: </label>
            <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
        </div>
        <div class="job-detail">
            <label>Company Type: </label>
            <p><?php echo htmlspecialchars($job['company_type']); ?></p>
        </div>
        <div class="job-detail">
            <label>Actual Pay: </label>
            <p><?php echo htmlspecialchars($job['actual_pay']); ?></p>
        </div>

        <a href="apply_job.php?id=<?php echo $job['id']; ?>"><button class="apply-btn">Apply for Job</button></a>
    </div>
</body>
</html>
