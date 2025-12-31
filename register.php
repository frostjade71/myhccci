<?php
include 'db.php';

$success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
    $middleinitial = $_POST['middleinitial'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $course = $_POST['course'];

    $sql = "INSERT INTO users (firstname, middleinitial, lastname, email, password, course) VALUES ('$firstname', '$middleinitial', '$lastname', '$email', '$password', '$course')";
    if ($conn->query($sql) === TRUE) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register | myHCCCI</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center; 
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
            width: 100%;  /* Changed from 75% to 100% */
            height: 100%;
            background: linear-gradient(
                to right,
                rgba(13, 20, 64, 0.95) 0%,
                rgba(26, 35, 126, 0.6) 50%,  /* Adjusted gradient */
                rgba(13, 20, 64, 0.95) 100%  /* Changed final color */
            );
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 1;
        }

        .container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 500px;  /* Reduced from 600px for better form width */
            margin: 0 auto;    /* Center the container */
        }

        .auth-container {
            width: 100%;
        }

        .auth-card {
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px 40px;
            box-shadow: 0 8px 32px rgba(26, 35, 126, 0.15);
            margin-top: -50px;  /* Add this to move content up */
        }

        .auth-card h2 {
            margin-top: 0;  /* Add this to remove top margin of heading */
            margin-bottom: 5px;  /* Add this for less space between heading and welcome text */
        }

        .auth-card p {
            margin-top: 0;  /* Add this to reduce space after welcome text */
            margin-bottom: 20px;
        }

        .auth-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group:last-child {
            grid-column: 1 / -1;
        }

        .auth-form button {
            grid-column: 1 / -1;
            margin-top: 10px;
        }

        @media (max-width: 600px) {
            .auth-form {
                grid-template-columns: 1fr;
            }
        }

        /* Add these styles for the success modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            animation: slideIn 0.3s ease-out;
        }

        .modal-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        [data-theme="dark"] .modal-content {
            background: var(--card-bg);
            color: var(--text);
        }
    </style>
</head>
<body>
    <!-- Add the success modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-check-circle" style="color: #28a745; font-size: 24px;"></i>
                <h3 style="color: #28a745; margin: 10px 0;">Success!</h3>
            </div>
            <p>Your account has been created successfully!</p>
            <button onclick="window.location.href='login.php'" class="btn btn-primary" style="margin-top: 20px;">
                Press to continue
            </button>
        </div>
    </div>

    <div class="container">
        <div class="auth-container">
            <div class="auth-card card">
                <h2>Create Account</h2>
                <p>Welcome Students !</p>
                
                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <input type="text" name="firstname" placeholder="First Name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="middleinitial" placeholder="Middle Initial" class="form-control" maxlength="1">
                    </div>
                    <div class="form-group">
                        <input type="text" name="lastname" placeholder="Last Name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email Address" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <select name="course" class="form-control" required>
                            <option value="">Select Course</option>
                            <optgroup label="Science & Technology">
                                <option value="BSCS">BS Computer Science</option>
                            </optgroup>
                            <optgroup label="Education">
                                <option value="BPED">Bachelor of Physical Education</option>
                                <option value="BEED">Bachelor of Elementary Education</option>
                                <option value="BSED-E">BSED Major in English</option>
                                <option value="BSED-F">BSED Major in Filipino</option>
                                <option value="BSED-M">BSED Major in Mathematics</option>
                            </optgroup>
                            <optgroup label="Business Administration">
                                <option value="BSBA-F">BSBA Financial Management</option>
                                <option value="BSBA-M">BSBA Marketing Management</option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Create Account</button>
                </form>
                
                <p class="auth-footer">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Add this after your existing script
        <?php if ($success): ?>
            document.getElementById('successModal').style.display = 'flex';
        <?php endif; ?>
    </script>
</body>
</html>
