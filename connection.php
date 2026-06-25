<?php
    // $servername = "localhost";
    $servername = "database";
    $username = "root";
    // $password = "";
    $password = "admin";
    $databasename = "logistics_system";

    $connection = mysqli_connect($servername, $username, $password, $databasename);

    if(!$connection)
    {
        die("Connection failed: " . mysqli_connect_error());
    }
?>