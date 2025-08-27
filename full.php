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

// Fetch gallery images
$galleryImages = [];
$galleryResult = $con->query("SELECT * FROM gallery ORDER BY gallery_id DESC");
if($galleryResult){
    while($row = $galleryResult->fetch_assoc()){
        $galleryImages[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lumen Christi Choir</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family: Arial, sans-serif; }

/* Background with 3 colors: yellow, green, red */
body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                url("data:image/jpeg;base64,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") 
                no-repeat center center/cover;
    color: white;
}
/* Wrapper */
.wrapper { flex:1; position:relative;
    gap: 10px;
 }

/* Pages */
.page { padding:20px; display:none; }
.page.active { display:block; }

/* Gallery grid */
.gallery-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(150px,1fr)); gap:15px; max-width:1000px; margin:0 auto; }
.gallery-item { overflow:hidden; border-radius:15px; box-shadow:0 4px 8px rgba(0,0,0,0.2); transition: transform 0.3s ease, box-shadow 0.3s ease; background:#fff; padding:10px; cursor:pointer; }
.gallery-item img, .gallery-item video { width:100%; height:150px; object-fit:cover; }
.gallery-item:hover { transform: scale(1.05); box-shadow:0 8px 16px rgba(0,0,0,0.3); }

/* Modal */
.modal { display:none; position: fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.7); justify-content: center; align-items: center; }
.modal-content { background:#fff; padding:15px; border-radius:10px; max-width:90%; max-height:90%; overflow:auto; text-align:center; position: relative; }
.modal-content img, .modal-content video { max-width:100%; max-height:80vh; }
.close-btn { position:absolute; top:10px; right:20px; font-size:30px; color:white; cursor:pointer; }

/* Icon Buttons - small size */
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

/* Footer always at bottom */
footer { width:100%; text-align:center; padding:20px 0; background:#24054E; color:white; position:fixed; bottom:0; left:0; }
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
<!-- Pages -->
<section id="about" class="page active"></section>
<section id="emage" class="page"></section>

<!-- Modal -->
<div id="eventModal" class="modal">
  <span class="close-btn" id="closeModal">&times;</span>
  <div class="modal-content" id="modalBody"></div>
</div>

<footer>
    &copy;2025 Lumen Christi Choir. All rights reserved.
</footer>

</div>

<script>
const galleryImages = <?php echo json_encode($galleryImages); ?>;

// Navigation
function showPage(pageId){
    document.querySelectorAll(".page").forEach(p => p.classList.remove("active"));
    document.getElementById(pageId).classList.add("active");
    if(pageId==='emage') loadImages();
}

// Images page
function loadImages(){
    const imagesSection = document.getElementById("emage");
    let html = '<h2 style="text-align:center; color:#24054E; margin-bottom:20px;">Gallery Images</h2>';
    if(galleryImages.length ===0){ html+='<p style="text-align:center;">No images found.</p>'; }
    else{
        html+='<div class="gallery-grid">';
        galleryImages.forEach(img=>{
            html+=`<div class="gallery-item" data-full-media='${img.gallery_path}'>
                        <img src="${img.gallery_path}" alt="${img.gallery_title}">
                   </div>`;
        });
        html+='</div>';
    }
    imagesSection.innerHTML = html;
    document.querySelectorAll("#emage .gallery-item").forEach(item=>{
        item.addEventListener("click",()=>{
            const fullMedia=item.getAttribute("data-full-media");
            document.getElementById("modalBody").innerHTML=`<img src="${fullMedia}" alt="Full Image">`;
            document.getElementById("eventModal").style.display="flex";
        });
    });
}

// Modal close
document.getElementById("closeModal").onclick=()=>{ document.getElementById("eventModal").style.display="none"; };
window.onclick=(e)=>{ if(e.target.id==="eventModal") document.getElementById("eventModal").style.display="none"; };

// Account dropdown
function toggleAccountMenu(){
    const menu = document.getElementById("accountDropdown");
    menu.style.display = (menu.style.display==='flex')?'none':'flex';
}
window.addEventListener('click', function(e){
    const dropdown = document.getElementById("accountDropdown");
    const btn = document.querySelector(".bottom-right .icon-btn");
    if(!btn.contains(e.target) && !dropdown.contains(e.target)){
        dropdown.style.display = 'none';
    }
});

// Load About initially
window.addEventListener('DOMContentLoaded', ()=>{ 
    document.getElementById("about").innerHTML = "<h2 style='text-align:center;'>About Lumen Christi Choir</h2><p style='text-align:center; max-width:600px; margin:10px auto;'>Welcome to Lumen Christi Choir. Explore our images and enjoy our music and events.</p>";
});
</script>
</body>
</html>
