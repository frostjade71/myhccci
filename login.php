<?php
session_start();
include 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "No account found with this email!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | myHCCCI</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image: url('images/indexbg.jpg');
            background-size: cover;
            background-position: center 80%;
            background-repeat: no-repeat;
            background-attachment: fixed;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 75%;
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

        .container {
            position: relative;
            z-index: 2;
            margin-left: 100px;
        }

        .auth-container {
            max-width: 450px;  /* Changed from 400px */
            margin: 0;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            box-shadow: 0 8px 32px rgba(26, 35, 126, 0.15);
        }

        .auth-card h2 {
            color: #1a237e;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .auth-card p {
            color: #3949ab;
            margin-bottom: 30px;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid transparent;
            border-radius: 4px;
            display: none;
            animation: fadeIn 0.3s ease;
            font-size: 0.85rem;  /* Smaller font size */
        }

        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            opacity: 0.9;  /* Slightly transparent */
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); } 
            75% { transform: translateX(5px); }  
        }

        .shake {
            animation: shake 0.4s ease-in-out;   
        }

        .password-container {
            position: relative;
            width: 100%;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        /* Adjust password input to accommodate the icon */
        input[type="password"],
        input[type="text"] {
            padding-right: 35px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-container">
            <div class="auth-card card">
                <h2>Welcome Back</h2>
                <p>Please login to continue</p>
                
                <div id="errorAlert" class="alert alert-error"></div>
                
                <form method="POST" class="auth-form" id="loginForm">
                    <input type="email" name="email" placeholder="Email" class="form-control" required>
                    <div class="password-container">
                        <input type="password" name="password" id="password" placeholder="Password" class="form-control" required>
                        <span class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
                
                <p class="auth-footer">
                    Don't have an account? <a href="register.php">Register here</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Display error message if exists
        <?php if ($error): ?>
            const errorAlert = document.getElementById('errorAlert');
            errorAlert.style.display = 'block';
            errorAlert.textContent = <?php echo json_encode($error); ?>;
            errorAlert.classList.add('shake');
            
            // Only shake the alert, not the entire form
            setTimeout(() => {
                errorAlert.classList.remove('shake');
            }, 400);
        <?php endif; ?>

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.querySelector('.password-toggle');
            const icon = toggleBtn.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
    </script>
</body>
</html>
