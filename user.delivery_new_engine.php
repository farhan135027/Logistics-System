<?php
    session_start();

    include "user.authorization.php";
    include "connection.php";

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

    $user_id = $_SESSION["user_id"];

    $letters = "AAAABBBBCCCCDDDDEEEEFFFFGGGGHHHHIIIIJJJJKKKKLLLLMMMMNNNNOOOOPPPPQQQQRRRRSSSSTTTTUUUUVVVVWWWWXXXXYYYYZZZZ";
    $numbers = "000000111111222222333333444444555555666666777777888888999999";
    $tracking_number = substr(str_shuffle($letters), 1, 4) . substr(str_shuffle($numbers), 1, 6) . "MY";

    $goods = mysqli_real_escape_string($connection, $_POST["goods"]);

    $query = "insert into parcel (sender_name, sender_phone_number, receiver_name, receiver_address, receiver_phone_number, goods, user_id) values ('$sender_name', '$sender_phone_number', '$receiver_name', '$receiver_address', '$receiver_phone_number', '$goods', '$user_id');";
    mysqli_query($connection, $query);

    $parcel_id = mysqli_insert_id($connection);

    $query = "insert into tracking_number (tracking_number, status, requested_on, parcel_id) values ('$tracking_number', 'Ongoing', now(), '$parcel_id');";
    mysqli_query($connection, $query);
    
    $_SESSION["notification"] = "Your delivery has been added.";
    $_SESSION["redirect"] = "user.delivery.php";
    header("location: notification.php");
    die();
?>