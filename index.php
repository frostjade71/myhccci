<?php session_start(); if (isset($_SESSION['user_id'])) header("Location: dashboard.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Welcome | myHCCCI</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Unique and professional styling for the index page */
        body {
            display: flex;
            justify-content: flex-start; /* Changed from center to flex-start */
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #1a237e, #3949ab);
            margin: 0;
            background-image: url('images/indexbg.jpg');
            background-size: cover;
            background-position: center 80%; /* Changed from center bottom to center 80% */
            background-repeat: no-repeat;
            background-attachment: fixed;
            position: relative; /* Added position relative */
        }

        body::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 75%; /* Increased width to reach center */
            height: 100%;
            background: linear-gradient(
                to right,
                rgba(13, 20, 64, 0.95) 0%,
                rgba(26, 35, 126, 0.6) 30%,
                rgba(26, 35, 126, 0) 100%
            );
            mask-image: linear-gradient(to right, black 0%, transparent 100%);
            -webkit-mask-image: linear-gradient(to right, black 0%, transparent 100%);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 1;
        }

        .welcome-container {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(26, 35, 126, 0.15);
            color: #1a237e;
            max-width: 400px;
            width: 90%;
            margin-left: 100px; /* Increased from 50px to 100px */
            position: relative;
            z-index: 2; /* Added to ensure container stays above the blur */
        }

        .welcome-container h1 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #1a237e;
        }

        .welcome-container p {
            font-size: 1rem;
            margin-bottom: 30px;
            color: #3949ab;
        }

        .welcome-container a {
            display: inline-block;
            margin: 10px;
            padding: 12px 24px;
            font-size: 0.9rem;
            font-weight: 500;
            color: white;
            background: #1a237e;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .welcome-container a:hover {
            background: #0d1440;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <h1>Welcome to myHCCCI</h1>
        <p>First-ever Social Networking Platform in the Campus.</p>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </div>
</body>
</html>
