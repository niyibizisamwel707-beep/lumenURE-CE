<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Connect DB
$con = new mysqli('localhost', 'root', '', 'lumen_christ');
if ($con->connect_error) die("DB Connection Failed");

// Handle AJAX login only
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    header('Content-Type: application/json');
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $con->prepare("SELECT password FROM members WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashedPassword);
        $stmt->fetch();
        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_email'] = $email;
            echo json_encode(['success'=>true]);
        } else {
            echo json_encode(['success'=>false,'message'=>'Invalid password']);
        }
    } else {
        echo json_encode(['success'=>false,'message'=>'Email not found']);
    }

    $stmt->close();
    $con->close();
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login - Lumen Christ Choir</title>
  <style>
    body { background-color: #0b0443; font-family: Arial, sans-serif; }
    .head { background-color: rgba(3, 96, 3, 0.8); padding: 20px; text-align: center; }
    .head h1 { color: rgb(230, 6, 62); font-size: 35px; margin: 0; font-weight: bold; }
    .form-container {
      background-color: rgba(188, 3, 105, 0.9);
      margin: 50px auto; padding: 30px; width: 30%;
      border-radius: 20px; box-shadow: 0 0 10px rgb(155, 3, 79);
    }
    input { width: 100%; padding: 8px; border-radius: 8px; border: none; margin-bottom: 15px; }
    button {
      display: block; margin: 20px auto; padding: 10px 20px;
      background-color: white; color: deeppink;
      border: 2px solid deeppink; border-radius: 25px;
      font-size: 16px; font-weight: bold; cursor: pointer;
    }
    button:hover { background-color: rgb(0, 149, 255); color: white; }
    .link { text-align: center; margin-top: 10px; cursor: pointer; text-decoration: underline;
      font-size: 18px; font-weight: bold; color: black; }
    #messageBox { text-align:center; margin-top:10px; font-weight:bold; font-size:18px; }
  </style>
</head>
<body>
<div class="head">
  <h2>Login</h2>
</div>

<div class="form-container">
  <form id="loginForm">
    <input type="email" id="loginEmail" placeholder="Email" required>
    <input type="password" id="loginPassword" placeholder="Password" required>
    <button type="submit">Login</button>
    <!-- Redirect to user_resetpassword.php -->
    <div class="link" onclick="window.location.href='user_resetpassword.php'">Forgot Password?</div>
  </form>
</div>

<div id="messageBox"></div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const loginForm = document.getElementById("loginForm");
    const messageBox = document.getElementById("messageBox");

    loginForm.onsubmit = e => {
        e.preventDefault();
        let fd = new FormData();
        fd.append("action","login");
        fd.append("email",document.getElementById("loginEmail").value);
        fd.append("password",document.getElementById("loginPassword").value);

        fetch("", { method:"POST", body:fd })
        .then(r => r.json())
        .then(data => {
            if(data.success) {
                window.location.href = "full.php";
            } else {
                messageBox.style.color = "red";
                messageBox.textContent = data.message;
            }
        });
    };
});
</script>
</body>
</html>
