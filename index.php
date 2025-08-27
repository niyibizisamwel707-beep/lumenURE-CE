<?php
// Database connection
$con = new mysqli("localhost", "root", "", "lumen_christ");
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

$search = isset($_GET['search']) ? $con->real_escape_string($_GET['search']) : "";

// Initialize arrays
$images = $videos = $events = $announcements = [];

// --------------------
// If user searches
// --------------------
if($search !== ""){
    // Gallery
    $res = $con->query("SELECT * FROM gallery WHERE gallery_title LIKE '%$search%' ORDER BY gallery_id DESC");
    while($row = $res->fetch_assoc()){ $images[] = $row; }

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
    $res = $con->query("SELECT * FROM announcement 
                        WHERE announcement_title LIKE '%$search%' 
                           OR massage LIKE '%$search%' 
                        ORDER BY announcement_id DESC");
    while($row = $res->fetch_assoc()){ $announcements[] = $row; }
} else {
    // --------------------
    // Recent items (showed by default)
    // --------------------
    $recentImages = $con->query("
        SELECT gallery_title AS title, gallery_path AS path FROM gallery
        UNION
        SELECT event_title AS title, event_media AS path FROM events WHERE event_media IS NOT NULL
        ORDER BY title DESC
        LIMIT 4
    ")->fetch_all(MYSQLI_ASSOC);

    $recentEvents = $con->query("SELECT * FROM events ORDER BY event_date DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC);
    $recentAnnouncements = $con->query("SELECT * FROM announcement ORDER BY announcement_id DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home / Search</title>
<style>
body{ font-family: Arial, sans-serif; background:#f5f5f5; padding:20px; }
h1, h2{ color:#333; }
.results{ display:grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr)); gap:20px; margin-top:15px; }
.results img, .results video { width:100%; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.2); }
.results a img { cursor: pointer; transition: transform 0.2s; }
.results a img:hover { transform: scale(1.05); }
.card{ background:white; padding:15px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.2); }
form{ margin-bottom:20px; }
input[type=text]{ padding:8px; width:300px; border-radius:5px; border:1px solid #ccc; }
button{ padding:8px 12px; border:none; border-radius:5px; background:#007BFF; color:white; cursor:pointer; margin-left:5px;}
button:hover{ background:#0056b3; }
.wrapper { flex:1; position:relative;
    gap: 10px;
 }
 .icon-btn {
    width:45px; height:45px; border-radius:50%; background:#07a4c3; color:white; display:flex; justify-content:center; align-items:center;
    font-size:20px; cursor:pointer; text-align:center; flex-direction: column; box-shadow:0 4px 10px rgba(0,0,0,0.2); transition: transform 0.3s ease, background 0.3s ease;
}
.icon-btn span { font-size:10px; margin-top:2px; display:block; text-align:center; }
.icon-btn:hover { transform: scale(1.1); background:#f7c04a; color:#000; }

/* Containers for positioning */
.top-right { position:fixed; top:20px; right:20px; display:flex; flex-wrap: wrap; gap:8px; z-index:100; }
.bottom-left, .bottom-center, .bottom-right { position: fixed; bottom: 60px; display:flex; gap:8px; z-index:100; }
.bottom-left { left: 20px; }
.bottom-right { right: 20px; }
.bottom-center { left: 50%; transform: translateX(-50%); }
span{
    color: #000;
    font-weight: bold;
}

/* Account Dropdown */
.account-dropdown { position: absolute; bottom: 60px; right: 0; background:#07a4c3; border-radius:10px; display:none; flex-direction:column; box-shadow:0 4px 10px rgba(0,0,0,0.2); }
.account-dropdown div { padding:8px 12px; cursor:pointer; color:white; font-size:14px; }
.account-dropdown div:hover { background:#f7c04a; color:#000; }
</style>
</head>
<body>

<div class="wrapper">

<!-- Top-right buttons -->
<div class="top-right">
<div class="icon-btn" onclick="window.location.href='imagesearch.php'">🎉<span>images</span></div>
    <div class="icon-btn" onclick="window.location.href='eventsearch.php'">🎉<span>Events</span></div>
    <div class="icon-btn" onclick="window.location.href='musicSEARCH.php'">🎵<span>Music</span></div>
    <div class="icon-btn" onclick="window.open('https://chat.whatsapp.com/AMZdCfRcoYd6dI5fXeRPoH','_blank')">💬<span>WhatsApp</span></div>
</div>
<!-- Bottom-left buttons -->
<div class="bottom-left">
<div class="icon-btn" onclick="window.location.href='index.php'">🏠<span>Home</span></div>
    <div class="icon-btn" onclick="window.location.href='HELPCONN.php'">❓<span>Helps</span></div>
</div>

<!-- Bottom-center button -->
<div class="bottom-center">
    <div class="icon-btn" onclick="showPage('about')">ℹ️<span>About</span></div>
    <div class="icon-btn" onclick="window.location.href='announcesearch.php'">🎤<span>announcement</span></div>
</div>

<!-- Bottom-right Account -->
<div class="bottom-right">
    <div class="icon-btn" onclick="toggleAccountMenu()">👤<span>Account</span></div>
    <div class="account-dropdown" id="accountDropdown">
        <div onclick="window.location.href='register.php'">Register/Login</div>
        <div onclick="window.location.href='?action=logout'">Logout</div>
    </div>
</div>
<h1>Lumen Christi Website</h1>

<!-- Search Form + Home Button -->
<form method="get" action="">
    <input type="text" name="search" placeholder="Enter keyword..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
    <a href="index.php"><button type="button">Home</button></a>
</form>

<?php if($search !== ""): ?>
    <h2>Search Results for "<?= htmlspecialchars($search) ?>"</h2>

    <!-- Images -->
    <div class="results">
        <?php if(!empty($images)): foreach($images as $img): ?>
            <div class="card">
                <a href="uploads/<?= htmlspecialchars($img['gallery_path']) ?>" target="_blank">
                    <img src="uploads/<?= htmlspecialchars($img['gallery_path']) ?>" alt="Gallery Image">
                </a>
                <p><?= htmlspecialchars($img['gallery_title']) ?></p>
            </div>
        <?php endforeach; else: ?>
        <?php endif; ?>
    </div>

    <!-- Videos -->
    <div class="results">
        <?php if(!empty($videos)): foreach($videos as $video): ?>
            <div class="card">
                <p><strong><?= htmlspecialchars($video['video_title']) ?></strong></p>
                <?php 
                $videoPath = "uploads/" . $video['file_path'];
                if(file_exists($videoPath)):
                    $mime = mime_content_type($videoPath);
                ?>
                    <video controls>
                        <source src="<?= htmlspecialchars($videoPath) ?>" type="<?= $mime ?>">
                        Your browser does not support the video tag.
                    </video>
                <?php else: ?>
                    <p>File not found: <?= htmlspecialchars($video['file_path']) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; else: ?>
        <?php endif; ?>
    </div>

    <!-- Events -->
    <div class="results">
        <?php if(!empty($events)): foreach($events as $event): ?>
            <div class="card">
                <h3><?= htmlspecialchars($event['event_title']) ?></h3>
                <?php if(!empty($event['event_media'])): 
                    $mediaFilePath = "uploads/" . htmlspecialchars($event['event_media']);
                    if(file_exists($mediaFilePath)):
                        $mime = mime_content_type($mediaFilePath);
                        $ext = strtolower(pathinfo($mediaFilePath, PATHINFO_EXTENSION));
                        if(in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
                            <a href="<?= $mediaFilePath ?>" target="_blank">
                                <img src="<?= $mediaFilePath ?>" alt="Event Image">
                            </a>
                        <?php elseif(str_starts_with($mime,'video/')): ?>
                            <video controls>
                                <source src="<?= $mediaFilePath ?>" type="<?= $mime ?>">
                            </video>
                        <?php endif; ?>
                    <?php else: ?>
                        <p>File not found: <?= htmlspecialchars($event['event_media']) ?></p>
                    <?php endif; ?>
                <?php endif; ?>
                <p>Type: <?= htmlspecialchars($event['event_type']) ?></p>
                <p>Location: <?= htmlspecialchars($event['location']) ?></p>
                <p>Date: <?= htmlspecialchars($event['event_date']) ?></p>
            </div>
        <?php endforeach; else: ?>
        <?php endif; ?>
    </div>

    <!-- Announcements -->
    <div class="results">
        <?php if(!empty($announcements)): foreach($announcements as $a): ?>
            <div class="card">
                <h3><?= htmlspecialchars($a['announcement_title']) ?></h3>
                <p><?= htmlspecialchars($a['massage']) ?></p>
            </div>
        <?php endforeach; else: ?>
        <?php endif; ?>
    </div>

<?php else: ?>
    <!-- Default Recent Page -->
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

    <h2>Recent Events</h2>
    <div class="results">
        <?php foreach($recentEvents as $event): ?>
            <div class="card">
                <h3><?= htmlspecialchars($event['event_title']) ?></h3>
                <?php if(!empty($event['event_media'])): 
                    $mediaFilePath = "uploads/" . htmlspecialchars($event['event_media']);
                    if(file_exists($mediaFilePath)):
                        $mime = mime_content_type($mediaFilePath);
                        $ext = strtolower(pathinfo($mediaFilePath, PATHINFO_EXTENSION));
                        if(in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
                            <a href="<?= $mediaFilePath ?>" target="_blank">
                                <img src="<?= $mediaFilePath ?>" alt="Event Image">
                            </a>
                        <?php elseif(str_starts_with($mime,'video/')): ?>
                            <video controls>
                                <source src="<?= $mediaFilePath ?>" type="<?= $mime ?>">
                            </video>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
                <p>Type: <?= htmlspecialchars($event['event_type']) ?></p>
                <p>Location: <?= htmlspecialchars($event['location']) ?></p>
                <p>Date: <?= htmlspecialchars($event['event_date']) ?></p>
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
<?php endif; ?>
<script>
function toggleAccountMenu() {
    const menu = document.getElementById("accountDropdown");
    if (menu.style.display === "flex") {
        menu.style.display = "none";
    } else {
        menu.style.display = "flex";
    }
}
</script>
</body>
</html>
