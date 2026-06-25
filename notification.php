<?php
    session_start();
?>
<html>
    <head>
        <title>Notification | Logistics System</title>
        <link rel="shortcut icon" href="logo.png" type="image/x-icon">
        <link rel="stylesheet" href="style.css">
        <meta http-equiv="refresh" content="5; url=<?php echo $_SESSION["redirect"]; ?>">
        <script>
            function countdown()
            {
                var i = document.getElementById("counter");

                if(parseInt(i.innerHTML) != 1)
                {
                    i.innerHTML = parseInt(i.innerHTML) - 1;
                }
            }

            setInterval(function(){ countdown(); }, 1000);
        </script>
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
                if(isset($_SESSION["user_id"]))
                {
                    include "user.navigation.php";
                }
                else if(isset($_SESSION["admin_id"]))
                {
                    include "admin.navigation.php";
                }
                else
                {
                    include "general.navigation.php";
                }
            ?>
        </div>
        <div class="rightcolumn">
            <p><?php echo $_SESSION["notification"]; ?></p>
            <p>Redirecting in <span id="counter">5</span> seconds...</p>
        </div>
    </body>
</html>