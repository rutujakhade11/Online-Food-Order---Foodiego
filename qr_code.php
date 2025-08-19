<?php
include('include/phpqrcode/qrlib.php');

// Ensure output buffering is off
ob_clean();
header("Content-Type: image/png");

// Define payment UPI link or any other data
$item_total = isset($_GET['amount']) ? $_GET['amount'] : "0.00";
$qrText = "upi://pay?pa=your-upi-id@upi&pn=YourBusinessName&mc=123456&tid=TXN123&tr=123456&tn=Order Payment&am={$item_total}&cu=INR";

// Generate QR Code
QRcode::png($qrText, false, QR_ECLEVEL_L, 10);
?>
