<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Get current profile picture
    $stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    // Delete the file if it exists
    if ($user['profile_picture'] && file_exists("uploads/" . $user['profile_picture'])) {
        unlink("uploads/" . $user['profile_picture']);
    }
    
    // Update database to remove profile picture reference
    $stmt = $conn->prepare("UPDATE users SET profile_picture = NULL WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    // Redirect back to profile
    header("Location: profile.php");
    exit();
}
?>
