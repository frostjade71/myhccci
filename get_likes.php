<?php
session_start();
include 'db.php';

if (isset($_GET['post_id'])) {
    $post_id = $conn->real_escape_string($_GET['post_id']);
    
    $sql = "SELECT users.id, users.firstname, users.middleinitial, users.lastname, users.profile_picture 
            FROM likes 
            JOIN users ON likes.user_id = users.id 
            WHERE likes.post_id = ?
            ORDER BY likes.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $likes = array();
    while ($row = $result->fetch_assoc()) {
        // Add concatenated name to the row
        $row['name'] = $row['firstname'] . ' ' . 
                      ($row['middleinitial'] ? $row['middleinitial'] . '. ' : '') . 
                      $row['lastname'];
        $likes[] = $row;
    }
    
    header('Content-Type: application/json');
    echo json_encode($likes);
}
