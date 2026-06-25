<?php
    session_start();
    
    include "user.authorization.php";
?>
<html>
    <head>
        <title>Add Delivery | Logistics System</title>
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
            <h2>Add Delivery</h2>
            <br>
            <form action="user.delivery_new_engine.php" method="post" class="delivery">
                <h3>Sender Details</h3>
                <div class="center">
                    <table>
                        <tr>
                            <th>Name</th>
                        </tr>
                        <tr>
                            <td><input type="text" name="sender_name" required></td>
                            
                        </tr>
                        <tr>
                            <th>Phone Number</th>
                        </tr>
                        <tr>
                            <td><input type="text" name="sender_phone_number" required></td>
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
                            <td><input type="text" name="receiver_name" required></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                        </tr>
                        <tr>
                            <td><textarea name="receiver_address" rows="4" required></textarea></td>
                        </tr>
                        <tr>
                            <th>Phone Number</th>
                        </tr>
                        <tr>
                            <td><input type="text" name="receiver_phone_number" required></td>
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
                                <td><textarea name="goods" rows="20" required></textarea></td>
                            </tr>
                        </table>
                    </div>
                    <p><b>Important: </b>Each item must be by a comma and a blank space, e.g. "Samsung Galaxy A52, USB Type-C 5m".</p>
                </div>
                <br><br>
                <div class="center">
                    <button type="reset"><img src="clear_black_24dp.svg">Reset</button>
                    <button type="submit"><img src="send_black_24dp.svg">Request</button>
                </div>
            </form>
        </div>
    </body>
</html>