<?php
// Database connection
$con = new mysqli('localhost', 'root', '', 'lumen_christ');
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Collect form data safely
$title = $_POST['title'] ?? '';
$location = $_POST['location'] ?? '';
$type = $_POST['type'] ?? '';
$publisher_id = $_POST['leader_id'] ?? '';
// Handle file upload
$target_dir = "uploads/"; // Ensure folder exists
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

if (isset($_FILES['media']) && $_FILES['media']['error'] === 0) {
    $media_file = $_FILES['media']['name'];
    $newFileName = time() . "_" . basename($media_file); // unique name
    $target_file = $target_dir . $newFileName;
    $media_type = $_FILES['media']['type'];

    if (move_uploaded_file($_FILES['media']['tmp_name'], $target_file)) {
        // Insert into database
        $stmt = $con->prepare("INSERT INTO events (event_title, location, event_type, event_media, publisher_id, media_type) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $title, $location, $type, $newFileName, $publisher_id, $media_type);

        if ($stmt->execute()) {
            echo "✅ Event registered successfully!";
        } else {
            echo "❌ Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "❌ Error uploading media file.";
    }
} else {
    echo "❌ No file uploaded or upload error.";
}

$con->close();
?>
