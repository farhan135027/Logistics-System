<?php
    session_start();

    include "user.authorization.php";
    include "connection.php";

    $parcel_id = mysqli_real_escape_string($connection, $_POST["id"]);

    $query = "update parcel set user_id = null where id = '$parcel_id';";
    mysqli_query($connection, $query);
    
    $query = "delete from tracking_number where parcel_id = '$parcel_id';";
    mysqli_query($connection, $query);
    
    $query = "delete from parcel where id = '$parcel_id';";
    mysqli_query($connection, $query);

    $_SESSION["notification"] = "Your delivery has been cancelled.";
    $_SESSION["redirect"] = "user.delivery.php";
    header("location: notification.php");
    die();
?>