<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

if (empty($_SESSION["d_id"])) {
    header('location:index.php');
    exit();
}

$deliveryboy_id = $_SESSION['d_id'];
$delivery_name = $_SESSION['delivery_name'];

// Updated SQL query with grand_total
$sql = "SELECT uo.*, u.username, u.address AS user_address, r.title AS restaurant_name, r.address AS restaurant_address 
        FROM users_orders uo
        LEFT JOIN users u ON uo.u_id = u.u_id
        LEFT JOIN restaurant r ON uo.rs_id = r.rs_id
        WHERE uo.delivery_boy_id = '$deliveryboy_id'";

$result = mysqli_query($db, $sql);

if (!$result) {
    echo "SQL Error: " . mysqli_error($db);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Assigned Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="fix-header">
    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
        </svg>
    </div>
    <div id="main-wrapper">
        <div class="header">
            <nav class="navbar top-navbar navbar-expand-md navbar-light">
                <div class="navbar-header">
                    <a class="navbar-brand" href="dashboard.php">
                        <span>
                            <h1 style="color: #ff5733; font-size: 50px; font-weight: bold; text-shadow: 3px 3px 5px rgba(0, 0, 0, 0.3); font-family: 'Arial', sans-serif; background: linear-gradient(to right, #ff5733, #ffbd69); -webkit-background-clip: text; -webkit-text-fill-color: transparent; display: inline-block; line-height: normal; padding-bottom: 5px;">
                                Foodiego
                            </h1>
                        </span>
                    </a>
                </div>
                <div class="navbar-collapse">
                    <ul class="navbar-nav mr-auto mt-md-0"></ul>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-muted" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="images/admin.jpg" alt="user" class="profile-pic" /></a>
                        <div class="dropdown-menu dropdown-menu-right animated zoomIn">
                            <ul class="dropdown-user">
                                <li><a href="logout.php"><i class="fa fa-power-off"></i> Logout</a></li>
                            </ul>
                        </div>
                    </li>
                </div>
            </nav>
        </div>

        <div class="left-sidebar">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="nav-devider"></li>
                        <li class="nav-label">Home</li>
                        <li><a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
                        <li class="nav-label">Log</li>
                        <li><a href="update_profile.php"><i class="fa fa-user f-s-20"></i><span>Profile</span></a></li>
                        <li><a href="assign_order.php"><i class="fa fa-archive f-s-20 color-warning"></i><span class="hide-menu">Assign Orders</span></a></li>
                        <li><a href="order_status.php"><i class="fa fa-archive f-s-20 color-warning"></i><span class="hide-menu">Order Status</span></a></li>
                        <li><a href="complete_order.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i><span>Complete Orders</span></a></li>
                        </ul>
                </nav>
            </div>
        </div>

        <div class="page-wrapper">
            <div style="padding-top: 10px;"></div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="col-lg-12">
                            <div class="card card-outline-primary">
                                <div class="card-header">
                                    <h4 class="m-b-0 text-white">Assigned Orders</h4>
                                </div>
                                <div class="table-responsive m-t-40">
                                    <table id="myTable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Order ID</th>
                                                <th>Username</th>
                                                <th>Restaurant</th>
                                                <th>Restaurant Address</th>
                                                <th>Title</th>
                                                <th>Quantity</th>
                                                <th>Total</th>
                                                <th>User Address</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($rows = mysqli_fetch_array($result)) {
                                                    echo "<tr>";
                                                    echo "<td>" . htmlspecialchars($rows['o_id']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($rows['username']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($rows['restaurant_name']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($rows['restaurant_address']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($rows['title']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($rows['quantity']) . "</td>";
                                                    echo "<td>Rs " . htmlspecialchars($rows['grand_total']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($rows['user_address']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($rows['status']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($rows['date']) . "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='10'>No orders assigned to you.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include "include/footer.php"; ?>
        </div>
    </div>

    <script src="js/lib/jquery/jquery.min.js"></script>
    <script src="js/lib/bootstrap/js/popper.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/sidebarmenu.js"></script>
    <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="js/custom.min.js"></script>
</body>
</html>
