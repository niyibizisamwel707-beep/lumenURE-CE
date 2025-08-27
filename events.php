<!DOCTYPE html>
<html>
<head>
    <title>LUMEN_CHRIST CELEMONY REGISTER</title>
    <style>
        body { background-color: #3737e7; font-family: Arial, sans-serif; }
        .head { background-color: #008000; padding: 20px; text-align: center; border-radius: 20px; }
        .head h1 { color: black; font-size: 35px; margin: 0; }
        .form-container { color: brown; padding: 35px; width: 50%; border-radius: 20px; box-shadow: 0 0 10px rgb(0,255,8); background-color: rgb(105,4,85); margin: 50px auto; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 5px; color: white; font-size: 25px; font-weight: bold; }
        .form-group input { width: 100%; padding: 8px; border-radius: 8px; border: none; font-weight: bold; }
        button { display: block; margin: 20px auto; padding: 10px 20px; background-color: white; color: deeppink; border: 2px solid deeppink; border-radius: 25px; font-size: 16px; font-weight: bold; cursor: pointer; transition: all 0.3s ease; }
        button:hover { background-color: red; color: white; }
        .custom-file-upload { display: inline-block; padding: 8px 12px; cursor: pointer; background-color: #007BFF; color: white; border-radius: 5px; }
        #file-chosen { margin-left: 10px; color: white; font-weight: bold; }
        .message { text-align: center; font-size: 18px; margin: 10px 0; color: yellow; }
        .error { color: red; }
        .success { color: lightgreen; }
    </style>
</head>
<body>

<div class="head">
    <h1>LUMEN_CHRIST CELEMONY REGISTER</h1>
</div>

<div class="form-container">
    <?php if ($errorMsg) echo "<div class='message error'>$errorMsg</div>"; ?>
    <?php if ($uploadSuccess) echo "<div class='message success'>$uploadSuccess</div>"; ?>
    <form id="eventForm" action=" EVENTSCONN.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" placeholder="event title" required>
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" name="location" placeholder="location that takes place" required>
        </div>
        <div class="form-group">
            <label for="type">Event_type</label>
            <input type="text" name="type" placeholder="type here....." required>
        </div>
        <div class="form-group">
            <label for="media">Event_media</label>
            <input type="file" id="media" name="media" accept="video/*,audio/*,image/*" required hidden>
            <label for="media" class="custom-file-upload">Choose File</label>
            <span id="file-chosen">No file chosen</span>
        </div>
        <input type="hidden" name="publisher_id" value="<?php echo htmlspecialchars($leader_id); ?>">

        <div class="button">
            <button type="submit">Send</button>
        </div>
    </form>
</div>

<script>
const fileInput = document.getElementById("media");
const fileChosen = document.getElementById("file-chosen");

// Display selected filename immediately
fileInput.addEventListener("change", function(){
    fileChosen.textContent = this.files[0] ? this.files[0].name : "No file chosen";
});

// Validate file type and size before submit (client-side)
document.getElementById("eventForm").addEventListener("submit", function(event) {
    const file = fileInput.files[0];
    if (file) {
        const allowedTypes = ["image/", "video/", "audio/"];
        const maxSize = 2 * 1024 * 1024 * 1024; // 2GB
        const isValidType = allowedTypes.some(type => file.type.startsWith(type));
        if (!isValidType) {
            alert("Invalid file type! Only image, video, or audio allowed.");
            event.preventDefault();
        } else if (file.size > maxSize) {
            alert("File too large! Maximum size is 2GB.");
            event.preventDefault();
        }
    } else {
        alert("Please select a file.");
        event.preventDefault();
    }
});
</script>

</body>
</html>
