<?php
include("../connection/connect.php");
error_reporting(0);
session_start();

if (empty($_SESSION["d_id"])) {
    header('location:index.php');
    exit();
}

$id = $_SESSION['d_id'];

// Fetch delivery boy details using session ID
$sql = "SELECT * FROM delivery_boys WHERE id = '$id'";
$result = mysqli_query($db, $sql);

if (!$result) {
    echo "SQL Error (Select): " . mysqli_error($db);
    exit();
}

$deliveryboy = mysqli_fetch_assoc($result);

if (!$deliveryboy) { // Check if delivery boy exists
    echo "Delivery boy not found.";
    exit();
}

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $phone = mysqli_real_escape_string($db, $_POST['phone']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    $update_sql = "UPDATE delivery_boys SET name = '$name', phone = '$phone', email = '$email', password = '$password' WHERE id = '$id'";

    if (mysqli_query($db, $update_sql)) {
        $success = '<div class="alert alert-success alert-dismissible fade show">
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                            Profile Updated Successfully.
                                        </div>';
        $sql = "SELECT * FROM delivery_boys WHERE id = '$id'";
        $result = mysqli_query($db, $sql);
        if (!$result) {
            echo "SQL Error(Refresh): " . mysqli_error($db);
            exit();
        }

        $deliveryboy = mysqli_fetch_assoc($result);

    } else {
        echo "Update Error: " . mysqli_error($db) . "<br>";
        $error = '<div class="alert alert-danger alert-dismissible fade show">
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                            Failed to update profile. Please try again.
                                        </div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Profile</title>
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
                        <li> <a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
                        <li class="nav-label">Log</li>
                        <li> <a href="update_profile.php"> <span><i class="fa fa-user f-s-20 "></i></span><span>Profile</span></a></li>
                        <li> <a href="assign_order.php"><span><i class="fa fa-archive f-s-20 color-warning"></i></span><span class="hide-menu">Assign Orders</span></a></li>
                        <li> <a href="order_status.php"><span><i class="fa fa-archive f-s-20 color-warning"></i></span><span class="hide-menu">Order Status</span></a></li>
                        <li> <a href="complete_order.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i><span>Complete Orders</span></a></li>
                        </ul>
                </nav>
            </div>
        </div>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Update Profile</h4>
                                <?php echo $error; echo $success; ?>
                                <form action="" method="post">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" value="<?php echo $deliveryboy['name']; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" name="phone" class="form-control" value="<?php echo $deliveryboy['phone']; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" value="<?php echo $deliveryboy['email']; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" name="password" class="form-control" value="<?php echo $deliveryboy['password']; ?>">
                                    </div>
                                    <button type="submit" name="submit" class="btn btn-primary">Update</button>
                                </form>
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