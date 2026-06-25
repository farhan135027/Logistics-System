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
            <h2>Edit Rating for <?php echo $_POST["tracking_number"]; ?></h2>
            <div class="center">
                <div class="center">
                    <?php
                        include "connection.php";

                        $rating_id = mysqli_real_escape_string($connection, $_POST["rating_id"]);
                        $score = mysqli_real_escape_string($connection, $_POST["score"]);
                        $feedback = mysqli_real_escape_string($connection, $_POST["feedback"]);
                    
                        $query = "select * from rating where id = '$rating_id';";
                        $result = mysqli_query($connection, $query);

                        $row = mysqli_fetch_assoc($result);
                    ?>
                    <form action="user.delivery_rating_edit_engine.php" method="post" class="rating">
                        <table>
                            <tr>
                                <th>Score</th>
                            </tr>
                            <tr>
                                <td>
                                    <label for="score">Score: </label>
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
                                    <textarea name="feedback" rows="20"><?php echo $row["feedback"]; ?></textarea>
                                </td>
                            </tr>
                        </table>
                        <br><br>
                        <div class="center">
                            <input type="hidden" name="rating_id" value="<?php echo $rating_id; ?>">
                            <button type="submit">Save</button>
                    </form>
                            <a href="user.delivery.php"><img src="clear_black_24dp.svg">Cancel</a>
                        </div>
                </div>
            </div>
        </div>
    </body>
</html>