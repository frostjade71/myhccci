<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$leftButtons = '';
$rightButtons = '';
include 'includes/header.php';

// Get user info for personalized welcome
$user_id = $_SESSION['user_id'];
$user_query = "SELECT firstname, middleinitial, lastname, course FROM users WHERE id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

// Update how the name is displayed
$fullname = $user['firstname'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard | myHCCCI</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .welcome-banner {
            background: linear-gradient(135deg, #0a1236 40%, #1a237e 65%, #ffd700);  /* Adjusted medium blue section */
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(var(--primary-rgb), 0.2);
        }

        .welcome-banner h1 {
            margin: 0;
            font-size: 2em;
            margin-bottom: 10px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .feature-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            transition: transform 0.3s ease;
            border: 1px solid var(--border-color);
            cursor: pointer;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 24px;
        }

        .feature-card h3 {
            margin: 0 0 10px 0;
            color: var(--text);
        }

        .feature-card p {
            color: var(--text-light);
            margin: 0 0 15px 0;
            font-size: 0.9em;
        }

        .stats-container {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            text-align: center;
        }

        .stat-item h4 {
            margin: 0;
            color: var(--text-light);
            font-size: 0.9em;
            text-transform: uppercase;
        }

        .stat-item p {
            margin: 5px 0 0 0;
            font-size: 1.5em;
            color: var(--primary);
            font-weight: bold;
        }

        .feature-link {
            display: inline-block;
            padding: 8px 20px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.9em;
            transition: background 0.3s ease;
        }

        .feature-link:hover {
            background: var(--dark);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="welcome-banner">
                <h1>Welcome back, <?php echo htmlspecialchars($fullname); ?></h1>
                <p><?php echo htmlspecialchars($user['course']); ?> Student</p>
            </div>

            <?php
            // Get statistics
            $total_students = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
            $total_posts = $conn->query("SELECT COUNT(*) as count FROM posts")->fetch_assoc()['count'];
            $total_interactions = $conn->query("SELECT (SELECT COUNT(*) FROM likes) + (SELECT COUNT(*) FROM comments) as count")->fetch_assoc()['count'];
            ?>

            <div class="stats-container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <h4>Total Students</h4>
                        <p class="counter" data-target="<?php echo $total_students; ?>">0</p>
                    </div>
                    <div class="stat-item">
                        <h4>Total Posts</h4>
                        <p class="counter" data-target="<?php echo $total_posts; ?>">0</p>
                    </div>
                    <div class="stat-item">
                        <h4>Interactions</h4>
                        <p class="counter" data-target="<?php echo $total_interactions; ?>">0</p>
                    </div>
                </div>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-rss"></i>
                    </div>
                    <h3>News Feed</h3>
                    <p>Stay updated with the latest posts from your fellow students.</p>
                    <a href="feeds.php" class="feature-link">View Feed</a>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Departments</h3>
                        <p>Explore different departments and their courses.</p>
                        <a href="students.php" class="feature-link">View Departments</a>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3>Your Profile</h3>
                    <p>Manage your profile and customize your information.</p>
                    <a href="profile.php" class="feature-link">View Profile</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.counter');
            const speed = 1000; // Increased from 200 to 1000 for slower counting
            let hasStarted = {};

            const startCounting = (counter) => {
                const target = +counter.getAttribute('data-target');
                counter.textContent = '0';
                const increment = target / speed;

                const updateCount = () => {
                    const count = +counter.innerText;
                    if (count < target) {
                        counter.innerText = Math.ceil(count + increment);
                        setTimeout(updateCount, 20); // Added delay between increments (20ms)
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
            };

            document.querySelectorAll('.stat-item').forEach(item => {
                const counter = item.querySelector('.counter');
                const target = counter.getAttribute('data-target');
                counter.textContent = target;

                item.addEventListener('mouseenter', () => {
                    startCounting(counter);
                });
            });
        });
    </script>
</body>
</html>
