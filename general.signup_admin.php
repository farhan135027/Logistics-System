<?php
    session_start();

    include "general.authorization.php";
?>
<html>
    <head>
        <title>Sign Up (Admin) | Logistics System</title>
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
            <h2>Sign Up as Admin</h2>
            <div class="center signup" style="text-align: left">
                <form action="general.signup_admin_engine.php" method="post">
                    <div>
                        <label for="id">ID</label>
                        <input type="text" name="id" placeholder="WXYZ1234" required>
                    </div>
                    <div>
                        <label for="name">Name</label>
                        <input type="text" name="name" required>
                    </div>
                    <div>
                        <label for="password">Password</label>
                        <input type="password" name="password" placeholder="abcdeF1@" required>
                    </div>
                    <div class="center">
                        <button type="reset"><img src="clear_black_24dp.svg">Reset</button>
                        <button type="submit"><img src="send_black_24dp.svg">Sign Up</button>
                    </div>
                </form>
            </div>
            <br>
            <p><b>Format</b></p>
            <div class="center" style="text-align: left">
                <p><b>ID</b> - Must be 8 characters long, and starts with 4 letters (case-insensitive) and ends with 4-digit number, e.g. WXYZ1234</p>
                <p><b>Password</b> - Must be between 8 - 32 characters long, and contains at least 1 capital letter, 1 number and 1 symbol.</p>
            </div>
        </div>
    </body>
</html>