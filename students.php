<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$leftButtons = '';
$rightButtons = '';
include 'includes/header.php';

// Define department and course mappings
$departments = [
    'Science & Technology' => ['BSCS' => 'BS Computer Science'],
    'Education' => [
        'BPED' => 'Bachelor of Physical Education',
        'BEED' => 'Bachelor of Elementary Education',
        'BSED-E' => 'BSED Major in English',
        'BSED-F' => 'BSED Major in Filipino',
        'BSED-M' => 'BSED Major in Mathematics'
    ],
    'Business Administration' => [
        'BSBA-F' => 'BSBA Financial Management',
        'BSBA-M' => 'BSBA Marketing Management'
    ]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Students | myHCCCI</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        .departments-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .department-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            transition: transform 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .department-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
            opacity: 0.15;
            background-size: cover;
            background-position: center;
            transition: opacity 0.3s ease;
        }

        .department-card:hover::before {
            opacity: 0.25;
        }

        .department-card.science-tech::before {
            background-image: url('assets/images/prog.jpg');
        }

        .department-card.education::before {
            background-image: url('assets/images/teacher.jpg');
        }

        .department-card.business::before {
            background-image: url('assets/images/business.jpg');
        }

        .department-card:hover {
            transform: translateY(-5px);
        }

        .department-header {
            color: var(--primary);
            font-size: 1.4em;
            margin-bottom: 20px;
            padding: 12px;
            border: none;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            display: block;
            font-family: 'Poppins', sans-serif;
            letter-spacing: 0.5px;
        }

        [data-theme="dark"] .department-header {
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
        }

        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .courses-grid a {
            text-decoration: none;  /* Add this to remove underline */
        }

        .course-card {
            background: var(--secondary);
            border-radius: 8px;
            padding: 12px;  /* Reduced from 15px */
            transition: transform 0.2s ease;
            text-decoration: none;
        }

        .course-card:hover {
            transform: translateY(-3px);
        }

        .course-header {
            color: var(--text);
            font-size: 0.9em;  /* Reduced from 1.1em */
            margin: 0;  /* Remove margin */
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;  /* Added for better spacing */
            padding: 4px 0;  /* Add some vertical padding */
        }

        .course-header span {
            font-size: 0.85em;  /* Added smaller font size */
        }

        .course-header i {
            font-size: 0.8em;  /* Added smaller icon size */
        }

        .students-count {
            font-size: 0.8em;
            color: var(--text-light);
            background: var(--card-bg);
            padding: 4px 8px;
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <h2>The Departments</h2>
            
            <div class="departments-grid">
                <?php foreach ($departments as $department => $courses): 
                    // Get department class
                    $deptClass = '';
                    switch($department) {
                        case 'Science & Technology':
                            $deptClass = 'science-tech';
                            break;
                        case 'Education':
                            $deptClass = 'education';
                            break;
                        case 'Business Administration':
                            $deptClass = 'business';
                            break;
                    }
                ?>
                    <div class="department-card <?= $deptClass ?>">
                        <h3 class="department-header">
                            <?= $department ?>
                        </h3>
                        
                        <div class="courses-grid">
                            <?php 
                            if ($department === 'Science & Technology'): ?>
                                <a href="science_tech.php" class="course-card">
                                    <div class="course-header">
                                        <span>View Department</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                </a>
                            <?php elseif ($department === 'Education'): ?>
                                <a href="education.php" class="course-card">
                                    <div class="course-header">
                                        <span>View Department</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                </a>
                            <?php elseif ($department === 'Business Administration'): ?>
                                <a href="business.php" class="course-card">
                                    <div class="course-header">
                                        <span>View Department</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
