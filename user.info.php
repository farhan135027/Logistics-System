<?php
    session_start();
    
    include "user.authorization.php";
?>
<html>
    <head>
        <title>My Info | Logistics System</title>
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
                include "user.navigation.php";
            ?>
        </div>
        <div class="rightcolumn">
            <h2>My Info</h2>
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
                            
                            $id = $_SESSION["user_id"];

                            $query = "select * from user where id = '$id';";
                            $result = mysqli_query($connection, $query);

                            $row = mysqli_fetch_assoc($result);
                            ?>
                            <td><input type="text" value="<?php echo $row["id"]; ?>" readonly></td>
                            <td><input type="text" value="<?php echo $row["name"]; ?>" readonly></td>
                            <td><input type="password" value="<?php echo $row["password"]; ?>" readonly></td>
                            <td>
                                <form action="user.info_edit.php" method="post">
                                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                    <button type="submit"><img src="create_black_24dp.svg">Edit</button>
                                </form>
                            </td>
                    </tr>
                </table>
            </div>
        </div>
    </body>
</html>