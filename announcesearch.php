<?php
session_start();

// Handle logout
if(isset($_GET['action']) && $_GET['action'] === 'logout'){
    session_destroy();
    header("Location: index.php");
    exit();
}

// Connect to database
$con = new mysqli('localhost', 'root', '', 'lumen_christ');
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// Handle announcement search
$search = isset($_GET['search']) ? $con->real_escape_string($_GET['search']) : '';

// Fetch announcements
$announcements = [];
if($search !== ''){
    $stmt = $con->prepare("SELECT * FROM announcement WHERE announcement_title LIKE ? OR massage LIKE ? ORDER BY announcement_id DESC");
    $likeSearch = "%$search%";
    $stmt->bind_param("ss", $likeSearch, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()){
        $announcements[] = $row;
    }
    $stmt->close();
} else {
    $result = $con->query("SELECT * FROM announcement ORDER BY announcement_id DESC");
    if($result){
        while($row = $result->fetch_assoc()){
            $announcements[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Announcements - Lumen Christi Choir</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; background-color: #f0f0f0; }
    h1 { color: #333; }
    .announcement { background: #fff; padding: 15px; margin: 10px 0; border-radius: 5px; box-shadow: 0 0 5px rgba(0,0,0,0.1);}
    .announcement h3 { margin-bottom: 10px; }
</style>
</head>
<body>

<h1>Announcements</h1>

<form method="GET" action="">
    <input type="text" name="search" placeholder="Search announcements..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<?php if(count($announcements) > 0): ?>
    <?php foreach($announcements as $announce): ?>
        <div class="announcement">
            <h3><?php echo htmlspecialchars($announce['announcement_title']); ?></h3>
            <p><?php echo nl2br(htmlspecialchars($announce['massage'])); ?></p>
            <small>Posted on: <?php echo htmlspecialchars($announce['sent_date']); ?></small>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No announcements found.</p>
<?php endif; ?>

</body>
</html>
