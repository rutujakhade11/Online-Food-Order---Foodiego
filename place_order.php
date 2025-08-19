<?php
include("connection/connect.php");
session_start();

if (empty($_SESSION["user_id"])) {
    echo json_encode(["status" => "error", "message" => "User not logged in."]);
    exit();
}

$user_id = $_SESSION["user_id"];
$payment_method = trim($_POST['payment_method']);
$order_total = floatval($_POST['order_total']);
$transaction_id = isset($_POST['transaction_id']) ? trim($_POST['transaction_id']) : NULL;

// Validations
if (empty($payment_method) || $order_total <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid payment details."]);
    exit();
}

if ($payment_method === "PayPal" && empty($transaction_id)) {
    echo json_encode(["status" => "error", "message" => "Transaction ID missing for online payment."]);
    exit();
}

// Insert into database
$query = "INSERT INTO payments (user_id, order_total, payment_method, payment_status, transaction_id)
          VALUES (?, ?, ?, 'Completed', ?)";

$stmt = mysqli_prepare($db, $query);
mysqli_stmt_bind_param($stmt, "idss", $user_id, $order_total, $payment_method, $transaction_id);
$result = mysqli_stmt_execute($stmt);

if ($result) {
    echo json_encode(["status" => "success", "message" => "Payment recorded successfully."]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($db)]);
}
?>
