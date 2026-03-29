<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "db.php";

// Fetch the job details based on the ID from the URL
if (isset($_GET['id'])) {
    $job_id = $_GET['id'];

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
    echo "Job ID is missing.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-weight: bold;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Job: <?php echo htmlspecialchars($job['title']); ?></h2>
        <form action="process_modify_job.php" method="POST">
            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">

            <div class="form-group">
                <label for="title">Job Title</label>
                <input type="text" name="title" value="<?php echo $job['title']; ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Job Description</label>
                <textarea name="description" required><?php echo $job['description']; ?></textarea>
            </div>
            <div class="form-group">
                <label for="company_type">Company Type</label>
                <input type="text" name="company_type" value="<?php echo $job['company_type']; ?>" required>
            </div>
            <div class="form-group">
                <label for="actual_pay">Actual Pay</label>
                <input type="text" name="actual_pay" value="<?php echo $job['actual_pay']; ?>" required>
            </div>

            <button type="submit">Update Job</button>
        </form>
    </div>
</body>
</html>
