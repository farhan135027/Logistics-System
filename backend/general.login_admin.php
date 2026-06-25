<?php
    session_start();

    include "general.authorization.php";
?>
<html>
    <head>
        <title>Log In (Admin) | Logistics System</title>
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
            <h2>Log In as Admin</h2>
            <div class="center login" style="text-align: left">
                <form action="general.login_admin_engine.php" method="post">
                    <div>
                        <label for="id">ID</label>
                        <input type="text" name="id" required>
                    </div>
                    <div>
                        <label for="password">Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="center">
                        <button type="reset"><img src="clear_black_24dp.svg">Reset</button>
                        <button type="submit"><img src="send_black_24dp.svg">Log In</button>
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>