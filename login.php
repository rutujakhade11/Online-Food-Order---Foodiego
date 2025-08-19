<?php
include("connection/connect.php");
session_start();
error_reporting(0);

$message = ""; // Initialize message variable
$success = ""; // Initialize success variable

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $loginquery = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($db, $loginquery);
        $row = mysqli_fetch_array($result);

        if ($row) {
            if (password_verify($password, $row['password'])) {
                $_SESSION["user_id"] = $row['u_id'];
                header("Location: index.php"); // Redirect to homepage
                exit();
            } else {
                $message = "Invalid Email or Password!";
            }
        } else {
            $message = "Invalid Email or Password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login || Code Camp BD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/animsition.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">

    <style>
        #buttn {
            color: #fff;
            background-color: #5c4ac7;
        }
    </style>
</head>

<body>
    <header id="header" class="header-scroll top-header headrom">
        <nav class="navbar navbar-dark">
            <div class="container">
                <button class="navbar-toggler hidden-lg-up" type="button" data-toggle="collapse" data-target="#mainNavbarCollapse">&#9776;</button>
                <a class="navbar-brand" href="index.php"> 
                    <img class="img-rounded" src="images/logo.png" alt="Logo" width="18%"> 
                </a>
                <div class="collapse navbar-toggleable-md float-lg-right" id="mainNavbarCollapse">
                    <ul class="nav navbar-nav">
                        <li class="nav-item"> <a class="nav-link active" href="index.php">Home</a> </li>
                        <li class="nav-item"> <a class="nav-link active" href="restaurants.php">Restaurants</a> </li>

                        <?php if (empty($_SESSION["user_id"])) { ?>
                            <li class="nav-item"><a href="login.php" class="nav-link active">Login</a></li>
                            <li class="nav-item"><a href="registration.php" class="nav-link active">Register</a></li>
                        <?php } else { ?>
                            <li class="nav-item"><a href="your_orders.php" class="nav-link active">My Orders</a></li>
                            <li class="nav-item"><a href="logout.php" class="nav-link active">Logout</a></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div style="background-image: url('images/img/pimg.jpg'); padding: 50px 0;">
        <div class="container">
            <div class="module form-module">
                <div class="toggle"></div>
                <div class="form">
                    <h2>Login to your account</h2>
                    <span style="color:red;"><?php echo $message; ?></span>
                    <span style="color:green;"><?php echo $success; ?></span>
                    <form action="" method="post">
                        <input type="email" placeholder="Email" name="email" required />
                        <input type="password" placeholder="Password" name="password" required />
                        <input type="submit" id="buttn" name="submit" value="Login" />
                    </form>
                </div>
                <div class="cta">Not registered? <a href="registration.php" style="color:#5c4ac7;">Create an account</a></div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <?php include "include/footer.php"; ?>
</body>

</html>
