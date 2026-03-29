<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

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

// Handle success and error messages
$successMessage = isset($_GET['success']) ? $_GET['success'] : '';
$errorMessage = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Job</title>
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
        <h2>Apply for <?php echo htmlspecialchars($job['title']); ?></h2>

        <!-- Success or error message will appear here if any -->
        <?php if ($successMessage): ?>
            <script>
                alert('<?php echo htmlspecialchars($successMessage); ?>');
            </script>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <script>
                alert('<?php echo htmlspecialchars($errorMessage); ?>');
            </script>
        <?php endif; ?>

        <form action="process_apply_job.php" method="POST">
            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">

            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" name="phone" required>
            </div>
            <div class="form-group">
                <label for="skills">Skills</label>
                <textarea name="skills" required></textarea>
            </div>

            <button type="submit">Submit Application</button>
        </form>
    </div>
</body>
</html>
