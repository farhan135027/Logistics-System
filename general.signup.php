<?php
    session_start();

    include "general.authorization.php";
?>
<html>
    <head>
        <title>Sign Up | Logistics System</title>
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
            <h2>Select the access level for your new account</h2>
            <p><b>Important:</b> You will not be able to change the access level after finished creating an account.</p>
            <br>
            <a href="general.signup_admin.php"><button><img src="account_circle_black_24dp.svg">Admin</button></a>
            <a href="general.signup_user.php"><button><img src="face_black_24dp.svg">User</button></a>
        </div>
    </body>
</html>