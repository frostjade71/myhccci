<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $department = $_POST['department'];
    $image = NULL;

    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "uploads/events/";
        
        // Create events directory if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);
    }

    $sql = "INSERT INTO events (title, description, event_date, department, image) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $title, $description, $event_date, $department, $image);
    
    if ($stmt->execute()) {
        // Determine redirect URL based on department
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
    } else {
        echo "Error creating event: " . $stmt->error;
        exit();
    }
}
?>
