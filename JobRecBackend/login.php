<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login and Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin-top: 50px;
        }

        .container {
            max-width: 400px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        form {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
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

        .link {
            text-align: center;
            margin-top: 20px;
        }

        .link a {
            text-decoration: none;
            color: #4CAF50;
        }

        .link a:hover {
            color: #45a049;
        }

        .form-section {
            margin-top: 20px;
        }

        .form-section h3 {
            text-align: center;
        }

        .separator {
            text-align: center;
            margin: 20px 0;
            font-size: 14px;
        }

        .separator hr {
            width: 40%;
            margin-top: 10px;
            border: 1px solid #ccc;
        }

        .separator span {
            margin: 0 10px;
        }

        .registration-form {
            display: none;
            margin-top: 20px;
        }

        .show-registration-btn {
            background-color: #007BFF;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 4px;
            width: 100%;
        }

        .show-registration-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <h2>Login</h2>
    <div class="container">
        <!-- Login Form -->
        <form action="process_login.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        

    <script>
        function toggleRegistrationForm() {
            const regForm = document.querySelector('.registration-form');
            const regBtn = document.querySelector('.show-registration-btn');
            
            if (regForm.style.display === "none" || regForm.style.display === "") {
                regForm.style.display = "block";
                regBtn.textContent = "Already have an account? Login here.";
            } else {
                regForm.style.display = "none";
                regBtn.textContent = "Create an Account";
            }
        }
    </script>

</body>
</html>
