<!DOCTYPE html>
<html lang="en">
<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

if (empty($_SESSION["d_id"])) {
    header('location:index.php');
    exit();
}

$deliveryboy_id = $_SESSION['d_id'];
$delivery_name = $_SESSION['delivery_name']; // Get delivery boy name
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <title>Pending Orders</title>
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
</h1>
</span>
     
                    </a>
                </div>
                <div class="navbar-collapse">
                    <ul class="navbar-nav mr-auto mt-md-0"></ul>
                    <ul class="navbar-nav my-lg-0">
                        <li class="nav-item dropdown">
                            <div class="dropdown-menu dropdown-menu-right mailbox animated zoomIn">
                                <ul>
                                    <li>
                                        <div class="drop-title">Notifications</div>
                                    </li>
                                    <li>
                                        <a class="nav-link text-center" href="javascript:void(0);"> <strong>Check all notifications</strong> <i class="fa fa-angle-right"></i> </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="images/admin.jpg" alt="user" class="profile-pic" /></a>
                            <div class="dropdown-menu dropdown-menu-right animated zoomIn">
                                <ul class="dropdown-user">
                                    <li><a href="logout.php"><i class="fa fa-power-off"></i> Logout</a></li>
                                </ul>
                            </div>
                        </li>
                    </ul>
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
 <li> <a href="update_profile.php"> <span><i class="fa fa-user f-s-20 "></i></span><span>Profile</span></a></li>
                     
                                

                            

                        <li> <a href="assign_order.php"><span><i class="fa fa-archive f-s-20 color-warning"></i></span><span class="hide-menu">Assign Orders</span></a>
                            
                        </li>

                         <li> <a href="order_status.php"><span><i class="fa fa-archive f-s-20 color-warning"></i></span><span class="hide-menu">Order Status</span></a>
                            
                        </li>

                              
                                                         
                        <li> <a href="complete_order.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i><span>Delivered Orders</span></a></li>
                   
        <li> <a href="pending_order.php"><i class="fa fa-comment" aria-hidden="true"></i><span>Pending Orders</span></a></li>


                      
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
                                    <h4 class="m-b-0 text-white">Pending Orders</h4>
                                </div>
                                <div class="table-responsive m-t-40">
                                    <table id="myTable" class="table table-bordered table-striped">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>User</th>
                                                <th>Title</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                                <th>Address</th>
                                                <th>Reg-Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sql = "SELECT users.*, users_orders.* FROM users INNER JOIN users_orders ON users.u_id=users_orders.u_id WHERE users_orders.delivery_boy_id = '$deliveryboy_id' AND (LOWER(users_orders.status) = 'in process' OR users_orders.status IS NULL OR users_orders.status = '')";
                                            $query = mysqli_query($db, $sql);
                                            $count = mysqli_num_rows($query);

                                            if ($count > 0) {
                                                while ($rows = mysqli_fetch_array($query)) {
                                                    echo ' <tr>
                                                                <td>' . $rows['username'] . '</td>
                                                                <td>' . $rows['title'] . '</td>
                                                                <td>' . $rows['quantity'] . '</td>
                                                                <td>Rs ' . $rows['price'] . '</td>
                                                                <td>' . $rows['address'] . '</td>
                                                                <td>' . $rows['date'] . '</td>
                                                            </tr>';
                                                }
                                            } else {
                                                echo '<td colspan="6"><center>No Pending Orders</center></td>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <p>Total Pending Orders: <?php echo $count; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include "include/footer.php" ?>
        </div>
    </div>
    <script src="js/lib/jquery/jquery.min.js"></script>
    <script src="js/lib/bootstrap/js/popper.min.js"></script>
    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/sidebarmenu.js"></script>
    <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="js/custom.min.js"></script>
    <script src="js/lib/datatables/datatables.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
    <script src="js/lib/datatables/cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
    <script src="js/lib/datatables/cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
    <script src="js/lib/datatables/cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
</body>
</html>