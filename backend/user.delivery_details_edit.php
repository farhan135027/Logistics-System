<?php
    session_start();
    
    include "user.authorization.php";
?>
<html>
    <head>
        <title>Delivery Details | Logistics System</title>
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
            <h2>Delivery Details of <?php  echo $_POST["tracking_number"]; ?></h2>
            <?php
                include "connection.php";

                $parcel_id = mysqli_real_escape_string($connection, $_POST["parcel_id"]);

                $query = "select * from parcel where id = '$parcel_id';";
                $result = mysqli_query($connection, $query);

                $row = mysqli_fetch_assoc($result);
            ?>
            <div class="delivery">
                <h3>Sender Details</h3>
                <form action="user.deliver_details_edit_engine.php" method="post">
                    <div class="center">
                        <table>
                            <tr>
                                <th>Name</th>
                            </tr>
                            <tr>
                                <td><input type="text" name="sender_name" value="<?php echo $row["sender_name"]; ?>"></td>
                                
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                            </tr>
                            <tr>
                                <td><input type="text" name="sender_phone_number" value="<?php echo $row["sender_phone_number"]; ?>"></td>
                            </tr>
                        </table>
                    </div>
                    <br><br>
                    <h3>Receiver Details</h3>
                    <div class="center">
                        <table>
                            <tr>
                                <th>Name</th>
                            </tr>
                            <tr>
                                <td><input type="text" name="receiver_name" value="<?php echo $row["receiver_name"]; ?>"></td>
                            </tr>
                            <tr>
                                <th>Address</th>
                            </tr>
                            <tr>
                                <td><textarea name="receiver_address" rows="4"><?php echo $row["receiver_address"]; ?></textarea></td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                            </tr>
                            <tr>
                                <td><input type="text" name="receiver_phone_number" value="<?php echo $row["receiver_phone_number"]; ?>"></td>
                            </tr>
                        </table>
                    </div>
                    <br><br>
                    <h3>Goods Details</h3>
                    <div class="center">
                        <div class="center">
                            <table>
                                <tr>
                                    <th>Item</th>
                                </tr>
                                <tr>
                                    <td><textarea name="goods" rows="20"><?php echo $row["goods"]; ?></textarea></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <br><br>
                    <div class="center">
                        <input type="hidden" name="parcel_id" value="<?php echo $row["id"]; ?>">
                        <button type="submit">Save</button>
                        <a href="user.delivery.php"><img src="clear_black_24dp.svg">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>