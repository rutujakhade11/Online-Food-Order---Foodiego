<?php
// connection/connect.php should establish $db connection
include("connection/connect.php");

// Start session only once at the beginning
session_start();

// Uncomment the following for debugging (temporarily)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if (isset($_POST['submit'])) {
    // Sanitize user input
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    // Check if fields are not empty
    if (!empty($username) && !empty($password)) {
        $hashed_password = md5($password); // Ensure DB stores MD5-hashed passwords

        // Build and run query
        $loginquery = "SELECT * FROM users WHERE username='$username' AND password='$hashed_password'";
        $result = mysqli_query($db, $loginquery);

        if (!$result) {
            // Debug query errors (remove in production)
            $message = "Database query error: " . mysqli_error($db);
        } elseif (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_array($result);
            $_SESSION["user_id"] = $row['u_id'];
            header("refresh:1;url=index.php");
            exit();
        } else {
            $message = "Invalid Username or Password!";
        }
    } else {
        $message = "Please fill in both Username and Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login || Code Camp BD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">
    <link rel='stylesheet prefetch' href='https://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900|RobotoDraft:400,100,300,500,700,900'>
    <link rel='stylesheet prefetch' href='https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css'>
    <link rel="stylesheet" href="css/login.css">
    <style type="text/css">
        #buttn { color: #fff; background-color: #5c4ac7; }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/animsition.min.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <header id="header" class="header-scroll top-header headrom">
        <nav class="navbar navbar-dark">
            <div class="container">
                <button class="navbar-toggler hidden-lg-up" type="button" data-toggle="collapse" data-target="#mainNavbarCollapse">&#9776;</button>
                <a class="navbar-brand" href="index.php">
                    <img class="img-rounded" src="images/logo.png" alt="" width="18%">
                </a>
                <div class="collapse navbar-toggleable-md float-lg-right" id="mainNavbarCollapse">
                    <ul class="nav navbar-nav">
                        <li class="nav-item"><a class="nav-link active" href="index.php">Home <span class="sr-only">(current)</span></a></li>
                        <li class="nav-item"><a class="nav-link active" href="restaurants.php">Restaurants</a></li>
                        <?php
                        if (empty($_SESSION["user_id"])) {
                            echo '<li class="nav-item"><a href="login.php" class="nav-link active">Login</a></li>
                                  <li class="nav-item"><a href="registration.php" class="nav-link active">Register</a></li>';
                        } else {
                            echo '<li class="nav-item"><a href="your_orders.php" class="nav-link active">My Orders</a></li>';
                            echo '<li class="nav-item"><a href="logout.php" class="nav-link active">Logout</a></li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <div style="background-image: url('images/img/pimg.jpg');">
        <div class="pen-title">
            <!-- Title or extra content can be placed here -->
        </div>
        <div class="module form-module">
            <div class="toggle">
                <!-- Optional toggle content -->
            </div>
            <div class="form">
                <h2>Login to your account</h2>
                <?php if (isset($message)) { echo "<span style='color:red;'>$message</span>"; } ?>
                <form action="" method="post">
                    <input type="text" placeholder="Username" name="username" required />
                    <input type="password" placeholder="Password" name="password" required />
                    <input type="submit" id="buttn" name="submit" value="Login" />
                </form>
            </div>
            <div class="cta">
                Not registered? <a href="registration.php" style="color:#5c4ac7;">Create an account</a>
            </div>
        </div>
    </div>
    <script src="http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <div class="container-fluid pt-3">
        <p></p>
    </div>
    <?php include "include/footer.php"; ?>
</body>
</html>
