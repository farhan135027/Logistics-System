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
            <?php
                include "connection.php";
                    
                $tracking_number = mysqli_real_escape_string($connection, $_POST["tracking_number"]);
                $status = mysqli_real_escape_string($connection, $_POST["status"]);
                $id = mysqli_real_escape_string($connection, $_POST["id"]);
            ?>
            <h2>Delivery Details of <?php  echo $_POST["tracking_number"]; ?></h2>
            <p>Status: <?php  echo $_POST["status"]; ?></p>
            <br>
            <?php
                $query = "select * from parcel where id = '$id';";
                $result = mysqli_query($connection, $query);

                $row = mysqli_fetch_assoc($result);
            ?>
            <div class="delivery">
                <h3>Sender Details</h3>
                <div class="center">
                    <table>
                        <tr>
                            <th>Name</th>
                        </tr>
                        <tr>
                            <td><input type="text" value="<?php echo $row["sender_name"]; ?>" readonly></td>
                            
                        </tr>
                        <tr>
                            <th>Phone Number</th>
                        </tr>
                        <tr>
                            <td><input type="text" value="<?php echo $row["sender_phone_number"]; ?>" readonly></td>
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
                            <td><input type="text" value="<?php echo $row["receiver_name"]; ?>" readonly></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                        </tr>
                        <tr>
                            <td><textarea rows="4" readonly><?php echo $row["receiver_address"]; ?></textarea></td>
                        </tr>
                        <tr>
                            <th>Phone Number</th>
                        </tr>
                        <tr>
                            <td><input type="text" value="<?php echo $row["receiver_phone_number"]; ?>" readonly></td>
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
                                <td><textarea rows="20" readonly><?php echo $row["goods"]; ?></textarea></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <br><br>
            </div>
            <?php
                if($status != "Completed")
                {
                    ?>
                    <div class="center delivery">
                        <form action="user.delivery_details_complete_engine.php" method="post">
                            <input type="hidden" name="tracking_number" value="<?php echo $tracking_number; ?>">
                            <button type="submit"><img src="done_black_24dp.svg">Mark as completed</button>
                        </form>
                        <form action="user.delivery_details_edit.php" method="post">
                            <input type="hidden" name="parcel_id" value="<?php echo $row["id"]; ?>">
                            <input type="hidden" name="tracking_number" value="<?php echo $tracking_number; ?>">
                            <button type="submit"><img src="create_black_24dp.svg">Edit</button>
                        </form>
                        <form action="user.delivery_details_delete_engine.php" method="post">
                            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                            <button type="submit"><img src="delete_black_24dp.svg">Delete</button>
                        </form>
                    </div>
                    <?php
                }
                else
                {
                    ?>
                    <h3>Rating</h3>
                    <?php
                    if($row["rating_id"] == NULL)
                    {
                        ?>
                        <p>Give our service some feedback!</p>
                        <form action="user.delivery_rating_new.php" method="post">
                            <input type="hidden" name="tracking_number" value="<?php echo $tracking_number ?>">
                            <input type="hidden" name="parcel_id" value="<?php echo $id ?>">
                            <button type="submit"><img src="note_add_black_24dp.svg">Add rating</button>
                        </form>
                        <?php
                    }
                    else
                    {
                        $rating_id = mysqli_real_escape_string($connection, $row["rating_id"]);
                        $query = "select * from rating where id in (select rating_id from parcel where rating_id = '$rating_id');";
                        $result = mysqli_query($connection, $query);

                        $row = mysqli_fetch_assoc($result);
                        ?>
                        <div class="center">
                            <div class="center">
                                <form action="user.delivery_rating_edit.php" method="post" class="rating">
                                    <table>
                                        <tr>
                                            <th>Score</th>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label for="">Score: </label>
                                                <select name="score">
                                                    <option value="1" <?php if($row["score"] == 1) echo "selected='selected'" ?>>1 - Very dissatisfied</option>
                                                    <option value="2" <?php if($row["score"] == 2) echo "selected='selected'" ?>>2 - Dissatisfied</option>
                                                    <option value="3" <?php if($row["score"] == 3) echo "selected='selected'" ?>>3 - Satisfied</option>
                                                    <option value="4" <?php if($row["score"] == 4) echo "selected='selected'" ?>>4 - Very satisfied</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Feedback</th>
                                        </tr>
                                        <tr>
                                            <td>
                                                <textarea name="feedback" rows="20" readonly><?php echo $row["feedback"]; ?></textarea>
                                            </td>
                                        </tr>
                                    </table>
                                    <br><br>
                                    <div class="center">
                                        <input type="hidden" name="rating_id" value=
                                        "<?php echo $rating_id; ?>">
                                        <input type="hidden" name="tracking_number" value="<?php echo $tracking_number; ?>">
                                        <button type="submit"><img src="create_black_24dp.svg">Edit</button>
                                </form>
                                        <form action="user.delivery_rating_delete_engine.php" method="post">
                                            <input type="hidden" name="rating_id" value="<?php echo $rating_id; ?>">
                                            <button type="submit"><img src="delete_black_24dp.svg">Delete</button>
                                        </form>
                                    </div>
                            </div>
                        </div>
                        <?php
                    }
                }
            ?>
        </div>
    </body>
</html>