<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $event_id = $_POST['event_id'];
    $department = $_POST['department'];

    // Get event image before deletion
    $sql = "SELECT image FROM events WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $event = $result->fetch_assoc();

    // Delete event image if exists
    if ($event['image']) {
        $image_path = "uploads/events/" . $event['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    // Delete the event
    $sql = "DELETE FROM events WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $event_id);
    $stmt->execute();

    // Properly format the redirect URL based on department name
    $redirect_url = '';
    switch ($department) {
        case 'Science & Technology':
            $redirect_url = 'science_tech.php';
            break;
        case 'Education':
            $redirect_url = 'education.php';
            break;
        case 'Business Administration':
            $redirect_url = 'business.php';
            break;
        default:
            $redirect_url = 'students.php';
    }

    header("Location: $redirect_url#events-section");
    exit();
}
?>
