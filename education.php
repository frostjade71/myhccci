<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$leftButtons = '';
$rightButtons = '';
$department = 'Education'; // Add this line

include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Education | myHCCCI</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dept-banner {
            height: 300px;
            background: linear-gradient(rgba(26, 35, 126, 0.8), rgba(26, 35, 126, 0.9)),
                        url('assets/images/teacher.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-bottom: 30px;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
        }

        .dept-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 150px;
            height: 150px;
            background: linear-gradient(315deg, transparent 50%, rgba(26, 35, 126, 0.2) 50%);
            transform: rotate(180deg);
        }

        .banner-content {
            z-index: 2;
            padding: 20px;
        }

        .banner-content h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .banner-content p {
            font-size: 1.1em;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .course-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .course-container {
            background: linear-gradient(145deg, var(--card-bg), var(--card-bg));
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 4px solid #3f51b5;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .course-container::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, transparent 50%, rgba(63, 81, 181, 0.1) 50%);
        }

        .course-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(63, 81, 181, 0.2);
        }

        .course-container.small {
            max-width: 300px;
            margin: 0 auto;
        }

        .course-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .students-count {
            background: var(--primary);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8em;
        }

        .view-btn {
            display: inline-block;
            padding: 6px 12px;  /* Reduced from 8px 16px */
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 4px;  /* Reduced from 6px */
            transition: transform 0.2s;
            margin-top: 10px;  /* Reduced from 15px */
            font-size: 0.8em;  /* Reduced from 0.9em */
        }

        .view-btn:hover {
            transform: translateY(-2px);
        }

        .no-students {
            text-align: center;
            padding: 20px;
            color: var(--text-light);
            font-style: italic;
        }

        /* Education Back Button Styles */
        .back-nav {
            margin-bottom: 20px;
        }

        .back-nav .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            font-size: 0.9em;
            background: #0d47a1; /* Slightly darker blue */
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

        /* Add event form styles */
        .post-event-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9em;
        }

        .post-event-form {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: none;
        }

        .post-event-form .form-group {
            margin-bottom: 15px;
        }

        .event-image-preview {
            max-width: 200px;
            margin-top: 10px;
            border-radius: 8px;
            display: none;
        }

        /* Add missing event styles */
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .event-card {
            background: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s ease;
            border: 1px solid var(--border-color);
            position: relative;
        }

        .event-card:hover {
            transform: translateY(-5px);
        }

        .event-image {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .event-content {
            padding: 20px;
        }

        .event-date {
            color: var(--text-light);
            font-size: 0.9em;
            margin-bottom: 8px;
        }

        .event-title {
            color: var(--text);
            margin: 0 0 10px 0;
            font-size: 1.1em;
        }

        .event-description {
            color: var(--text-light);
            font-size: 0.9em;
            margin: 0;
            line-height: 1.5;
        }

        /* Add/Update Events Section Styles */
        .events-section {
            margin: 30px 0;
        }

        .events-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* Add delete button styles */
        .event-delete-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(220, 53, 69, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .event-card:hover .event-delete-btn {
            opacity: 1;
        }

        .event-delete-btn:hover {
            background: #dc3545;
            transform: scale(1.1);
        }

        /* Delete Warning Modal Styles */
        .delete-event-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .delete-event-content {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            width: 90%;
            max-width: 400px;
            text-align: center;
        }

        .delete-event-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="back-nav">
                <a href="students.php" class="btn">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
            <div class="dept-banner">
                <div class="banner-content">
                    <h1>Education</h1>
                    <p>Shaping the future through excellence in teaching and education</p>
                </div>
            </div>

            <div class="events-section" id="events-section">
                <div class="events-header">
                    <h2>Recent Events</h2>
                    <button class="post-event-btn" onclick="toggleEventForm()">
                        <i class="fas fa-plus"></i> Post Event
                    </button>
                </div>

                <form action="post_event.php" method="POST" enctype="multipart/form-data" class="post-event-form" id="eventForm">
                    <input type="hidden" name="department" value="Education">
                    <div class="form-group">
                        <label>Event Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Event Date</label>
                        <input type="date" name="event_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Event Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
                        <img id="imagePreview" class="event-image-preview">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Post Event</button>
                        <button type="button" class="btn" onclick="toggleEventForm()">Cancel</button>
                    </div>
                </form>

                <div class="events-grid">
                    <?php
                    $sql = "SELECT * FROM events WHERE department = 'Education' ORDER BY event_date DESC LIMIT 3";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while ($event = $result->fetch_assoc()) {
                            ?>
                            <div class="event-card">
                                <?php if ($event['image']): ?>
                                    <img src="uploads/events/<?= $event['image'] ?>" alt="<?= $event['title'] ?>" class="event-image">
                                <?php endif; ?>
                                <button class="event-delete-btn" onclick="showDeleteEventWarning(<?= $event['id'] ?>, 'Education')">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <div class="event-content">
                                    <div class="event-date">
                                        <i class="fas fa-calendar-alt"></i>
                                        <?= date('F d, Y', strtotime($event['event_date'])) ?>
                                    </div>
                                    <h3 class="event-title"><?= $event['title'] ?></h3>
                                    <p class="event-description"><?= $event['description'] ?></p>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<p>No recent events.</p>';
                    }
                    ?>
                </div>
            </div>

            <div class="course-section">
                <?php
                $courses = [
                    'BPED' => 'Bachelor of Physical Education',
                    'BEED' => 'Bachelor of Elementary Education',
                    'BSED-E' => 'BSED Major in English',
                    'BSED-F' => 'BSED Major in Filipino',
                    'BSED-M' => 'BSED Major in Mathematics'
                ];

                foreach ($courses as $courseCode => $courseName):
                    $sql = "SELECT COUNT(*) as count FROM users WHERE course = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $courseCode);
                    $stmt->execute();
                    $count = $stmt->get_result()->fetch_assoc()['count'];
                ?>
                <div class="course-container">
                    <div class="course-header">
                        <h2 class="course-name"><?= $courseName ?></h2>
                        <span class="student-counter"><i class="fas fa-user-graduate"></i><span><?= $count ?></span></span>
                    </div>
                    <?php if ($count > 0): ?>
                        <a href="view_students.php?dept=<?= urlencode('Education') ?>&course=<?= $courseCode ?>" class="view-btn">
                            View Students
                        </a>
                    <?php else: ?>
                        <div class="no-students">No enrolled students</div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
    <!-- Add Delete Event Warning Modal -->
    <div id="deleteEventModal" class="delete-event-modal">
        <div class="delete-event-content">
            <h3>Delete Event</h3>
            <p>Are you sure you want to delete this event?</p>
            <div class="delete-event-actions">
                <form id="deleteEventForm" action="delete_event.php" method="POST">
                    <input type="hidden" name="event_id" id="deleteEventId">
                    <input type="hidden" name="department" id="deleteDepartment">
                    <button type="button" class="btn btn-secondary" onclick="hideDeleteEventWarning()">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleEventForm() {
            const form = document.getElementById('eventForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function showDeleteEventWarning(eventId, department) {
            const modal = document.getElementById('deleteEventModal');
            document.getElementById('deleteEventId').value = eventId;
            document.getElementById('deleteDepartment').value = department;
            modal.style.display = 'flex';
        }

        function hideDeleteEventWarning() {
            document.getElementById('deleteEventModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deleteEventModal');
            if (event.target == modal) {
                hideDeleteEventWarning();
            }
        }
    </script>
</body>
</html>
