<?php
    session_start();

    include "user.authorization.php";
    include "connection.php";

    $parcel_id = mysqli_real_escape_string($connection, $_POST["parcel_id"]);
    $score = mysqli_real_escape_string($connection, $_POST["score"]);
    $feedback = mysqli_real_escape_string($connection, $_POST["feedback"]);

    if($feedback == null)
    {
        $query = "insert into rating (score) values ('$score');";
    }
    else
    {
        $query = "insert into rating (score, feedback) values ('$score', '$feedback');";
    }

    mysqli_query($connection, $query);

    $rating_id = mysqli_insert_id($connection);
    $query = "update parcel set rating_id = '$rating_id' where id = '$parcel_id';";
    mysqli_query($connection, $query);

    $_SESSION["notification"] = "Your rating has been added.";
    $_SESSION["redirect"] = "user.delivery.php";
    header("location: notification.php");
    die();
?>