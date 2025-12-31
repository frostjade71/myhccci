<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

// Add this helper function at the top
function getDepartmentFile($department) {
    switch($department) {
        case 'Science & Technology':
            return 'science_tech.php';
        case 'Education':
            return 'education.php';
        case 'Business Administration':
            return 'business.php';
        default:
            return 'students.php'; // Fallback to main directory
    }
}

$leftButtons = ''; // Removed back button from here
$rightButtons = '';
include 'includes/header.php';

// Get department and course from URL
$department = isset($_GET['dept']) ? $_GET['dept'] : null;
$courseCode = isset($_GET['course']) ? $_GET['course'] : null;

// Define department and course mappings (same as in students.php)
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

// Get course name
$courseName = '';
if ($department && $courseCode && isset($departments[$department][$courseCode])) {
    $courseName = $departments[$department][$courseCode];
}

// Get students
$students = [];
if ($courseCode) {
    $sql = "SELECT * FROM users WHERE course = ? ORDER BY lastname ASC, firstname ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $courseCode);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->num_rows; // Add this line to get the count of students
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= $courseName ?> Students | myHCCCI</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .course-info {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid var(--border-color);
        }

        .course-info h2 {
            color: var(--primary);
            margin: 0 0 5px 0;
        }

        .course-info p {
            color: var(--text-light);
            margin: 0;
        }

        .students-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            padding: 20px 0;
        }

        .back-nav {
            margin-bottom: 20px;
        }

        .back-nav .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            font-size: 0.9em;
            background: #0d47a1;
            color: white;
            border: none;
            border-radius: 4px;
            transition: all 0.3s ease;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .back-nav .btn:hover {
            transform: translateX(-5px);
            box-shadow: 0 4px 12px rgba(26, 35, 126, 0.2);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="back-nav">
                <a href="<?= getDepartmentFile($department) ?>" class="btn">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>

            <div class="course-info">
                <div class="course-header">
                    <h2 class="course-name"><?= htmlspecialchars($courseName) ?></h2>
                    <span class="students-count"><i class="fas fa-user-graduate"></i> <?= $count ?></span>
                </div>
                <p><?= htmlspecialchars($department) ?> Department</p>
            </div>

            <?php if ($result && $result->num_rows > 0): ?>
                <div class="students-grid">
                    <?php while ($student = $result->fetch_assoc()): ?>
                        <div class="student-card card">
                            <?php if ($student['profile_picture'] && file_exists("uploads/" . $student['profile_picture'])): ?>
                                <img src="uploads/<?= $student['profile_picture']; ?>" alt="<?= $student['firstname'] ?>" class="student-avatar">
                            <?php else: ?>
                                <img src="assets/images/nopic.jpeg" alt="<?= $student['firstname'] ?>" class="student-avatar">
                            <?php endif; ?>
                            <h3><?= $student['firstname'] . ' ' . ($student['middleinitial'] ? $student['middleinitial'] . '. ' : '') . $student['lastname'] ?></h3>
                            <a href="profile.php?id=<?= $student['id'] ?>" class="btn btn-primary">View Profile</a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    No students found in this course.
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
