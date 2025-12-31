<?php
include 'db.php';

if (isset($_GET['term'])) {
    $term = $conn->real_escape_string($_GET['term']);
    $sql = "SELECT id, firstname, middleinitial, lastname, profile_picture FROM users 
            WHERE firstname LIKE '%$term%' 
            OR middleinitial LIKE '%$term%'
            OR lastname LIKE '%$term%'
            OR email LIKE '%$term%'
            LIMIT 5";
    
    $result = $conn->query($sql);
    $students = array();
    
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    
    header('Content-Type: application/json');
    echo json_encode($students);
}
?>
