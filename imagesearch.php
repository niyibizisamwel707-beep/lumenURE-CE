<?php
// -------------------------
// Database connection
// -------------------------
$con = new mysqli("localhost", "root", "", "lumen_christ");
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

$search = isset($_GET['search']) ? $con->real_escape_string($_GET['search']) : "";

// Allowed extensions
$imageExtensions = ['jpg','jpeg','png','gif','webp'];
$audioExtensions = ['mp3','wav','ogg'];
$videoExtensions = ['mp4','webm','ogg'];

// -------------------------
// Initialize results
// -------------------------
$images = $musics = $videos = $events = $announcements = [];

// -------------------------
// Search functionality
// -------------------------
if($search !== "") {
    // Gallery
    $res = $con->query("SELECT * FROM gallery WHERE gallery_title LIKE '%$search%' ORDER BY gallery_id DESC");
    while($row = $res->fetch_assoc()){ $images[] = $row; }

    // Musics
    $res = $con->query("SELECT * FROM musics WHERE music_title LIKE '%$search%' ORDER BY music_id DESC");
    while($row = $res->fetch_assoc()){ $musics[] = $row; }

    // Videos
    $res = $con->query("SELECT * FROM videos WHERE video_title LIKE '%$search%' ORDER BY video_id DESC");
    while($row = $res->fetch_assoc()){ $videos[] = $row; }

    // Events
    $res = $con->query("SELECT * FROM events 
                        WHERE event_title LIKE '%$search%' 
                           OR event_type LIKE '%$search%' 
                           OR location LIKE '%$search%' 
                        ORDER BY event_date DESC");
    while($row = $res->fetch_assoc()){ $events[] = $row; }

    // Announcements
    $res = $con->query("SELECT * FROM announcement WHERE title LIKE '%$search%' OR details LIKE '%$search%' ORDER BY announcement_id DESC");
    while($row = $res->fetch_assoc()){ $announcements[] = $row; }
}

// -------------------------
// Recent items (latest 4)
// -------------------------
$recentImages = $con->query("
    SELECT gallery_title AS title, gallery_path AS path FROM gallery
    UNION
    SELECT event_title AS title, event_media AS path FROM events WHERE event_media IS NOT NULL
    ORDER BY title DESC
    LIMIT 4
")->fetch_all(MYSQLI_ASSOC);

$recentMusics = $con->query("SELECT * FROM musics ORDER BY music_id DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC);
$recentEvents = $con->query("SELECT * FROM events ORDER BY event_date DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC);
$recentAnnouncements = $con->query("SELECT * FROM announcement ORDER BY announcement_id DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Search & Recents</title>
<style>
body{ font-family: Arial, sans-serif; background:#f5f5f5; padding:20px; }
h2{ margin-top:40px; color:#333; }
.results{ display:grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr)); gap:20px; margin-top:15px; }
.results img, .results video, .results audio { width:100%; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.2); }
.results a img { cursor: pointer; transition: transform 0.2s; }
.results a img:hover { transform: scale(1.05); }
.card{ background:white; padding:15px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.2); }
form input[type="text"]{ padding:8px; width:250px; }
form button{ padding:8px 12px; }
</style>
</head>
<body>

<form method="get" action="">
    <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
</form>

<?php if($search !== ""): ?>

<!-- Gallery -->
<h2>Gallery</h2>
<div class="results">
<?php if(!empty($images)): foreach($images as $img): ?>
    <div class="card">
        <a href="uploads/<?= htmlspecialchars($img['gallery_path']) ?>" target="_blank">
            <img src="uploads/<?= htmlspecialchars($img['gallery_path']) ?>" alt="Gallery Image">
        </a>
        <p><?= htmlspecialchars($img['gallery_title']) ?></p>
    </div>
<?php endforeach; else: ?>
    <p>No images found.</p>
<?php endif; ?>
</div>

<!-- Musics -->
<h2>Musics</h2>
<div class="results">
<?php if(!empty($musics)): foreach($musics as $music): ?>
    <div class="card">
        <p><strong><?= htmlspecialchars($music['music_title']) ?></strong></p>
        <?php 
        $mediaFile = $music['media'];
        $ext = strtolower(pathinfo($mediaFile, PATHINFO_EXTENSION));
        if(in_array($ext, $audioExtensions)):
            $mime = ($ext === 'mp3') ? 'audio/mpeg' : "audio/$ext";
        ?>
            <audio controls>
                <source src="uploads/<?= rawurlencode($mediaFile) ?>" type="<?= $mime ?>">
                Your browser does not support the audio element.
            </audio>
        <?php elseif(in_array($ext, $videoExtensions)): ?>
            <video controls>
                <source src="uploads/<?= rawurlencode($mediaFile) ?>" type="video/<?= $ext ?>">
                Your browser does not support the video tag.
            </video>
        <?php else: ?>
            <p>File: <?= htmlspecialchars($mediaFile) ?></p>
        <?php endif; ?>
    </div>
<?php endforeach; else: ?>
    <p>No music found.</p>
<?php endif; ?>
</div>

<!-- Videos -->
<h2>Videos</h2>
<div class="results">
<?php if(!empty($videos)): foreach($videos as $video): ?>
    <div class="card">
        <p><strong><?= htmlspecialchars($video['video_title']) ?></strong></p>
        <video controls>
            <source src="uploads/<?= htmlspecialchars($video['file_path']) ?>" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
<?php endforeach; else: ?>
    <p>No videos found.</p>
<?php endif; ?>
</div>

<!-- Events -->
<h2>Events</h2>
<div class="results">
<?php if(!empty($events)): foreach($events as $event): ?>
    <div class="card">
        <h3><?= htmlspecialchars($event['event_title']) ?></h3>
        <?php if(!empty($event['event_media'])): 
            $mediaFile = htmlspecialchars($event['event_media']);
            $ext = strtolower(pathinfo($mediaFile, PATHINFO_EXTENSION));
            if(in_array($ext, $imageExtensions)): ?>
                <a href="uploads/<?= $mediaFile ?>" target="_blank">
                    <img src="uploads/<?= $mediaFile ?>" alt="Event Image">
                </a>
            <?php elseif(in_array($ext, $videoExtensions)): ?>
                <video controls>
                    <source src="uploads/<?= $mediaFile ?>" type="video/<?= $ext ?>">
                </video>
            <?php elseif(in_array($ext, $audioExtensions)): ?>
                <audio controls>
                    <source src="uploads/<?= $mediaFile ?>" type="audio/<?= $ext ?>">
                </audio>
            <?php endif; ?>
        <?php endif; ?>
        <p><strong>Type:</strong> <?= htmlspecialchars($event['event_type']) ?></p>
        <p><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></p>
        <p><strong>Date:</strong> <?= htmlspecialchars($event['event_date']) ?></p>
    </div>
<?php endforeach; else: ?>
    <p>No events found.</p>
<?php endif; ?>
</div>

<!-- Announcements -->
<h2>Announcements</h2>
<div class="results">
<?php if(!empty($announcements)): foreach($announcements as $a): ?>
    <div class="card">
        <h3><?= htmlspecialchars($a['announcement_title']) ?></h3>
        <p><?= htmlspecialchars($a['massage']) ?></p>
    </div>
<?php endforeach; else: ?>
    <p>No announcements found.</p>
<?php endif; ?>
</div>

<?php endif; ?>

<!-- ===================== -->
<!-- Recent items -->
<!-- ===================== -->
<h2>Recent Images</h2>
<div class="results">
<?php foreach($recentImages as $img): ?>
    <div class="card">
        <a href="uploads/<?= htmlspecialchars($img['path']) ?>" target="_blank">
            <img src="uploads/<?= htmlspecialchars($img['path']) ?>" alt="Recent Image">
        </a>
        <p><?= htmlspecialchars($img['title']) ?></p>
    </div>
<?php endforeach; ?>
</div>

<h2>Recent Musics</h2>
<div class="results">
<?php foreach($recentMusics as $music): ?>
    <div class="card">
        <p><strong><?= htmlspecialchars($music['music_title']) ?></strong></p>
        <?php $mediaFile = $music['media']; ?>
        <audio controls>
            <source src="uploads/<?= rawurlencode($mediaFile) ?>" type="audio/mpeg">
        </audio>
    </div>
<?php endforeach; ?>
</div>

<h2>Recent Events</h2>
<div class="results">
<?php foreach($recentEvents as $event): ?>
    <div class="card">
        <h3><?= htmlspecialchars($event['event_title']) ?></h3>
        <p><strong>Date:</strong> <?= htmlspecialchars($event['event_date']) ?></p>
    </div>
<?php endforeach; ?>
</div>

<h2>Recent Announcements</h2>
<div class="results">
<?php foreach($recentAnnouncements as $a): ?>
    <div class="card">
        <h3><?= htmlspecialchars($a['announcement_title']) ?></h3>
        <p><?= htmlspecialchars($a['massage']) ?></p>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
