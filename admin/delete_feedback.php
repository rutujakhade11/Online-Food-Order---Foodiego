<?php
include("../connection/connect.php");
session_start();

if (isset($_GET['feedback_del'])) {
    $id = $_GET['feedback_del'];
    
    $query = "DELETE FROM feedback WHERE id = '$id'";
    $result = mysqli_query($db, $query);
    
    if ($result) {
        echo "<script>alert('Feedback deleted successfully!'); window.location.href='all_feedback.php';</script>";
    } else {
        echo "<script>alert('Error deleting feedback!'); window.location.href='all_feedback.php';</script>";
    }
} else {
    echo "<script>window.location.href='all_feedback.php';</script>";
}
?>
