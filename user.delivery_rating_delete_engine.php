<?php
    session_start();

    include "user.authorization.php";
    include "connection.php";

    $rating_id = mysqli_real_escape_string($connection, $_POST["rating_id"]);
    
    $query = "update parcel set rating_id = null where rating_id = '$rating_id';";
    mysqli_query($connection, $query);

    $query = "delete from rating where id = '$rating_id'";
    mysqli_query($connection, $query);

    $_SESSION["notification"] = "Your rating has been deleted.";
    $_SESSION["redirect"] = "user.delivery.php";
    header("location: notification.php");
    die();
?>