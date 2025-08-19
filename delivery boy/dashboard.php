<!DOCTYPE html>
<html lang="en">
<?php
include("../connection/connect.php");
error_reporting(0);
session_start();
if(empty($_SESSION["d_id"]))
{
	header('location:index.php');


}
else
{
$delivery_name = $_SESSION['delivery_name'];


?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Deliverboy Panel</title>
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
                    <ul class="navbar-nav mr-auto mt-md-0">
                    </ul>

                    

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-muted  " href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="images/admin.jpg" alt="user" class="profile-pic" /></a>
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
                     
                                

                            

                        <li> <a href="assign_order.php"><span><i class="fa fa-archive f-s-20 color-warning"></i></span><span class="hide-menu">My Assign Orders</span></a>
                            
                        </li>

                         <li> <a href="order_status.php"><span><i class="fa fa-archive f-s-20 color-warning"></i></span><span class="hide-menu">Order Status</span></a>
                            
                        </li>

                              
                                                         
                        <li> <a href="complete_order.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i><span>Delivered Orders</span></a></li>
                   
      

                      
                </nav>

            </div>

        </div>

        <div class="page-wrapper">


            <div class="container-fluid">
                <div class="col-lg-12">
                    <div class="card card-outline-primary">
                        <div class="card-header">
                            <h4 class="m-b-0 text-white">Deliveryboy Dashboard</h4>
                        </div>
                        <div class="row justify-content-center align-items-center" style="height: 300px;">
    <div class="col-md-6 text-center">
        <h2 style="font-size: 32px; color: #333;">Welcome, <?php echo htmlspecialchars($delivery_name); ?>!</h2>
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
<?php
}
?>