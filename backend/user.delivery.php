<?php
    session_start();
    
    include "user.authorization.php";
?>
<html>
    <head>
        <title>My Delivery | Logistics System</title>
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
            <h2>My Delivery</h2>
            <div class="center">
                <?php
                    include "connection.php";
                                                
                    $user_id = $_SESSION["user_id"];

                    $query = "select * from tracking_number where parcel_id in (select id from parcel where user_id = '$user_id') order by requested_on;";
                    $result = mysqli_query($connection, $query);

                    if(mysqli_num_rows($result) < 1)
                    {
                        ?>
                        <p>You have not requested for any delivery yet.</p>
                        <p>Go to <a href="user.delivery_new.php">Add Delivery</a> to request for a delivery.</p>
                        <?php
                    }
                    else
                    {
                        ?>
                        <table>
                            <tr>
                                <th>No.</th>
                                <th>Tracking number</th>
                                <th>Status</th>
                                <th>Requested on</th>
                                <th>Completed on</th>
                                <th>Action</th>
                            </tr>
                            <tr>
                                <?php
                                    $i = 1;
                                    while($row = mysqli_fetch_assoc($result))
                                    {
                                        ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $row["tracking_number"]; ?></td>
                                            <td><?php echo $row["status"]; ?></td>
                                            <td><?php echo $row["requested_on"]; ?></td>
                                            <td>
                                                <?php
                                                    if($row["completed_on"] == NULL)
                                                    {
                                                        echo "-";
                                                    }
                                                    else
                                                    {
                                                        echo $row["completed_on"];
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <form action="user.delivery_details.php" method="post">
                                                    <input type="hidden" name="tracking_number" value="<?php echo $row["tracking_number"] ?>">
                                                    <input type="hidden" name="status" value="<?php echo $row["status"] ?>">
                                                    <input type="hidden" name="id" value="<?php echo $row["parcel_id"] ?>">
                                                    <button type="submit"><img src="article_black_24dp.svg">View Details</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
                                        $i++;
                                    }
                                ?>
                            </tr>
                        </table>
                        <?php
                    }
                ?>
            </div>
        </div>
    </body>
</html>