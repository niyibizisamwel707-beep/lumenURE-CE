<?php
$message = "";

// Database connection
$con = new mysqli('localhost', 'root', '', 'lumen_christ');
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// Handle form submission
if(isset($_POST['submit'])){
    $title = $con->real_escape_string($_POST['title']);
    $description = $con->real_escape_string($_POST['description']);
    $user_id = $con->real_escape_string($_POST['user_id']); // input by uploader
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if(in_array($ext, $allowed)){
            if(!is_dir('uploads')) mkdir('uploads', 0755, true);
            $newName = 'uploads/'.time().'_'.basename($filename);
            if(move_uploaded_file($_FILES['image']['tmp_name'], $newName)){
                $sql = "INSERT INTO gallery (gallery_title, discription, gallery_path, user_id) 
                        VALUES ('$title','$description','$newName', '$user_id')";
                if($con->query($sql)){
                    $message = "Image uploaded successfully!";
                } else { $message = "Database error: ".$con->error; }
            } else { $message = "Failed to move uploaded file."; }
        } else { $message = "Invalid file type. Only JPG, PNG, GIF, WEBP allowed."; }
    } else { $message = "Please select an image to upload."; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Image Registration - Lumen Christi Choir</title>
<style>
body { font-family: Arial, sans-serif; background:#14c9d2; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
.container { background:#fff; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.2); width:350px; }
.container h2 { text-align:center; margin-bottom:20px; color:#24054E; }
input[type="text"], textarea { width:100%; padding:10px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc; }
input[type="number"] { width:100%; padding:10px; margin-bottom:15px; border-radius:8px; border:1px solid #ccc; }
input[type="file"] { margin-bottom:15px; }
button { width:100%; padding:10px; background:#07a4c3; color:#fff; font-weight:bold; border:none; border-radius:10px; cursor:pointer; transition:0.3s; }
button:hover { background:#f7c04a; color:#000; }
.message { text-align:center; margin-bottom:15px; color:green; font-weight:bold; }
.error { text-align:center; margin-bottom:15px; color:red; font-weight:bold; }
</style>
</head>
<body>

<div class="container">
    <h2>Register Image</h2>
    <?php if($message) echo '<div class="message">'.$message.'</div>'; ?>
    <form id="imageForm" method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Image Title" required>
        <textarea name="description" rows="3" placeholder="Image Description (optional)"></textarea>
        <input type="number" name="user_id" placeholder="Uploader ID" required>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit" name="submit">Upload Image</button>
    </form>
</div>

<script>
// Client-side validation
document.getElementById('imageForm').addEventListener('submit', function(e){
    const fileInput = this.image;
    const allowed = ['image/jpeg','image/png','image/gif','image/webp'];
    if(fileInput.files.length === 0){
        alert("Please select an image to upload.");
        e.preventDefault();
        return;
    }
    if(!allowed.includes(fileInput.files[0].type)){
        alert("Invalid file type. Only JPG, PNG, GIF, WEBP allowed.");
        e.preventDefault();
        return;
    }
});
</script>

</body>
</html>
