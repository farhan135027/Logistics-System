<?php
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
?>