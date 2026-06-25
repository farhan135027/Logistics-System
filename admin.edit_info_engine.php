<?php
    session_start();

    include "admin.authorization.php";
    include "connection.php";

    $id = mysqli_real_escape_string($connection, $_POST["id"]);
    $name = mysqli_real_escape_string($connection, $_POST["name"]);
    $password = mysqli_real_escape_string($connection, $_POST["password"]);

    if(strlen($password) < 8 || strlen($password) > 32)
    {
        $_SESSION["notification"] = "Password must be between 8 - 32 characters long.";
        $_SESSION["redirect"] = "admin.info.php";
        header("location: notification.php");
        die();
    }

    if(preg_match("/.*[A-Z]{1,}.*/", $password) < 1)
    {
        $_SESSION["notification"] = "Password must contains at least 1 capital letter.";
        $_SESSION["redirect"] = "admin.info.php";
        header("location: notification.php");
        die();
    }

    if(preg_match("/.*[0-9]{1,}.*/", $password) < 1)
    {
        $_SESSION["notification"] = "Password must contains at least 1 number.";
        $_SESSION["redirect"] = "admin.info.php";
        header("location: notification.php");
        die();
    }

    if(preg_match("/.*[^A-Za-z0-9]{1,}.*/", $password) < 1)
    {
        $_SESSION["notification"] = "Password must contains at least 1 symbol.";
        $_SESSION["redirect"] = "admin.info.php";
        header("location: notification.php");
        die();
    }

    $query = "update admin set name = '$name', password = '$password' where id = '$id'";
    $result = mysqli_query($connection, $query);

    $_SESSION["notification"] = "Your info has been updated.";
    $_SESSION["redirect"] = "admin.info.php";
    header("location: notification.php");
    die();
?>