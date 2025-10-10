<?php
include("connect.php");

if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['confirm'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirm'];
    $result = mysqli_query($con, "INSERT INTO users (name, email, password, confirmpassword) VALUES ('$name', '$email', '$password', '$confirmpassword')");
    if($result) {
        echo "<script>alert('User registered successfully!'); window.location='login.php';</script>";
        exit();
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ThaniTaste</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body.register-bg {
            background: url('images/slider-2.png') center center/cover no-repeat fixed;
            min-height: 100vh;
        }
        body.register-bg::before {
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
            max-width: 400px;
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
<body class="register-bg">
    <div class="center-box">
        <h2>Register</h2>
    <form id="registerForm" method="post" action="register.php">
            <div class="form-group">
                <label for="regName">Name</label>
                <input type="text" id="regName" name="name" required>
                <div class="error" id="regNameError"></div>
            </div>
            <div class="form-group">
                <label for="regEmail">Email</label>
                <input type="email" id="regEmail" name="email" required>
                <div class="error" id="regEmailError"></div>
            </div>
            <div class="form-group">
                <label for="regPassword">Password</label>
                <input type="password" id="regPassword" name="password" required minlength="6">
                <div class="error" id="regPasswordError"></div>
            </div>
            <div class="form-group">
                <label for="regConfirm">Confirm Password</label>
                <input type="password" id="regConfirm" name="confirm" required minlength="6">
                <div class="error" id="regConfirmError"></div>
            </div>
            <button type="submit" class="submit-btn">Register</button>
        </form>
        <a href="login.html" class="switch-link">Already have an account? Login</a>
    </div>
    <!-- Client-side validation is handled by HTML5 and PHP. -->
</body>
</html>
