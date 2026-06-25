<?php
    session_start();

    if(isset($_SESSION["user_id"]))
    {
        header("location: user.info.php");
        die();
    }
    else if(isset($_SESSION["admin_id"]))
    {
        header("location: admin.info.php");
        die();
    }
    else
    {
        header("location: general.home.php");
        die();
    }
?>