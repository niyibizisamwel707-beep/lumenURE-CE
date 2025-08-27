<?php
// Database connection
$con = new mysqli("localhost", "root", "", "lumen_christ");
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

$search = isset($_GET['search']) ? $con->real_escape_string($_GET['search']) : "";
$sql = "SELECT * FROM events 
        WHERE event_title LIKE '%$search%' 
           OR event_type LIKE '%$search%' 
           OR location LIKE '%$search%' 
        ORDER BY event_date DESC";
$result = $con->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Events</title>
    <style>
        body { background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                url("https://plus.unsplash.com/premium_photo-1729851529169-ff42fbf39103?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8Y2h1cmNoJTIwY2hvaXJ8ZW58MHx8MHx8fDA%3D") 
                no-repeat center center/cover;}
        .search-box { display:flex; gap:10px; margin-bottom:20px; }
        .search-box input { flex:1; padding:10px; font-size:16px; }
        .search-box button { padding:10px 20px; font-size:16px; cursor:pointer; background:green; color:white; border:none; }
        .event-item { background:white; padding:15px; margin-bottom:15px; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.2); }
        .event-item h3 { margin:0 0 5px; color:green; }
        .event-item p { margin:3px 0; color:#444; }
    </style>
</head>
<body>
    <h1>🎉 Events</h1>
    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search events by title, type, or location..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>

    <?php
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<div class='event-item'>";
        echo "<h3>".htmlspecialchars($row['event_title'])."</h3>";

        // Display event_media properly
        $mediaFile = htmlspecialchars($row['event_media']);
        $ext = strtolower(pathinfo($mediaFile, PATHINFO_EXTENSION));

        if(in_array($ext, ['jpg','jpeg','png','gif','webp'])){
            // Show image
            echo "<img src='uploads/$mediaFile' alt='Event Media' style='max-width:100%; height:auto; border-radius:8px; margin-bottom:10px;'>";
        } elseif(in_array($ext, ['mp4','webm','ogg'])){
            // Show video
            echo "<video controls style='max-width:100%; border-radius:8px; margin-bottom:10px;'>
                    <source src='uploads/$mediaFile' type='video/$ext'>
                    Your browser does not support the video tag.
                  </video>";
        } elseif(in_array($ext, ['mp3','wav','ogg'])){
            // Show audio
            echo "<audio controls style='width:100%; margin-bottom:10px;'>
                    <source src='uploads/$mediaFile' type='audio/$ext'>
                    Your browser does not support the audio element.
                  </audio>";
        } else {
            // Just show the file name as fallback
            echo "<p>File: $mediaFile</p>";
        }

        echo "<p><strong></strong> ".htmlspecialchars($row['event_type'])."</p>";
        echo "<p><strong></strong> ".htmlspecialchars($row['location'])."</p>";
        echo "<p><strong></strong> ".htmlspecialchars($row['event_date'])."</p>";
        echo "</div>";
    }
} else {
    echo "<p>No events found.</p>";
}
?>
</body>
</html>
