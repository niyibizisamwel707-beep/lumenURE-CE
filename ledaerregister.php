<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/PHPMailer-master/src/SMTP.php';
require __DIR__ . '/PHPMailer-master/src/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$con = new mysqli('localhost','root','', 'lumen_christ');
if($con->connect_error) die("DB Connection Failed");

$message = '';
$step = $_SESSION['step'] ?? 1;

// Step 1: Basic info
if(isset($_POST['step1'])){
    $_SESSION['fname'] = $_POST['fname'];
    $_SESSION['position'] = $_POST['position'];
    $_SESSION['step'] = 2;
    $step = 2;
}

// Step 2: Send verification code
if(isset($_POST['step2'])){
    $email = $_POST['email'];
    $stmt = $con->prepare("SELECT id FROM leaders WHERE email=? LIMIT 1");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows>0){
        $message = "Email already exists. Please use another.";
    } else {
        $code = rand(100000,999999);
        $_SESSION['reg_email'] = $email;
        $_SESSION['reg_code'] = $code;
        $_SESSION['reg_code_time'] = time(); // Save time of generation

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
            $mail->Subject = "Verification Code";
            $mail->Body = "Hello! Your verification code is: $code. It is valid for 5 minutes.";
            $mail->send();

            $message = "Verification code sent to your email. Please check your inbox.";
            $_SESSION['step'] = 3;
            $step = 3;
        }catch(Exception $e){
            $message = "Error sending email: ".$mail->ErrorInfo;
        }
    }
}
// Step 3: Verify code
if(isset($_POST['step3'])){
    $inputCode = $_POST['code'];
    $codeTime = $_SESSION['reg_code_time'] ?? 0;

    if(time() - $codeTime > 300){ // 300 seconds = 5 minutes
        $message = "Verification code expired. Please request a new one.";
        $_SESSION['step'] = 2;
        $step = 2;
    } elseif($inputCode == $_SESSION['reg_code']){
        $message = "Code verified! Set your password.";
        $_SESSION['step'] = 4;
        $step = 4;
    } else {
        $message = "Invalid code. Try again.";
    }
}

// Step 4: Register user
if(isset($_POST['step4'])){
    if($_POST['password'] !== $_POST['confirm_password']){
        $message = "Passwords do not match.";
    } else {
        $fname = $_SESSION['fname'];
        $position = $_SESSION['position'];
        $email = $_SESSION['reg_email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $con->prepare("INSERT INTO leaders (fname, position, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss",$fname,$position,$email,$password);
        if($stmt->execute()){
            $message = "Registration complete! Redirecting to login in 3 seconds...";
            echo "<meta http-equiv='refresh' content='3;url=leaderlogin.php'>";
            session_unset();
            session_destroy();
            $step = 1;
        } else {
            $message = "Database error: ".$stmt->error;
        }
    }
}

// Back button
if(isset($_POST['back'])){
    $step--;
    $_SESSION['step'] = $step;
}
?>