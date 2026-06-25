<?php
    session_start();

    include "general.authorization.php";
?>
<html>
    <head>
        <title>Log In | Logistics System</title>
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
            <h2>Who are you?</h2>
            <p>Please select the access level to login.</p>
            <br>
            <a href="general.login_admin.php"><button><img src="account_circle_black_24dp.svg">Admin</button></a>
            <a href="general.login_user.php"><button><img src="face_black_24dp.svg">User</button></a>
        </div>
    </body>
</html>