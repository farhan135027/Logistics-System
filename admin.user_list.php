<?php
    session_start();
    
    include "admin.authorization.php";
?>
<html>
    <head>
        <title>User List | Logistics System</title>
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
            <h2>User List</h2>
            <div class="center">
                <?php
                    include "connection.php";
                            
                    $query = "select * from user";
                    $result = mysqli_query($connection, $query);

                    if(mysqli_num_rows($result) < 1)
                    {
                        ?>
                        <p>There is no user.</p>
                        <?php
                    }
                    else
                    {
                    ?>
                        <table>
                            <tr>
                                <th>No.</th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                            <?php
                                $i = 1;
                                while($row = mysqli_fetch_assoc($result))
                                {
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><input type="text" name="id" value="<?php echo $row["id"]; ?>" readonly></td>
                                        <td><input type="text" name="name" value="<?php echo $row["name"]; ?>" readonly></td>
                                        <td>
                                            <form action="admin.user_delete_engine.php" method="post">
                                                <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                                <button type="submit"><img src="delete_black_24dp.svg">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                    $i++;
                                }
                            ?>
                        </table>
                    <?php
                    }
                ?>
            </div>
        </div>
    </body>
</html>