<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $post_id = $_POST['post_id'];

    // Check if already liked
    $check = $conn->query("SELECT * FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");
    
    if ($check->num_rows == 0) {
        // Add like
        $conn->query("INSERT INTO likes (user_id, post_id) VALUES ('$user_id', '$post_id')");
    } else {
        // Remove like
        $conn->query("DELETE FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");
    }

    // Get updated like count
    $like_count = $conn->query("SELECT COUNT(*) as count FROM likes WHERE post_id='$post_id'")->fetch_assoc()['count'];
    
    header('Content-Type: application/json');
    echo json_encode(['likes' => $like_count]);
    exit();
}
?>
