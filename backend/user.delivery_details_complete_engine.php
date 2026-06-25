<?php
    session_start();

    include "user.authorization.php";
    include "connection.php";

    $tracking_number = mysqli_real_escape_string($connection, $_POST["tracking_number"]);

    $query = "update tracking_number set status='Completed', completed_on = now() where tracking_number = '$tracking_number';";
    mysqli_query($connection, $query);
    
    $_SESSION["notification"] = "Your delivery has been marked as completed.";
    $_SESSION["redirect"] = "user.delivery.php";
    header("location: notification.php");
    die();
?>