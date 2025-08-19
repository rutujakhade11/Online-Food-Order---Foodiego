<?php
session_start();
include("connection/connect.php"); // Database Connection

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';

// Razorpay API Keys
define('RAZORPAY_KEY_ID', 'rzp_test_oXNkPqtrVUhlmy');
define('RAZORPAY_KEY_SECRET', '2oLC6nxN3YhdyXOnxFLvMCPX');

// Redirect if not logged in
if (empty($_SESSION["user_id"])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch user details (including email)
$user_query = "SELECT f_name, l_name, email FROM users WHERE u_id = '$user_id'";
$user_result = mysqli_query($db, $user_query);
$user_row = mysqli_fetch_assoc($user_result);

$f_name = $user_row['f_name'] ?? 'User';
$l_name = $user_row['l_name'] ?? '';
$user_email = $user_row['email'] ?? '';

// Fetch the last order's grand_total and order ID from users_orders
$order_query = "SELECT grand_total, o_id FROM users_orders WHERE u_id = '$user_id' ORDER BY o_id DESC LIMIT 1";
$order_result = mysqli_query($db, $order_query);

if (!$order_result) {
    die("Query Failed: " . mysqli_error($db));
}

$order_row = mysqli_fetch_assoc($order_result);
$grand_total = $order_row['grand_total'] ?? 0;
$order_id = $order_row['o_id'] ?? 'N/A';

if ($grand_total <= 0) {
    echo "<script>alert('Invalid order amount!'); window.location.href='index.php';</script>";
    exit();
}

// Payment Processing: Handle Razorpay callback
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['razorpay_payment_id'])) {
    $payment_id = $_POST['razorpay_payment_id'];
    $amount = $_POST['amount'] ?? $grand_total;
    $date = date("Y-m-d H:i:s");

    // Insert payment record
    $query = "INSERT INTO payment (user_id, amount, payment_method, payment_date, transaction_id)
              VALUES ('$user_id', '$grand_total', 'Razorpay', '$date', '$payment_id')";

    if (mysqli_query($db, $query)) {
        // Send Email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; // Replace with your SMTP host
            $mail->SMTPAuth   = true;
            $mail->Username   = 'rutujakhade1104@gmail.com'; // Replace with your SMTP username (your email address)
            $mail->Password   = 'pxhq xsae iopg xtth';    // Replace with your SMTP password (your Gmail App Password)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('rutujakhade1104@gmail.com', 'Foodiego'); // Replace with your email and name
            $mail->addAddress($user_email, $f_name . ' ' . $l_name);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Payment Confirmation - Foodiego Order #' . $order_id;
            $mail->Body    = "
                <h3>Hi {$f_name},</h3>
                <p>Thank you for your payment for order #<strong>{$order_id}</strong> at Foodiego!</p>
                <p><strong>Transaction ID:</strong> {$payment_id}</p>
                <p><strong>Amount Paid:</strong> ₹" . number_format($grand_total, 2) . "</p>
                <p><strong>Date:</strong> {$date}</p>
                <br>
                <p>Best regards,<br>Your Foodiego Team</p>
            ";

            $mail->send();
            echo "<script>alert('Payment Successful & Email Sent!'); window.location.href='index.php';</script>";
            exit();
        } catch (Exception $e) {
            echo "<script>alert('Payment Successful, but email not sent. Error: {$mail->ErrorInfo}'); window.location.href='index.php';</script>";
        }
    } else {
        echo "Database Error: " . mysqli_error($db);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .header-bg {
            background: url('images/menu-bg.jpg') no-repeat center center;
            background-size: cover;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 3px solid #ffc107;
        }
        .header-bg .logo {
            width: 150px;
            cursor: pointer;
        }
        .container {
            max-width: 500px;
            margin-top: 50px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .btn-pay {
            width: 100%;
            font-size: 18px;
            font-weight: bold;
            background: #28a745;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
        }
        .btn-pay:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<header class="header-bg">
    <a href="index.php">
        <img src="images/logo.png" alt="Logo" class="logo">
    </a>
</header>

<div class="container text-center">
    <h2 class="mb-4">Checkout</h2>

    <p><strong>User ID:</strong> <?php echo $user_id; ?></p>
    <p><strong>Name:</strong> <?php echo $f_name . " " . $l_name; ?></p>
    <p><strong>Grand Total:</strong> ₹<?php echo number_format($grand_total, 2); ?></p>

    <button id="razorpayButton" class="btn-pay">Pay with Razorpay</button>
</div>

<script>
    var options = {
        "key": "<?php echo RAZORPAY_KEY_ID; ?>",
        "amount": <?php echo $grand_total * 100; ?>,
        "currency": "INR",
        "name": "Foodiego",
        "description": "Payment for Order #<?php echo $order_id; ?>",
        "handler": function (response) {
            var form = document.createElement("form");
            form.method = "POST";
            form.action = "payment.php";

            var payment_id = document.createElement("input");
            payment_id.type = "hidden";
            payment_id.name = "razorpay_payment_id";
            payment_id.value = response.razorpay_payment_id;
            form.appendChild(payment_id);

            var amount = document.createElement("input");
            amount.type = "hidden";
            amount.name = "amount";
            amount.value = "<?php echo $grand_total; ?>";
            form.appendChild(amount);

            document.body.appendChild(form);
            form.submit();
        }
    };
    var rzp1 = new Razorpay(options);
    document.getElementById('razorpayButton').onclick = function (e) {
        rzp1.open();
        e.preventDefault();
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>