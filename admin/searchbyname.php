<!DOCTYPE html>
<html lang="en">
<?php
include("../connection/connect.php");
error_reporting(0);
session_start();
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Payments</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="fix-header fix-sidebar">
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
                                    <h4 class="m-b-0 text-white">Search Payment Details</h4>
                                </div>

                                <div class="card-body">
                                    <form method="POST">
                                        <div class="form-group">
                                            <label>Enter Name:</label>
                                            <input type="text" name="search_name" class="form-control" placeholder="Enter First or Last Name">
                                        </div>
                                        <button type="submit" name="search" class="btn btn-primary">Search</button>
                                    </form>
                                </div>

                                <div class="table-responsive m-t-40">
                                    <table id="myTable" class="table table-bordered table-striped table-hover">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Payment ID</th>
                                                <th>User Name</th>
                                                <th>Amount</th>
                                                <th>Payment Method</th>
                                                <th>Payment Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (isset($_POST['search'])) {
                                                $search = mysqli_real_escape_string($db, $_POST['search_name']);

                                                $sql = "SELECT payment.*, users.f_name, users.l_name 
                                                        FROM payment 
                                                        INNER JOIN users ON payment.user_id = users.u_id 
                                                        WHERE CONCAT(users.f_name, ' ', users.l_name) LIKE '%$search%' 
                                                        ORDER BY payment.id DESC";

                                                $query = mysqli_query($db, $sql);

                                                if (mysqli_num_rows($query) > 0) {
                                                    while ($row = mysqli_fetch_array($query)) {
                                                        echo "<tr>
                                                                <td>{$row['id']}</td>
                                                                <td>{$row['f_name']} {$row['l_name']}</td>
                                                                <td>{$row['amount']}</td>
                                                                <td>{$row['payment_method']}</td>
                                                                <td>{$row['payment_date']}</td>
                                                                <td>
                                                                    <a href='delete_payment.php?payment_del={$row['id']}' class='btn btn-danger btn-flat btn-xs m-b-10'>
                                                                        <i class='fa fa-trash-o' style='font-size:16px'></i>
                                                                    </a>
                                                                </td>
                                                              </tr>";
                                                    }
                                                } else {
                                                    echo '<tr><td colspan="6" class="text-center">No Payments Found</td></tr>';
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

    <?php include "include/footer.php" ?>

    <script src="js/lib/jquery/jquery.min.js"></script>
    <script src="js/lib/bootstrap/js/popper.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/sidebarmenu.js"></script>
    <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="js/custom.min.js"></script>
</body>
</html>
