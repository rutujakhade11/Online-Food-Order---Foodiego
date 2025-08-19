<!DOCTYPE html>
<html lang="en">
<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

if (isset($_POST['search'])) {
    $f_name = mysqli_real_escape_string($db, $_POST['f_name']);
    $l_name = mysqli_real_escape_string($db, $_POST['l_name']);

    $query = "SELECT * FROM payment WHERE f_name LIKE '%$f_name%' AND l_name LIKE '%$l_name%'";
    $result = mysqli_query($db, $query);
}

if (isset($_GET['del_id'])) {
    $del_id = $_GET['del_id'];
    mysqli_query($db, "DELETE FROM payment WHERE id = '$del_id'");
    header("Location: search_payment.php");
}
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Payment Details</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2 class="text-center">Search Payment Details</h2>
        
        <form action="" method="post">
            <div class="form-group">
                <label>First Name:</label>
                <input type="text" name="f_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" name="l_name" class="form-control" required>
            </div>
            <button type="submit" name="search" class="btn btn-primary">Search</button>
        </form>

        <?php if (isset($result)) { ?>
            <h3 class="mt-4">Payment Records</h3>
            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['f_name']} {$row['l_name']}</td>
                                    <td>{$row['amount']}</td>
                                    <td>{$row['payment_method']}</td>
                                    <td>{$row['date']}</td>
                                    <td>
                                        <a href='?del_id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No Records Found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
</body>
</html>
