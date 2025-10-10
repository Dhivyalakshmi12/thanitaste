<?php
session_start(); // Start session to store user info
include("connect.php"); // Include your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($_POST['password'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    // Check if user exists
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
    $result = mysqli_query($con, $query);
    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password'); window.location='login.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ThaniTaste</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body.login-bg {
            min-height: 100vh;
            background: url('images/slider-2.png') center center/cover no-repeat fixed;
            position: relative;
        }
        body.login-bg::before {
            content: '';
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(50, 60, 120, 0.55);
            z-index: 0;
        }
        .center-box {
            position: relative;
            z-index: 1;
        }
        .center-box {
            background: rgba(255,255,255,0.95);
            box-shadow: 0 4px 32px rgba(33, 150, 243, 0.10);
            border-radius: 18px;
            max-width: 370px;
            margin: 80px auto;
            padding: 38px 32px 32px 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .center-box h2 {
            margin-bottom: 24px;
            color: #1976d2;
            font-size: 2rem;
        }
        .form-group {
            width: 100%;
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #1976d2;
            font-weight: 500;
        }
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #b3c6e0;
            border-radius: 7px;
            font-size: 1rem;
            background: #f7fafd;
        }
        .form-group input:focus {
            outline: none;
            border-color: #1976d2;
        }
        .error {
            color: #d32f2f;
            font-size: 0.95rem;
            margin-top: 4px;
        }
        .submit-btn {
            width: 100%;
            background: #1976d2;
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s;
        }
        .submit-btn:hover {
            background: #1565c0;
        }
        .switch-link {
            margin-top: 18px;
            color: #1976d2;
            text-decoration: none;
            font-size: 1rem;
        }
        .switch-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body class="login-bg">
    <div class="center-box">
        <h2>Login</h2>
        <form id="loginForm"  method="POST" action="login.php">
            <div class="form-group">
                <label for="loginEmail">Email / Username</label>
                <input type="text" id="loginEmail" name="email" required>
                <div class="error" id="loginEmailError"></div>
            </div>
            <div class="form-group">
                <label for="loginPassword">Password</label>
                <input type="password" id="loginPassword" name="password" required minlength="3">
                <div class="error" id="loginPasswordError"></div>
            </div>
            <button type="submit" class="submit-btn">Login</button>
        </form>
        <a href="register.php" class="switch-link">Don't have an account? Register</a>
    </div>
    <script>
        const loginForm = document.getElementById('loginForm');
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            let valid = true;
            const emailOrUser = document.getElementById('loginEmail').value.trim();
            const password = document.getElementById('loginPassword').value;
            const emailError = document.getElementById('loginEmailError');
            const passwordError = document.getElementById('loginPasswordError');
            emailError.textContent = '';
            passwordError.textContent = '';
            // Admin login check
            if (emailOrUser === 'admin' && password === 'ad123') {
                window.location.href = 'admin.html';
                return;
            }
            // Email validation for normal users
            if (!emailOrUser.match(/^\S+@\S+\.\S+$/)) {
                emailError.textContent = 'Enter a valid email or admin username.';
                valid = false;
            }
            // Password validation
            if (password.length < 6) {
                passwordError.textContent = 'Password must be at least 6 characters.';
                valid = false;
            }
            if (valid) {
                loginForm.submit(); // Replace with AJAX or backend call as needed
            }
        });
    </script>
</body>
</html>
