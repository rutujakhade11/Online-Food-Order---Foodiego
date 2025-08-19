<?php
include("../connection/connect.php");
session_start();
error_reporting(0);

// Fetch unassigned orders, ensuring each u_id is fetched only once
$orders_query = "
    SELECT users_orders.o_id, users.f_name, users.l_name, users_orders.status, users_orders.u_id
    FROM users_orders
    INNER JOIN users ON users_orders.u_id = users.u_id
    WHERE users_orders.delivery_boy_id IS NULL
    GROUP BY users_orders.u_id
";
$orders = mysqli_query($db, $orders_query);

// Fetch available delivery personnel
$delivery_boys_query = "SELECT id, name, phone FROM delivery_boys";
$delivery_boys = mysqli_query($db, $delivery_boys_query);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $delivery_boy_id = $_POST['delivery_boy_id'];

    if (!empty($order_id) && !empty($delivery_boy_id)) {
        $assign_query = "
            UPDATE users_orders
            SET delivery_boy_id = '$delivery_boy_id', status = 'Assigned'
            WHERE o_id = '$order_id'
        ";
        if (mysqli_query($db, $assign_query)) {
            $success_message = "Delivery personnel assigned successfully.";
        } else {
            $error_message = "Error assigning delivery personnel.";
        }
    } else {
        $error_message = "Please select both an order and a delivery personnel.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Assign Delivery Personnel</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="js/lib/jquery/jquery.min.js"></script>
</head>
<body class="fix-header fix-sidebar">
    <div id="main-wrapper">

        <div class="header">
            <nav class="navbar top-navbar navbar-expand-md navbar-light">
                <div class="navbar-header">
                    <a class="navbar-brand" href="dashboard.php">
                        <span><h1 style="color: #ff5733; font-size: 50px; font-weight: bold;
            text-shadow: 3px 3px 5px rgba(0, 0, 0, 0.3);
            font-family: 'Arial', sans-serif; background: linear-gradient(to right, #ff5733, #ffbd69);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            display: inline-block; line-height: normal; padding-bottom: 5px;">
            Foodiego
</h1></span>
                    </a>
                </div>
            </nav>
        </div>

        <div class="left-sidebar">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="nav-devider"></li>
                        <li class="nav-label">Home</li>
                        <li> <a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
                        <li class="nav-label">Log</li>
                        <li> <a href="all_users.php"><i class="fa fa-user f-s-20"></i><span>Users</span></a></li>
                        <li> <a class="has-arrow" href="#" aria-expanded="false"><i class="fa fa-archive f-s-20 color-warning"></i><span class="hide-menu">Restaurant</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="all_restaurant.php">All Restaurant</a></li>
                                <li><a href="add_category.php">Add Category</a></li>
                                <li><a href="add_restaurant.php">Add Restaurant</a></li>
                            </ul>
                        </li>
                        <li> <a class="has-arrow" href="#" aria-expanded="false"><i class="fa fa-cutlery"></i><span class="hide-menu">Menu</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="all_menu.php">All Menus</a></li>
                                <li><a href="add_menu.php">Add Menu</a></li>
                            </ul>
                        </li>
                        <li> <a href="all_orders.php"><i class="fa fa-shopping-cart"></i><span>Orders</span></a></li>
                        <li> <a href="all_feedback.php"><i class="fa fa-comment"></i><span>Feedback</span></a></li>
                        <li> <a class="has-arrow" href="#" aria-expanded="false"><i class="fa fa-file-text"></i><span class="hide-menu">Reports</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="searchbyname.php">Search Payment Reports</a></li>
                                <li><a href="all_payment.php">All Payment Reports</a></li>
                                <li><a href="daywise_order.php">Daywise Order</a></li>
                                <li><a href="orderby_rest.php">Order by Restaurant</a></li>
                                <li><a href="restaurantwise_menu.php">Restaurant-wise Menu</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <div class="page-wrapper">
            <div class="container-fluid">
                <?php if (!empty($success_message)) : ?>
                    <div class="alert alert-success"> <?php echo $success_message; ?> </div>
                <?php endif; ?>
                <?php if (!empty($error_message)) : ?>
                    <div class="alert alert-danger"> <?php echo $error_message; ?> </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Assign Delivery Personnel to Order</h4>
                            </div>
                            <div class="card-body">
                                <form method="POST" onsubmit="return confirmAssignment();">
                                    <div class="form-group">
                                        <label>Select Order</label>
                                        <select name="order_id" class="form-control" required>
                                            <option value="">-- Select Order --</option>
                                            <?php while ($order = mysqli_fetch_assoc($orders)) {
                                                echo '<option value="' . $order['o_id'] . '">Order #' . $order['o_id'] . ' - ' . $order['f_name'] . ' ' . $order['l_name'] . ' (' . $order['status'] . ')</option>';
                                            } ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Select Delivery Personnel</label>
                                        <select name="delivery_boy_id" class="form-control" required>
                                            <option value="">-- Select Delivery Personnel --</option>
                                            <?php while ($delivery_boy = mysqli_fetch_assoc($delivery_boys)) {
                                                echo '<option value="' . $delivery_boy['id'] . '">' . $delivery_boy['name'] . ' (' . $delivery_boy['phone'] . ')</option>';
                                            } ?>
                                        </select>
                                    </div>

                                    <button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> Assign</button>
                                    <a href="dashboard.php" class="btn btn-inverse">Cancel</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <script>
        function confirmAssignment() {
            return confirm("Are you sure you want to assign this delivery personnel to the selected order?");
        }
    </script>

    <script src="js/lib/bootstrap/js/popper.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/custom.min.js"></script>
</body>
</html>