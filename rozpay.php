<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("connection/connect.php");
require('vendor/autoload.php'); // Razorpay SDK
use Razorpay\Api\Api;

// Redirect to login if not logged in
if (empty($_SESSION["user_id"])) {
    header('location:login.php');
    exit();
}

// Initialize Razorpay API
$api_key = "your_razorpay_key";
$api_secret = "your_razorpay_secret";
$api = new Api($api_key, $api_secret);

// Calculate total order amount
$item_total = 0;
if (!empty($_SESSION["cart_item"])) {
    foreach ($_SESSION["cart_item"] as $item) {
        $item_total += ($item["price"] * $item["quantity"]);
    }
}

// Generate Razorpay Order
$order = $api->order->create([
    'receipt' => uniqid(),
    'amount' => $item_total * 100, // Razorpay works in paise
    'currency' => 'INR',
    'payment_capture' => 1 // Auto capture
]);
$order_id = $order['id'];

// Handle OTP Generation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['generate_otp'])) {
    $otp = rand(100000, 999999);
    $_SESSION['otp'] = $otp;
    $phone = $_SESSION['user_phone'];
    $email = $_SESSION['user_email'];
    
    // Send OTP to Phone (Use any SMS API like Twilio)
    send_sms($phone, "Your OTP is: $otp");
    
    // Send OTP to Email
    mail($email, "Payment OTP", "Your OTP is: $otp");
    
    echo "<script>alert('OTP Sent! Check your phone and email.');</script>";
}

// Handle Payment Processing
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['verify_otp'])) {
    $entered_otp = $_POST['otp'];
    if ($entered_otp == $_SESSION['otp']) {
        $user_id = $_SESSION['user_id'];
        $amount = $item_total;
        $status = "Completed";
        $date = date("Y-m-d H:i:s");
        
        $query = "INSERT INTO payment (user_id, amount, payment_method, payment_status, payment_date) 
                  VALUES ('$user_id', '$amount', 'Razorpay', '$status', '$date')";
        
        if (mysqli_query($db, $query)) {
            echo "<script>alert('Payment Successful!'); window.location.href = 'index.php';</script>";
        } else {
            echo "Error: " . mysqli_error($db);
        }
    } else {
        echo "<script>alert('Invalid OTP! Try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Razorpay Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <form method="POST">
        <button type="button" onclick="payWithRazorpay()">Pay with Razorpay</button>
        <input type="hidden" id="order_id" value="<?php echo $order_id; ?>">
    </form>
    <form method="POST">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit" name="verify_otp">Verify OTP</button>
    </form>

    <script>
    function payWithRazorpay() {
        var options = {
            "key": "<?php echo $api_key; ?>",
            "amount": "<?php echo $item_total * 100; ?>",
            "currency": "INR",
            "name": "Online Food Ordering",
            "description": "Order Payment",
            "order_id": "<?php echo $order_id; ?>",
            "handler": function (response) {
                document.getElementById('otp_form').style.display = 'block';
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.open();
    }
    </script>
</body>
</html>
