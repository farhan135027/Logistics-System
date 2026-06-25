<?php
    session_start();
    
    include "user.authorization.php";
    include "connection.php";

    // echo $_POST["parcel_id"];
    // echo $_POST["sender_name"];
    // echo $_POST["sender_phone_number"];
    // echo $_POST["receiver_name"];
    // echo $_POST["receiver_address"];
    // echo $_POST["receiver_phone_number"];
    // echo $_POST["goods"];

    $parcel_id = mysqli_real_escape_string($connection, $_POST["parcel_id"]);

    $sender_name = mysqli_real_escape_string($connection, $_POST["sender_name"]);

    $sender_phone_number = mysqli_real_escape_string($connection, $_POST["sender_phone_number"]);

    if(strlen($sender_phone_number) < 10 || strlen($sender_phone_number) > 11)
    {
        $_SESSION["notification"] = "Sender's phone number is invalid.";
        $_SESSION["redirect"] = "user.delivery_new.php";
        header("location: notification.php");
        die();
    }

    if(preg_match("/[0-9]{10,11}/", $sender_phone_number) < 1)
    {
        $_SESSION["notification"] = "Sender's phone number contains invalid character.";
        $_SESSION["redirect"] = "user.delivery_new.php";
        header("location: notification.php");
        die();
    }

    $receiver_name = mysqli_real_escape_string($connection, $_POST["receiver_name"]);
    $receiver_address = mysqli_real_escape_string($connection, $_POST["receiver_address"]);

    $receiver_phone_number = mysqli_real_escape_string($connection, $_POST["receiver_phone_number"]);

    if(strlen($receiver_phone_number) < 10 || strlen($receiver_phone_number) > 11)
    {
        $_SESSION["notification"] = "Receiver's phone number is invalid.";
        $_SESSION["redirect"] = "user.delivery_new.php";
        header("location: notification.php");
        die();
    }

    if(preg_match("/[0-9]{10,11}/", $receiver_phone_number) < 1)
    {
        $_SESSION["notification"] = "Receiver's phone number contains invalid character.";
        $_SESSION["redirect"] = "user.delivery_new.php";
        header("location: notification.php");
        die();
    }

    $goods = mysqli_real_escape_string($connection, $_POST["goods"]);

    $query = "update parcel set sender_name = '$sender_name', sender_phone_number = '$sender_phone_number', receiver_name = '$receiver_name', receiver_address = '$receiver_address', receiver_phone_number = '$receiver_phone_number', goods = '$goods' where id = '$parcel_id';";
    mysqli_query($connection, $query);

    $_SESSION["notification"] = "Your delivery has been editted.";
    $_SESSION["redirect"] = "user.delivery.php";
    header("location: notification.php");
    die();
?>