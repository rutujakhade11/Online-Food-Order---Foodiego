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
    <title>All Orders</title>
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
                        <span><img src="images/icn.png" alt="homepage" class="dark-logo" /></span>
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
                                    <h4 class="m-b-0 text-white">All Orders</h4>
                                </div>
                                <div class="table-responsive m-t-40">
                                    <table id="myTable" class="table table-bordered table-striped table-hover">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Order ID</th>
                                                <th>User Name</th>
                                                <th>Restaurant</th>
                                                <th>Category</th>
                                                <th>Total Price</th>
                                                <th>Order Status</th>
                                                <th>Order Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql = "SELECT users_orders.*, users.f_name, users.l_name, restaurant.title AS restaurant_name, res_category.c_name AS category_name 
                                                    FROM users_orders 
                                                    INNER JOIN users ON users_orders.u_id = users.u_id
                                                    INNER JOIN restaurant ON users_orders.r_id = restaurant.r_id
                                                    INNER JOIN res_category ON restaurant.c_id = res_category.c_id
                                                    ORDER BY users_orders.o_id DESC";
                                            $query = mysqli_query($db, $sql);
                                            if (!mysqli_num_rows($query) > 0) {
                                                echo '<tr><td colspan="7" class="text-center">No Orders Found</td></tr>';
                                            } else {
                                                while ($rows = mysqli_fetch_array($query)) {
                                                    echo '<tr>
                                                            <td>' . $rows['o_id'] . '</td>
                                                            <td>' . $rows['f_name'] . ' ' . $rows['l_name'] . '</td>
                                                            <td>' . $rows['restaurant_name'] . '</td>
                                                            <td>' . $rows['category_name'] . '</td>
                                                            <td>' . $rows['total_price'] . '</td>
                                                            <td>' . $rows['status'] . '</td>
                                                            <td>' . $rows['date'] . '</td>
                                                          </tr>';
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