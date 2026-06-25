<?php
    session_start();
    
    include "user.authorization.php";
?>
<html>
    <head>
        <title>Add Rating | Logistics System</title>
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
                $parcel_id = mysqli_real_escape_string($connection, $_POST["parcel_id"]);
            ?>
            <h2>Add Rating for <?php  echo $_POST["tracking_number"]; ?></h2>
            <br>
            <div class="center">
                <div class="center">
                    <form action="user.delivery_rating_new_engine.php" method="post" class="rating">
                        <table>
                            <tr>
                                <th>Score</th>
                            </tr>
                            <tr>
                                <td>
                                    <label for="score">Score: </label>
                                    <select name="score">
                                        <option value="1">1 - Very dissatisfied</option>
                                        <option value="2">2 - Dissatisfied</option>
                                        <option value="3" selected="selected">3 - Satisfied</option>
                                        <option value="4">4 - Very satisfied</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th>Feedback</th>
                            </tr>
                            <tr>
                                <td>
                                    <textarea name="feedback" rows="20"></textarea>
                                </td>
                            </tr>
                        </table>
                        <br><br>
                        <div class="center">
                            <input type="hidden" name="parcel_id" value="<?php echo $parcel_id; ?>">
                            <button type="submit"><img src="done_black_24dp.svg">Add</button>
                    </form>
                            <a href="user.delivery.php"><img src="clear_black_24dp.svg">Cancel</a>
                        </div>
                </div>
            </div>
        </div>
    </body>
</html>