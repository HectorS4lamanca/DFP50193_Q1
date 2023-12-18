<?php
session_start();
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $name = $_POST["name"];
        $textarea = $_POST["textarea"];
        $number = $_POST["number"];
        $date = $_POST["date"];
        $select = $_POST["select"];
        $checkbox = $_POST["checkbox"];
        $radio = $_POST["radio"];

        if(empty($name) || empty($textarea) || empty($number) || empty($date) || empty($select) || empty($radio)){

            $_SESSION["error"] = "Please Fill In All The Data";

        } elseif (strlen($textarea) > 200) {

            $_SESSION["error"] = "Slogan Must Be Less Than 200 Character";

        } else {

            $_SESSION["name"] = $name; 
            $_SESSION["textarea"] = $textarea; 
            $_SESSION["number"] = $number; 
            $_SESSION["date"] = $date; 
            $_SESSION["select"] = $select; 
            $_SESSION["checkbox"] = $checkbox; 
            $_SESSION["radio"] = $radio; 

            header("Location:link.php");
            exit();
        }

    }
    header("Location:index.php");
    exit();
?>