<?php
    session_start();

    include "admin.authorization.php";
    include "connection.php";

    $user_id = mysqli_real_escape_string($connection, $_POST["id"]);

    $query = "delete from user where id = '$user_id';";
    
    if(!mysqli_query($connection, $query))
    {
        $_SESSION["notification"] = "Unable to delete the user. Please ask the user to delete their delivery history first.";
        $_SESSION["redirect"] = "admin.user_list.php";
        header("location: notification.php");
        die();
    }

    $_SESSION["notification"] = "The user has been deleted.";
    $_SESSION["redirect"] = "admin.user_list.php";
    header("location: notification.php");
    die();
?>