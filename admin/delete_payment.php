<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

if (isset($_GET['payment_del'])) {
    $payment_id = $_GET['payment_del'];

    // Delete query
    $delete_sql = "DELETE FROM payment WHERE id = '$payment_id'";
    $result = mysqli_query($db, $delete_sql);

    if ($result) {
        echo "<script>alert('Payment record deleted successfully!'); window.location.href='all_payments.php';</script>";
    } else {
        echo "<script>alert('Error deleting payment record!'); window.location.href='all_payments.php';</script>";
    }
} else {
    echo "<script>window.location.href='all_payments.php';</script>";
}
?>
