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
        $_SESSION['reset_code_expires'] = time() + (5 * 60); // valid for 5 minutes

        $mail = new PHPMailer(true);
        try{
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'niyibizisamwel707@gmail.com';
            $mail->Password = 'fhyfcnqlmglftwsj'; // Gmail App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            $mail->setFrom('niyibizisamwel707@gmail.com','Lumen Christ Choir');
            $mail->addAddress($email);
            $mail->Subject = "Your Verification Code";
            $mail->Body = "Hello! Your verification code is: $code\n\nIt is valid for 5 minutes only.";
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
    $expiresAt   = $_SESSION['reset_code_expires'] ?? 0;

    if(time() > $expiresAt){
        $error = "Verification code expired! Please request a new one.";
        $step = "";
        unset($_SESSION['reset_code'], $_SESSION['reset_code_expires']);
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
            unset($_SESSION['reset_email'],$_SESSION['reset_code'],$_SESSION['reset_code_expires']);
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
        body { font-family: Arial, sans-serif; background: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .container { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.2); width: 350px; }
        h2 { text-align: center; color: #333; }
        input[type=email], input[type=password], input[type=text] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        input[type=submit], .login-btn { width: 100%; padding: 10px; border: none; border-radius: 5px; background: #007BFF; color: white; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; }
        input[type=submit]:hover, .login-btn:hover { background: #0056b3; }
        p { text-align: center; }
        .error { color: red; text-align: center; }
        .success { color: green; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <h2>Reset Password</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>

    <?php if (empty($step) && !$showLoginButton): ?>
    <!-- Step 1: Ask for email -->
    <form method="post">
        <input type="email" name="email" placeholder="Enter your registered email" required>
        <input type="submit" name="send_code" value="Send Verification Code">
    </form>
    <p><a href="leaderlogin.php">Login if already registered?</a></p>
<?php endif; ?>

<?php if ($step == "verify"): ?>
    <!-- Step 2: Verify code -->
    <form method="post">
        <input type="text" name="code" placeholder="Enter verification code" required>
        <input type="submit" name="verify_code" value="Verify Code">
    </form>
<?php elseif ($step == "reset"): ?>
    <!-- Step 3: Reset password -->
    <form method="post">
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        <input type="submit" name="reset" value="Reset Password">
    </form>
<?php endif; ?>

<?php if($showLoginButton): ?>
    <!-- Redirect after reset -->
    <meta http-equiv="refresh" content="3; url=leaderlogin.php" />
    <a class="login-btn" href="leaderlogin.php">Login with new password</a>
    <p>Redirecting automatically in 3 seconds...</p>
<?php endif; ?>

</div>
</body>
</html>
