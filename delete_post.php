<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $post_id = $_POST['post_id'];
    $user_id = $_SESSION['user_id'];

    // Verify post exists and belongs to user before deletion
    $sql = "SELECT image FROM posts WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $post_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();

    if ($post) {
        // If post exists and has an image, delete the image file
        if ($post['image']) {
            $image_path = "uploads/" . $post['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        // Now delete the post and its associated data
        $sql = "DELETE FROM posts WHERE id = ? AND user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $post_id, $user_id);
        $stmt->execute();

        // Delete associated likes and comments
        $conn->query("DELETE FROM likes WHERE post_id = $post_id");
        $conn->query("DELETE FROM comments WHERE post_id = $post_id");
    }
}

header("Location: feeds.php");
exit();
?>
