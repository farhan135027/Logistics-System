<?php
    session_start();

    include "general.authorization.php";
?>
<html>
    <head>
        <title>Home | Logistics System</title>
        <link rel="shortcut icon" href="logo.png" type="image/x-icon">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="header">
            <div class="center">
                <img src="logo.png">
                <h1>Logistics System</h1>
            </div>
        </div>
        <div class="leftcolumn">
            <?php
                include "general.navigation.php";
            ?>
        </div>
        <div class="rightcolumn">
            <h2>Welcome to Logistics System</h2>
            <p>You will need to <a href="general.login.php">log in</a> to get the permission to use <b>Logistics System</b>.</p>
            <p>No account? <a href="general.signup.php">Sign up</a> now!</p>
        </div>
    </body>
</html>