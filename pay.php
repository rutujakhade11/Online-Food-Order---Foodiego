<?php
session_start();
include("connection/connect.php"); // Database Connection

// Razorpay API Keys
define('RAZORPAY_KEY_ID', 'rzp_test_oXNkPqtrVUhlmy');
define('RAZORPAY_KEY_SECRET', '2oLC6nxN3YhdyXOnxFLvMCPX');

// Redirect if not logged in
if (empty($_SESSION["user_id"])) {
    header('location:login.php');
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch the last order's grand_total from users_orders
$order_query = "SELECT grand_total FROM users_orders WHERE u_id = '$user_id' ORDER BY o_id DESC LIMIT 1";
$order_result = mysqli_query($db, $order_query);

if (!$order_result) {
    die("Query Failed: " . mysqli_error($db));
}

$order_row = mysqli_fetch_assoc($order_result);
$grand_total = $order_row['grand_total'] ?? 0;

if ($grand_total <= 0) {
    echo "<script>alert('Invalid order amount!'); window.location.href='index.php';</script>";
    exit();
}

// Fetch user details (f_name, l_name) from users table
$user_query = "SELECT f_name, l_name FROM users WHERE u_id = '$user_id'";
$user_result = mysqli_query($db, $user_query);
$user_row = mysqli_fetch_assoc($user_result);

$f_name = $user_row['f_name'] ?? 'User';
$l_name = $user_row['l_name'] ?? '';


// Payment Processing: Handle Razorpay callback
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['razorpay_payment_id'])) {
    $payment_id = $_POST['razorpay_payment_id']; 
    $amount = $_POST['amount'] ?? $grand_total;  
    $date = date("Y-m-d H:i:s");

    // Insert payment record
    $query = "INSERT INTO payment (user_id, amount, payment_method, payment_date, transaction_id) 
              VALUES ('$user_id', '$grand_total', 'Razorpay', '$date', '$payment_id')";
    
    if (mysqli_query($db, $query)) {
        echo "<script>alert('Payment Successful!'); window.location.href='index.php';</script>";
        exit();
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
    
    <!-- Bootstrap CSS -->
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

<!-- Header Section -->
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
        "description": "Payment",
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
