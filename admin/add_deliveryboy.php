<!DOCTYPE html>
<html lang="en">
<?php
include("../connection/connect.php");
session_start();
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Delivery Boy</title>
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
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
        <!-- Header -->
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
                <div class="navbar-collapse">
                    <ul class="navbar-nav my-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="images/admin.jpg" alt="user" class="profile-pic" />
                            </a>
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

        <!-- Sidebar -->
        <div class="left-sidebar">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="nav-devider"></li>
                        <li class="nav-label">Home</li>
                        <li><a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
                        <li class="nav-label">Delivery</li>
                        <li><a href="all_delivery_boys.php"><i class="fa fa-motorcycle"></i><span>All Delivery Boys</span></a></li>
                        <li><a href="add_delivery_boy.php"><i class="fa fa-plus"></i><span>Add Delivery Boy</span></a></li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Page Content -->
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-primary">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white">Add Delivery Boy</h4>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="" onsubmit="return validateForm();">
                                    <div class="form-body">
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Name</label>
                                                    <input type="text" id="name" name="name" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Phone</label>
                                                    <input type="text" id="phone" name="phone" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Email</label>
                                                    <input type="email" id="email" name="email" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">Password</label>
                                                    <input type="password" id="password" name="password" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" name="submit" class="btn btn-success"> <i class="fa fa-check"></i> Add</button>
                                        <a href="all_delivery_boys.php" class="btn btn-danger">Cancel</a>
                                    </div>
                                </form>

                                <?php
                                if (isset($_POST['submit'])) {
                                    $name = mysqli_real_escape_string($db, $_POST['name']);
                                    $phone = mysqli_real_escape_string($db, $_POST['phone']);
                                    $email = mysqli_real_escape_string($db, $_POST['email']);
                                    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

                                    $query = "INSERT INTO delivery_boys (name, phone, email, password) 
                                              VALUES ('$name', '$phone', '$email', '$password')";

                                    if (mysqli_query($db, $query)) {
                                        echo "<script>alert('Delivery Boy Added Successfully'); window.location.href='dashboard.php';</script>";
                                    } else {
                                        echo "<script>alert('Error while adding: " . mysqli_error($db) . "');</script>";
                                    }
                                }
                                ?>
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
    <script src="js/jquery.slimscroll.js"></script>
    <script src="js/sidebarmenu.js"></script>
    <script src="js/lib/sticky-kit-master/dist/sticky-kit.min.js"></script>
    <script src="js/custom.min.js"></script>

    <script>
        function validateForm() {
            var name = document.getElementById("name").value.trim();
            var phone = document.getElementById("phone").value.trim();
            var email = document.getElementById("email").value.trim();
            var password = document.getElementById("password").value.trim();

            if (name === "" || phone === "" || email === "" || password === "") {
                alert("All fields are required!");
                return false;
            }

            return true;
        }
    </script>

</body>
</html>
