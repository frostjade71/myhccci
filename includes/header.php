<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myHCCCI</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #1a237e;
            color: #ffffff;
            padding: 12px 24px;
            box-shadow: 0 2px 8px rgba(26, 35, 126, 0.15);
        }
        .header a {
            color: #ffffff;
            text-decoration: none;
            margin: 0 10px;
            font-weight: 500;
            font-size: 14px;
        }
        .header a:hover {
            color: #e8eaf6;
        }
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(26, 35, 126, 0.08);
        }
        .nav-brand h1 {
            color: #1a237e;
            font-size: 24px;
            margin: 0;
        }
        .brand-container {
            display: flex;
            align-items: center;
        }
        .brand-logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-content">
                <div class="nav-left">
                    <div class="nav-brand">
                        <div class="brand-container">
                            <img src="includes/headerlogo.png" alt="HCCCI Logo" class="brand-logo">
                            <h1>myHCCCI</h1>
                        </div>
                    </div>
                    <?php if (isset($leftButtons)) echo $leftButtons; ?>
                </div>
                <div class="nav-right">
                    <?php if (isset($rightButtons)) echo $rightButtons; ?>
                    <button class="theme-toggle" id="themeToggle">
                        <i class="fas fa-moon"></i>
                    </button>
                    <a href="profile.php" class="profile-link" title="Go to Profile">
                        <?php 
                        // Get current user's profile picture from database
                        $stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id = ?");
                        $stmt->bind_param("i", $_SESSION['user_id']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $user_profile = $result->fetch_assoc();
                        
                        if (!empty($user_profile['profile_picture']) && file_exists("uploads/" . $user_profile['profile_picture'])): ?>
                            <img src="uploads/<?= htmlspecialchars($user_profile['profile_picture']); ?>" alt="Profile Picture">
                        <?php else: ?>
                            <img src="assets/images/nopic.jpeg" alt="Default Profile Picture">
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <script>
        // Theme toggle functionality
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        const icon = themeToggle.querySelector('i');

        // Check for saved theme preference
        const savedTheme = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-theme', savedTheme);
        updateIcon(savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        });

        function updateIcon(theme) {
            icon.className = theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
        }
    </script>
</body>
</html>
