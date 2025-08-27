<?php
// Database connection
$con = new mysqli("localhost", "root", "", "lumen_christ");
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// Search query
$search = isset($_GET['search']) ? $con->real_escape_string($_GET['search']) : "";
$sql = "SELECT * FROM musics
        WHERE (music_title LIKE '%$search%' OR uploaded_at LIKE '%$search%')
        ORDER BY music_id DESC";
$result = $con->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Music Library</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, yellow, green, blue);
            min-height: 100vh;
        }
        header {
            background: blue;
            color: yellow;
            padding: 20px;
            text-align: center;
        }
        h1 { margin: 0; font-size: 30px; }
        .container { max-width: 1100px; margin: 30px auto; padding: 20px; }

        .search-box {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        .search-box input {
            width: 70%;
            padding: 12px;
            border-radius: 25px 0 0 25px;
            border: 2px solid green;
            outline: none;
            font-size: 16px;
        }
        .search-box button {
            padding: 12px 20px;
            border: none;
            border-radius: 0 25px 25px 0;
            background: green;
            color: yellow;
            cursor: pointer;
            font-size: 16px;
        }
        .search-box button:hover { background: yellow; color: blue; }

        .music-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .music-item {
            background: white;
            padding: 20px;
            border-radius: 15px;
            border: 3px solid blue;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .music-item h3 { color: green; }
        .music-item p { color: #444; }
        audio, video { width: 100%; border-radius: 10px; }
        .no-result { text-align: center; font-size: 18px; color: blue; margin-top: 40px; }
    </style>
</head>
<body>
<header>
    <h1>🎶 Music Library</h1>
</header>
<div class="container">
    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search music by title or date..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>

    <div class="music-grid">
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $filePath = $row['media'];
                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

                echo "<div class='music-item'>";
                echo "<h3>".htmlspecialchars($row['music_title'])."</h3>";
                echo "<p><small>📅 ".htmlspecialchars($row['uploaded_at'])."</small></p>";

                if(in_array($ext, ['mp3','wav','ogg'])){
                    echo "<audio controls><source src='$filePath' type='audio/$ext'></audio>";
                } else {
                    echo "<video controls><source src='$filePath' type='video/$ext'></video>";
                }
                echo "</div>";
            }
        } else {
            echo "<p class='no-result'>No music found 🎧</p>";
        }
        $con->close();
        ?>
</body>
</html>
