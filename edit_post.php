<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $post_id = $_POST['post_id'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    // Verify post ownership
    $check_sql = "SELECT user_id FROM posts WHERE id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $post_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $post = $result->fetch_assoc();

    if ($post && $post['user_id'] == $user_id) {
        // Update the post
        $update_sql = "UPDATE posts SET content = ? WHERE id = ? AND user_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sii", $content, $post_id, $user_id);
        $update_stmt->execute();
    }
}

header("Location: feeds.php");
exit();
?>
