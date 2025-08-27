<?php
session_start();
$con = new mysqli('localhost', 'root', '', 'lumen_christ');
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM leaders WHERE email=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $leader = $result->fetch_assoc();

        if(password_verify($password, $leader['password'])){
            $_SESSION['leader_id'] = $leader['id'];
            $_SESSION['fname'] = $leader['fname'];
            $_SESSION['position'] = $leader['position'];
            header("Location: full.php");
            exit();
        } else {
            echo "<p style='color:red; text-align:center;'>Incorrect password!</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Email not found!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leader Login</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #0b0443, #3a0f7f);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }
        .login-box {
            background: rgba(255,255,255,0.1);
            padding: 40px 30px;
            border-radius: 20px;
            width: 350px;
            text-align: center;
            box-shadow: 0 0 25px rgba(0,0,0,0.7);
            backdrop-filter: blur(10px);
        }
        h2 {
            margin-bottom: 25px;
            font-size: 28px;
            color: #ff6ec7;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: none;
            outline: none;
            font-size: 16px;
        }
        input[type="submit"] {
            background: linear-gradient(to right, #ff6ec7, #ff3b8f);
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: linear-gradient(to right, #ff3b8f, #ff6ec7);
        }
        .forgot {
            margin-top: 20px;
            display: inline-block;
            color: #ff6ec7;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .forgot:hover {
            color: #ff3b8f;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Leader Login</h2>
        <form method="post">
            <input type="email" name="email" placeholder="Enter Email" required><br>
            <input type="password" name="password" placeholder="Enter Password" required><br>
            <input type="submit" name="login" value="Login">
        </form>
        <a class="forgot" href="resetpassword.php">Forgot Password?</a>
    </div>
</body>
</html>
