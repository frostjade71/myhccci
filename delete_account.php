<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    // Delete user's posts and associated likes/comments
    $conn->query("DELETE FROM likes WHERE post_id IN (SELECT id FROM posts WHERE user_id = $user_id)");
    $conn->query("DELETE FROM comments WHERE post_id IN (SELECT id FROM posts WHERE user_id = $user_id)");
    $conn->query("DELETE FROM posts WHERE user_id = $user_id");
    
    // Delete user's likes and comments on other posts
    $conn->query("DELETE FROM likes WHERE user_id = $user_id");
    $conn->query("DELETE FROM comments WHERE user_id = $user_id");
    
    // Delete profile picture
    $stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user['profile_picture'] && file_exists("uploads/" . $user['profile_picture'])) {
        unlink("uploads/" . $user['profile_picture']);
    }
    
    // Delete user account
    $conn->query("DELETE FROM users WHERE id = $user_id");
    
    // Clear session and redirect
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
