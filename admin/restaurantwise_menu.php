<!DOCTYPE html>
<html lang="en">
<?php
include("../connection/connect.php");
session_start();

// CSRF Token Generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restaurant & Dishes</title>
    <link href="css/lib/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="css/helper.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                        <span><img src="images/icn.png" alt="homepage" class="dark-logo" /></span>
                    </a>
                </div>
                <div class="navbar-collapse">
                    <ul class="navbar-nav mr-auto mt-md-0"></ul>
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted" href="#" data-toggle="dropdown">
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

        <div class="left-sidebar">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="nav-devider"></li>
                        <li class="nav-label">Home</li>
                        <li> <a href="dashboard.php"><i class="fa fa-tachometer"></i><span>Dashboard</span></a></li>
                        <li class="nav-label">Log</li>
                        <li> <a href="all_users.php"><i class="fa fa-user f-s-20"></i><span>Users</span></a></li>
                        <li> <a class="has-arrow" href="#"><i class="fa fa-archive f-s-20 color-warning"></i>
                                <span class="hide-menu">Restaurant</span></a>
                            <ul class="collapse">
                                <li><a href="all_restaurant.php">All Restaurant</a></li>
                                <li><a href="add_category.php">Add Category</a></li>
                                <li><a href="add_restaurant.php">Add Restaurant</a></li>
                            </ul>
                        </li>
                        <li> <a class="has-arrow" href="#"><i class="fa fa-cutlery"></i>
                                <span class="hide-menu">Menu</span></a>
                            <ul class="collapse">
                                <li><a href="all_menu.php">All Menus</a></li>
                                <li><a href="add_menu.php">Add Menu</a></li>
                            </ul>
                        </li>
                        <li> <a href="all_orders.php"><i class="fa fa-shopping-cart"></i><span>Orders</span></a></li>
                        <li> <a href="all_feedback.php"><i class="fa fa-comment"></i><span>Feedback</span></a></li>
                        <li> <a class="has-arrow" href="#"><i class="fa fa-file-text"></i><span class="hide-menu">Reports</span></a>
                            <ul class="collapse">
                                <li><a href="searchbyname.php">Search Payment Reports</a></li>
                                <li><a href="all_payment.php">All Payment Reports</a></li>
                                <li><a href="daywise_order.php">Daywise Order</a></li>
                                <li><a href="orderby_rest.php">Order by Restaurant</a></li>
                                <li><a href="restaurantwise_menu.php">Restaurant wise Menu</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <div class="container-fluid">
            <div class="col-lg-12">
                <div class="card card-outline-primary">
                    <div class="card-header">
                        <h4 class="m-b-0 text-white">Admin Dashboard</h4>
                    </div>

                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="form-group">
                                <label>Select Restaurant:</label>
                                <select name="restaurant" class="form-control" onchange="this.form.submit()">
                                    <option value="">-- Select --</option>
                                    <?php
                                    $query = "SELECT rs_id, title FROM restaurant";
                                    $result = mysqli_query($db, $query);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $selected = (isset($_POST['restaurant']) && $_POST['restaurant'] == $row['rs_id']) ? "selected" : "";
                                        echo "<option value='" . htmlspecialchars($row['rs_id']) . "' $selected>" . htmlspecialchars($row['title']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4 class="m-b-0 text-black">Dishes</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php
                            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['restaurant']) && !empty($_POST['restaurant'])) {
                                if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                                    die("Invalid CSRF Token.");
                                }

                                $rs_id = mysqli_real_escape_string($db, $_POST['restaurant']);
                                $query = "SELECT * FROM dishes WHERE rs_id = '$rs_id'";
                                $result = mysqli_query($db, $query);

                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<div class="col-lg-4 col-md-6">
                                                <div class="card">
                                                    <img class="card-img-top" src="images/' . htmlspecialchars($row['img']) . '" alt="Dish Image" style="height:200px; object-fit:cover;">
                                                    <div class="card-body">
                                                        <h5 class="card-title">' . htmlspecialchars($row['title']) . '</h5>
                                                        <p class="card-text">Price: ₹' . htmlspecialchars($row['price']) . '</p>
                                                    </div>
                                                </div>
                                              </div>';
                                    }
                                } else {
                                    echo '<div class="col-12"><p class="text-center">No Dishes Found.</p></div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/lib/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
