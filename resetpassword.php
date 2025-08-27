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
$step = ''; // track step
$showLoginButton = false;

// Step 1: send verification code
if(isset($_POST['send_code'])){
    $email = trim($_POST['email']);
    $stmt = $con->prepare("SELECT id FROM leaders WHERE email=? LIMIT 1");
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
            $mail->Body = "Hello! Your verification code is: $code";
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

    // check if code expired (5 minutes = 300 seconds)
    if(time() - $codeTime > 300){
        $error = "Verification code expired! Please request a new code.";
        $step = '';
        unset($_SESSION['reset_code'], $_SESSION['reset_code_time'], $_SESSION['reset_email']);
    } elseif($inputCode == $sessionCode){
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
        $stmt = $con->prepare("UPDATE leaders SET password=? WHERE email=?");
        $stmt->bind_param("ss",$hashed,$email);
        if($stmt->execute()){
            unset($_SESSION['reset_email'],$_SESSION['reset_code'], $_SESSION['reset_code_time']);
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
        .container:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.25);
        }
        h2 { color:#ff6ec7; margin-bottom:30px; font-size:28px; text-shadow:1px 1px 4px rgba(0,0,0,0.4);}
        input { width:100%; padding:12px; margin:12px 0; border-radius:12px; border:none; outline:none; font-size:16px; background: rgba(255,255,255,0.15); color:#fff;}
        input::placeholder { color:#ddd; }
        button, input[type=submit], .login-btn {
            width:100%; padding:12px; margin-top:20px; border-radius:25px; border:none;
            background: linear-gradient(to right,#ff6ec7,#ff3b8f);
            color:#fff; font-size:18px; font-weight:bold; cursor:pointer; transition:0.3s;
        }
        button:hover, input[type=submit]:hover, .login-btn:hover {
            background: linear-gradient(to right,#ff3b8f,#ff6ec7);
        }
        p { text-align: center; font-size: 14px; margin-top: 10px; }
        .error { color: #e74c3c; background: #fdecea; padding: 8px; border-radius: 5px; margin-bottom: 10px; color:#e74c3c; }
        .success { color: #27ae60; background: #eafaf1; padding: 8px; border-radius: 5px; margin-bottom: 10px; color:#27ae60; }
        a { color: #ff6ec7; text-decoration: none; font-weight:bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <h2>Reset Password</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>

    <?php if (empty($step) && !$showLoginButton): ?>
        <form method="post">
            <input type="email" name="email" placeholder="Enter your registered email" required>
            <input type="submit" name="send_code" value="Send Verification Code">
        </form>
        <p><a href="leaderlogin.php">Login if already registered?</a></p>
    <?php endif; ?>

    <?php if ($step == "verify"): ?>
        <form method="post">
            <input type="text" name="code" placeholder="Enter verification code" required>
            <input type="submit" name="verify_code" value="Verify Code">
        </form>
    <?php elseif ($step == "reset"): ?>
        <form method="post">
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <input type="submit" name="reset" value="Reset Password">
        </form>
    <?php endif; ?>

    <?php if($showLoginButton): ?>
        <meta http-equiv="refresh" content="3; url=leaderlogin.php" />
        <a class="login-btn" href="leaderlogin.php">Login with new password</a>
        <p>Redirecting automatically in 3 seconds...</p>
    <?php endif; ?>
</div>
</body>
</html>
