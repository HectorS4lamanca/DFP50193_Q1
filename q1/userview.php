<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>
    <link rel="stylesheet" href="css/style.css">
</head>
    <body class="body">
            <?php
            session_start();

                if(isset($_SESSION["name"])){

                    echo"<h2 class='header'>USER DETAILS</h2>";
                    echo"<table class='user-table'>";

                    echo"<tr><th class='table-header'>Category</th><th class='table-header'>Details</th></tr>";
                    echo"<tr><td class='table-cell'>Name</td><td class='table-cell'>{$_SESSION["name"]}</td></tr>";
                    echo"<tr><td class='table-cell'>Slogan</td><td class='table-cell-slogan'>{$_SESSION["textarea"]}</td></tr>";
                    echo"<tr><td class='table-cell'>Phone Number</td><td class='table-cell'>{$_SESSION["number"]}</td></tr>";
                    echo"<tr><td class='table-cell'>Date Of Birth</td><td class='table-cell'>{$_SESSION["date"]}</td></tr>";
                    echo"<tr><td class='table-cell'>Region</td><td class='table-cell'>{$_SESSION["select"]}</td></tr>";
                    echo"<tr><td class='table-cell'>Membership</td><td class='table-cell'>{$_SESSION["checkbox"]}</td></tr>";
                    echo"<tr><td class='table-cell'>Gender</td><td class='table-cell'>{$_SESSION["radio"]}</td></tr>";

                    echo"</table>";

                    echo"<p><a class='home' href='index.php'>Back To Homepage</a></p>";

                } else {

                    echo"Data Not Found";

                }
            ?>
    </body>
</html>