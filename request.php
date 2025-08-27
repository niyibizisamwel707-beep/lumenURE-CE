<?php
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'] ?? '';
    $massage = $_POST['massage'] ?? '';

    $con = new mysqli('localhost','root','','lumen_christ');

    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    $stmt = $con->prepare("INSERT INTO request (email, massage) VALUES (?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $con->error);
    }

    $stmt->bind_param("ss", $email, $massage);

    if ($stmt->execute()) {
        $successMsg = "Request sent successfully!";
    } else {
        die("Execute failed: " . $stmt->error);
    }

    $stmt->close();
    $con->close();
}
?>
<!DOCTYPE html>
<html>
    <head>
<?php if ($successMsg): ?>
    <!-- Redirect to full.php after 3 seconds -->
    <meta http-equiv="refresh" content="3;url=full.php">
  <?php endif; ?>
        <style>
            body {
            background-color: #02023a;
            }
            .header{
                background-color: aqua;
                border-radius: 20px;
                text-align: center;
                padding: 2px;
                font-size: 24px;
                font-weight: bold;
            }
            .form-container{
                color:black;
            padding: 30px;
            width: 50%;
            border-radius: 20px;
            box-shadow: 0 0 10px rgb(181, 240, 5);
            background-color: rgb(2, 67, 2);
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            font-family: Arial, sans-serif;
            margin: 0;
            margin: 50px auto;
            }
            .form-group {
            margin-bottom: 20px;
        }

        .form-group label, .form-group textarea {
            display: block;
            margin-bottom: 5px;
            color: black;
            font-size: 25px;
            font-weight: bold;
        }
        .form-group input{
            width: 100%;
            padding: 8px;
            border-radius: 8px;
            border: none;
            font-weight: bold;
        }
        button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: rgb(6, 113, 179);
            color: rgb(3, 73, 26);
            border: 2px solid deeppink;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button:hover {
            background-color: rgb(84, 3, 50);
            color: white;
        }
        .success-message { 
            background-color: green; 
            color: black;
            padding: 20px; 
            border-radius: 10px;
            margin: 20px auto; 
            font-weight: bold;
            font-size: 20px
            width: fit-content; }
        </style>
    </hea>
    <body>
        <div class="header">
        <h2>Join Request</h2>
        <?php if ($successMsg): ?>
    <div class="success-message">
      Request successfully!<br>
      You will be redirected shortly...
    </div>
  <?php endif; ?>
        </div>

        <?php
        if($successMsg){
            echo "<div class='success-msg'>$successMsg</div>";
        }
        ?>

    <div class="form-container">
      <form action="" method="POST">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required autocomplete="off" />
        </div>
        <div class="form-group">
            <label for="message">Message:</label>
        <textarea id="message" name="massage" rows="4">Muraho nejejwe no kuza kwifatanya namwe kuririmbira imana muri chorale lumen christ murakoze.</textarea>
        </div>
        <div class="form-group"> 
            <button type="submit">Send Request</button>
        </div>
      </form>
    </div>
    </body>
</html>
