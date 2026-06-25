<?php
    session_start();
    
    include "admin.authorization.php";
?>
<html>
    <head>
        <title>Edit Info | Logistics System</title>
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
                include "admin.navigation.php";
            ?>
        </div>
        <div class="rightcolumn">
            <h2>Edit Info</h2>
            <div class="center">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Password</th>
                        <th>Action</th>
                    </tr>
                    <tr>
                        <?php
                            include "connection.php";

                            $id = $_POST["id"];

                            $query = "select * from admin where id = '$id';";
                            $result = mysqli_query($connection, $query);

                            $row = mysqli_fetch_assoc($result);
                            ?>
                            <form action="admin.edit_info_engine.php" method="post">
                                <td><input type="text" name="id" value="<?php echo $row["id"]; ?>" readonly></td>
                                <td><input type="text" name="name" value="<?php echo $row["name"]; ?>" required></td>
                                <td><input type="text" name="password" value="<?php echo $row["password"]; ?>" required></td>
                                <td>
                                    <button type="submit"><img src="done_black_24dp.svg">Save</button>
                            </form>
                                    <a href="admin.info.php"><button><img src="clear_black_24dp.svg">Cancel</button></a>
                                </td>
                    </tr>
                </table>
            </div>
            <br>
            <p><b>Format</b></p>
            <div class="center" style="text-align: left">
                <p><b>Password</b> - Must be between 8 - 32 characters long, and contains at least 1 capital letter, 1 number and 1 symbol.</p>
            </div>
        </div>
    </body>
</html>