<?php
    session_start();

    include "general.authorization.php";
    include "connection.php";

    $id = strtolower(mysqli_real_escape_string($connection, $_POST["id"]));
    $password = mysqli_real_escape_string($connection, $_POST["password"]);

    $query = "select * from admin where id = '$id' and password = '$password'";
    $result = mysqli_query($connection, $query);

    if(mysqli_num_rows($result) < 1)
    {
        $_SESSION["notification"] = "The account does not exist. Please enter the correct ID.";
        $_SESSION["redirect"] = "general.login_admin.php";
        header("location: notification.php");
        die();
    }

    $row = mysqli_fetch_assoc($result);
    
    $_SESSION["admin_id"] = $row["id"];
    $_SESSION["name"] = $row["name"];

    $_SESSION["notification"] = "You have been logged into your admin account.";
    $_SESSION["redirect"] = "index.php";
    header("location: notification.php");
    die();
?>