<!DOCTYPE html>
<html>
    <head>
        <title>
            join request submission
        </title>
        <style>
            body{
                background-color: rgba(69, 23, 69, 0.655);
                border-radius: 10px;
                padding: 5px;
            }
            .head{
                background-color: hwb(120 2% 54%);
                color: black;
                border-radius: 10px;
                padding: 5px;
                height: 4%;
                font-size: 26px;
                font-weight: bold;
            }
            .head h1{
                text-align: center;
            }
            .form-container{
            color: brown;
            padding: 35px;
            width: 50%;
            border-radius: 20px;
            box-shadow: 0 0 10px rgb(181, 240, 5);
            background-color: rgba(3, 2, 52, 0.655);
            font-family: Arial, sans-serif;
            margin: 0;
            margin: 50px auto;
            }
            .form-group{
                margin-bottom: 20px;
            }
            .form-group label {
            display: block;
            margin-bottom: 5px;
            color: white;
            font-size: 25px;
            font-weight: bold;
            }
            .form-group input {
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
            background-color: white;
            color: deeppink;
            border: 2px solid deeppink;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            }
            button:hover {
            background-color: red;
            color: white;
            }
        </style>
    </head>
    <div class="head">
        <h1> lumen_christ announcement page</h1>
    <div class="form-container">
        <form action="ANNOUNCEMENTCONN.php" method="POST">
            <div class="form-group">
                <label for="name" >Title</label>
                <input type="text" name="title" placeholder="announcement title" autocomplete="off" required>
            </div>
            <div class="form-group">
                <label for="massage" >Massage</label>
                <input type="text" name="massage" placeholder="type announcement here....." autocomplete="off" required>
            </div>
            <div class="button">
                <button>send</button>
            </div>
        </form>

    </div>
</html>