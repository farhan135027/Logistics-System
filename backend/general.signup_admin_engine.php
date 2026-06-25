<?php
    session_start();

    include "general.authorization.php";
    include "connection.php";

    $id = strtolower(mysqli_real_escape_string($connection, $_POST["id"]));
    $name = mysqli_real_escape_string($connection, $_POST["name"]);
    $password = mysqli_real_escape_string($connection, $_POST["password"]);

    if(strlen($id) != 8)
    {
        $_SESSION["notification"] = "ID must be 8 characters long.";
        $_SESSION["redirect"] = "general.signup_admin.php";
        header("location: notification.php");
        die();
    }

    if(preg_match("/[A-Za-z]{4}[0-9]{4}/", $id) < 1)
    {
        $_SESSION["notification"] = "ID must starts with 4 letters (case-insensitive) and ends with 4-digit number.";
        $_SESSION["redirect"] = "general.signup_admin.php";
        header("location: notification.php");
        die();
    }

    if(strlen($password) < 8 || strlen($password) > 32)
    {
        $_SESSION["notification"] = "Password must be between 8-32 characters long.";
        $_SESSION["redirect"] = "general.signup_admin.php";
        header("location: notification.php");
        die();
    }

    if(preg_match("/.*[A-Z]{1,}.*/", $password) < 1)
    {
        $_SESSION["notification"] = "Password must contains at least 1 capital letter.";
        $_SESSION["redirect"] = "general.signup_admin.php";
        header("location: notification.php");
        die();
    }

    if(preg_match("/.*[0-9]{1,}.*/", $password) < 1)
    {
        $_SESSION["notification"] = "Password must contains at least 1 number.";
        $_SESSION["redirect"] = "general.signup_admin.php";
        header("location: notification.php");
        die();
    }

    if(preg_match("/.*[^A-Za-z0-9]{1,}.*/", $password) < 1)
    {
        $_SESSION["notification"] = "Password must contains at least 1 symbol.";
        $_SESSION["redirect"] = "general.signup_admin.php";
        header("location: notification.php");
        die();
    }

    $query = "select * from admin where id = '$id'";
    $result = mysqli_query($connection, $query);

    if(mysqli_num_rows($result) > 0)
    {
        $_SESSION["notification"] = "An admin with the same ID is already exists. Please enter another ID.";
        $_SESSION["redirect"] = "general.signup_admin.php";
        header("location: notification.php");
        die();
    }

    $query = "insert into admin (id, name, password) values ('$id', '$name', '$password');";
    mysqli_query($connection, $query);
    
    $_SESSION["admin_id"] = $id;
    $_SESSION["name"] = $name;

    $_SESSION["notification"] = "Your admin account has been created.";
    $_SESSION["redirect"] = "index.php";
    header("location: notification.php");
    die();
?>