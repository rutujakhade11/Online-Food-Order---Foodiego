<?php
include("../connection/connect.php");
error_reporting(0);

session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>All Delivery Orders</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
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
                        <li> <a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a>
                        </li>
                        <li class="nav-label">Log</li>
                        <li> <a href="all_users.php"> <span><i class="fa fa-user f-s-20 "></i></span><span>Users</span></a></li>
                        <li> <a class="has-arrow  " href="#" aria-expanded="false"><i class="fa fa-archive f-s-20 color-warning"></i><span class="hide-menu">Restaurant</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="all_restaurant.php">All Restaurant</a></li>
                                <li><a href="add_category.php">Add Category</a></li>
                                <li><a href="add_restaurant.php">Add Restaurant</a></li>

                            </ul>
                        </li>
                        <li> <a class="has-arrow  " href="#" aria-expanded="false"><i class="fa fa-cutlery" aria-hidden="true"></i><span class="hide-menu">Menu</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="all_menu.php">All Menues</a></li>
                                <li><a href="add_menu.php">Add Menu</a></li>

                              
                            </ul>
                                  </li>
                        <li> <a href="all_orders.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i><span>Orders</span></a></li>
                   
        <li> <a href="all_feedback.php"><i class="fa fa-comment" aria-hidden="true"></i><span>Feedback</span></a></li>


                        <li> <a class="has-arrow  " href="#" aria-expanded="false"><i class="fa fa-file-text" aria-hidden="true"></i>
<span class="hide-menu">Reports</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="searchbyname.php">Search Payment Reports</a></li>
                                <li><a href="all_payment.php">All Payment Reports</a></li>
                                <li><a href="daywise_order.php">Daywise Order</a></li>
                                <li><a href="orderby_rest.php">Orderby Restaurant</a></li>
                                 <li><a href="restaurantwise_menu.php">Restaurantwise Menu</a></li>

                            </ul>
                        </li>

                    </ul>

                </nav>

            </div>

        </div>



        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="col-lg-12">
                            <div class="card card-outline-primary">
                                <div class="card-header">
                                    <h4 class="m-b-0 text-white">All Delivery Orders</h4>
                                </div>

                                <div class="table-responsive m-t-40">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Order ID</th>
                                                <th>Restaurant</th>
                                                <th>Customer</th>
                                                <th>Delivery Boy</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            // Fetch orders along with restaurant, customer, and delivery boy info
                                            $sql = "SELECT o.o_id AS order_id, 
                                                           r.title AS restaurant, 
                                                           u.f_name, u.l_name, 
                                                           COALESCE(d.name, 'Not Assigned') AS delivery_boy
                                                    FROM users_orders o
                                                    JOIN users u ON o.u_id = u.u_id
                                                    JOIN restaurant r ON o.rs_id = r.rs_id
                                                    LEFT JOIN delivery_boys d ON o.delivery_boy_id = d.id
                                                    ORDER BY o.o_id DESC";

                                            $query = mysqli_query($db, $sql);

                                            if (!$query) {
                                                die("Query failed: " . mysqli_error($db));
                                            }

                                            if (mysqli_num_rows($query) == 0) {
                                                echo "<tr><td colspan='5' class='text-center'>No orders found</td></tr>";
                                            } else {
                                                while ($row = mysqli_fetch_assoc($query)) {
                                                    echo "<tr>
                                                            <td>{$row['order_id']}</td>
                                                            <td>{$row['restaurant']}</td>
                                                            <td>{$row['f_name']} {$row['l_name']}</td>
                                                            <td>{$row['delivery_boy']}</td>
                                                            <td>
                                                                <a href='delete_order.php?id={$row['order_id']}' class='btn btn-danger btn-sm' 
                                                                   onclick=\"return confirm('Are you sure you want to delete this order?')\">
                                                                   Delete
                                                                </a>
                                                            </td>
                                                          </tr>";
                                                }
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
        </div>

        <?php include "include/footer.php"; ?>
    </div>

    <script src="js/lib/jquery/jquery.min.js"></script>
    <script src="js/lib/bootstrap/js/popper.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
