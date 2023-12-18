<?php
session_start();

    if(isset($_SESSION["error"])) {
        echo"<script>alert('{$_SESSION["error"]}');</script>";
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gluten Express</title>
    <link rel="stylesheet" href="css/style.css">
</head>

    <body class="body">

        <header class="header">
            <h2>GLUTEN EXPRESS APPLICATION FORM</h2>
            <h5>Submit Your Best Slogan Of Your Backround Details To Win Free Bus Tickets !</h5>
        </header>

        <form action="registerprocess.php" method="post" class="form-container">

            <label class="form-label">Name:</label>
            <input type="text" class="form-input" id="name" name="name"><br><br>

            <label class="form-label">Slogan:</label>
            <textarea id="textarea" name="textarea" class="form-input"></textarea><br><br>

            <label class="form-label">Phone Number:</label>
            <input type="number" class="form-input" id="number" name="number"><br><br>

            <label class="form-label">Date Of Birth:</label>
            <input type="date" class="form-input" id="date" name="date"><br><br>

            <label class="form-label">Region:</label>
            <select id="select" class="form-input" name="select">
                <option value="Northern">Northern</option>
                <option value="Southern">Southern</option>
                <option value="Borneo">Borneo</option>
            </select><br><br>

            <label class="form-label">Membership:</label>
            <input type="checkbox" class="form-checkbox" id="checkbox" name="checkbox">Are You A Member?<br><br>

            <label class="form-label">Gender:</label>
            <input type="radio" class="form-radio" id="radio1" name="radio" value="Male">Male
            <input type="radio" class="form-radio" id="radio2" name="radio" value="Female">Female<br><br>

            <input type="submit" class="form-button" value="Submit">
            <input type="reset" class="form-button" value="Reset">

        </form>
    </body>
</html>