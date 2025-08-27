<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/PHPMailer-master/src/Exception.php';
require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$con = new mysqli('localhost','root','','lumen_christ');
if($con->connect_error) die("DB Connection Failed");

$error = '';
$success = '';
$step = ''; // track current step
$showLoginButton = false;

// Step 1: send verification code
if(isset($_POST['send_code'])){
    $email = trim($_POST['email']);
    $stmt = $con->prepare("SELECT member_id FROM members WHERE email=? LIMIT 1");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows>0){
        $code = rand(100000,999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_code'] = $code;
        $_SESSION['reset_code_time'] = time(); // store timestamp

        $mail = new PHPMailer(true);
        try{
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'niyibizisamwel707@gmail.com';
            $mail->Password = 'fhyfcnqlmglftwsj';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            $mail->setFrom('niyibizisamwel707@gmail.com','Lumen Christ Choir');
            $mail->addAddress($email);
            $mail->Subject = "Your Verification Code";
            $mail->Body = "Hello! Your verification code is: $code\nIt is valid for 5 minutes.";
            $mail->send();

            $success = "Verification code sent to your email. Check your inbox.";
            $step = "verify"; 
        } catch(Exception $e){
            $error = "Failed to send code: ".$mail->ErrorInfo;
        }
    } else {
        $error = "Email not found!";
    }
    $stmt->close();
}

// Step 2: verify code
if(isset($_POST['verify_code'])){
    $inputCode = trim($_POST['code']);
    $sessionCode = $_SESSION['reset_code'] ?? '';
    $codeTime = $_SESSION['reset_code_time'] ?? 0;

    if(time() - $codeTime > 300){ // 5 minutes = 300 seconds
        $error = "Verification code expired. Please request a new code.";
        unset($_SESSION['reset_code'], $_SESSION['reset_code_time'], $_SESSION['reset_email']);
        $step = '';
    
        // auto redirect to request form
    }
     elseif($inputCode == $sessionCode){
        $success = "Code verified! Enter new password.";
        $step = "reset"; 
    } else {
        $error = "Invalid verification code!";
        $step = "verify";
    }
}

// Step 3: reset password
if(isset($_POST['reset'])){
    $email = $_SESSION['reset_email'] ?? null;
    $newPassword = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);

    if($newPassword != $confirmPassword){
        $error = "Passwords do not match!";
        $step = "reset";
    } else {
        $hashed = password_hash($newPassword,PASSWORD_DEFAULT);
        $stmt = $con->prepare("UPDATE members SET password=? WHERE email=?");
        $stmt->bind_param("ss",$hashed,$email);
        if($stmt->execute()){
            unset($_SESSION['reset_email'], $_SESSION['reset_code'], $_SESSION['reset_code_time']);
            $success = "Password reset successfully! Redirecting to login...";
            $showLoginButton = true;
            $step = '';
        } else {
            $error = "Database update failed!";
            $step = "reset";
        }
        $stmt->close();
    }
}

$con->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to right,#0b0443,#3a0f7f);
        color:#fff;
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
        margin:0;
    }
    .container {
        background: rgba(255,255,255,0.08);
        padding: 40px;
        border-radius: 25px;
        width: 400px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.6);
        backdrop-filter: blur(12px);
        text-align:center;
    }
    h2 { color:#ff6ec7; margin-bottom:30px; font-size:28px; text-shadow:1px 1px 4px rgba(0,0,0,0.4);}
    input { width:100%; padding:12px; margin:12px 0; border-radius:12px; border:none; outline:none; font-size:16px; background: rgba(255,255,255,0.15); color:#fff;}
    input::placeholder { color:#ddd; }
    button {
        width:100%; padding:12px; margin-top:20px; border-radius:25px; border:none;
        background: linear-gradient(to right,#ff6ec7,#ff3b8f);
        color:#fff; font-size:18px; font-weight:bold; cursor:pointer; transition:0.3s;
    }
    button:hover { background: linear-gradient(to right,#ff3b8f,#ff6ec7); }
    #messageBox { margin-top:15px; font-weight:bold; font-size:16px; }
    .toggle-password { cursor:pointer; font-size:14px; margin-top:-10px; display:block; text-align:right; color:#ccc; }
    .toggle-password:hover { color:#fff; }
    .login-btn { margin-top:20px; text-decoration:none; display:inline-block; background:#28a745; color:#fff; padding:12px 20px; border-radius:25px; font-weight:bold; transition:0.3s; }
    .login-btn:hover { background:#218838; }
    </style>
</head>
<body>
<div class="container">
    <h2>Reset Password</h2>
    <?php if($error) echo "<div id='messageBox' style='color:red;'>$error</div>"; ?>
    <?php if($success) echo "<div id='messageBox' style='color:lightgreen;'>$success</div>"; ?>

    <?php if($step==""): ?>
    <!-- Step 1: enter email -->
    <form method="post">
        <input type="email" name="email" placeholder="Enter your registered email" required>
        <button type="submit" name="send_code">Send Verification Code</button>
    </form>

    <?php elseif($step=="verify"): ?>
    <!-- Step 2: enter verification code -->
    <form method="post">
        <input type="text" name="code" placeholder="Enter verification code" required>
        <button type="submit" name="verify_code">Verify Code</button>
    </form>

    <?php elseif($step=="reset"): ?>
    <!-- Step 3: reset password -->
    <form method="post">
        <input type="password" id="new_password" name="new_password" placeholder="New Password" required>
        <span class="toggle-password" onclick="togglePassword('new_password')">Show/Hide Password</span>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
        <span class="toggle-password" onclick="togglePassword('confirm_password')">Show/Hide Password</span>
        <button type="submit" name="reset">Reset Password</button>
    </form>
    <?php endif; ?>

    <?php if($showLoginButton): ?>
        <a href="login.php" class="login-btn">Login with New Password</a>
        <meta http-equiv="refresh" content="3;url=login.php" />
    <?php endif; ?>
</div>

<script>
function togglePassword(id){
    const input = document.getElementById(id);
    input.type = (input.type === "password") ? "text" : "password";
}
</script>
</body>
</html>
