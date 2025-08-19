<?php
include("connection/connect.php");
include_once 'product-action.php';
session_start();
error_reporting(0);

function function_alert() {     
    echo "<script>alert('Thank you. Your Order has been placed!');</script>"; 
    echo "<script>window.location.replace('payment.php');</script>"; 
} 

if(empty($_SESSION["user_id"])) {
    header('location:login.php');
} else {
    $item_total = 0; // Initialize total price

    foreach ($_SESSION["cart_item"] as $item) {
        $item_total += ($item["price"] * $item["quantity"]); 
    }

    // Apply delivery charges
    $delivery_charge = ($item_total < 500) ? 50 : 0;
    $grand_total = $item_total + $delivery_charge;

   if(isset($_POST['submit'])) {
    foreach ($_SESSION["cart_item"] as $item) {
        $SQL = "INSERT INTO users_orders (u_id, title, quantity, price, grand_total) 
                VALUES ('".$_SESSION["user_id"]."', '".$item["title"]."', '".$item["quantity"]."', '".$item["price"]."', '".$grand_total."')";
        mysqli_query($db, $SQL);
    }

    unset($_SESSION["cart_item"]); // Clear cart after order
    $success = "Thank you. Your order has been placed!";
    function_alert();

 }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Checkout || Online Food Ordering System</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <span style="color:green;"><?php echo $success; ?></span>
</div>

<div class="container m-t-30">
    <form action="" method="post">
        <div class="widget clearfix">
            <div class="widget-body">
                <div class="cart-totals margin-b-20">
                    <div class="cart-totals-title">
                        <h4>Cart Summary</h4>
                    </div>
                    <div class="cart-totals-fields">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td>Cart Subtotal</td>
                                    <td>₹<?php echo number_format($item_total, 2); ?></td>
                                </tr>
                                <tr>
                                    <td>Delivery Charges</td>
                                    <td>₹<?php echo number_format($delivery_charge, 2); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-color"><strong>Grand Total</strong></td>
                                    <td class="text-color"><strong>₹<?php echo number_format($grand_total, 2); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="payment-option">
                    <p class="text-xs-center">
                        <input type="submit" onclick="return confirm('Do you want to confirm the order?');" 
                               name="submit" class="btn btn-success btn-block" value="Place Order">
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include "include/footer.php" ?>
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html> 