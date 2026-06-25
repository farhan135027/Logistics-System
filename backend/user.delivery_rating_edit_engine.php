<?php
    session_start();
    
    include "user.authorization.php";
    include "connection.php";

    $rating_id = mysqli_real_escape_string($connection, $_POST["rating_id"]);
    $score = mysqli_real_escape_string($connection, $_POST["score"]);
    $feedback = mysqli_real_escape_string($connection, $_POST["feedback"]);

    if($feedback == null)
    {
        $query = "update rating set score = '$score', feedback = null where id = '$rating_id';";
    }
    else
    {
        $query = "update rating set score = '$score', feedback = '$feedback' where id = '$rating_id';";
    }
    mysqli_query($connection, $query);

    $_SESSION["notification"] = "Your rating has been editted.";
    $_SESSION["redirect"] = "user.delivery.php";
    header("location: notification.php");
    die();
?>