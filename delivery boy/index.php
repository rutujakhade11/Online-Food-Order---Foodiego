<?php
session_start();
include("../connection/connect.php");

$error = ""; // Error message holder

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM delivery_boys WHERE email='$email'";
    $result = mysqli_query($db, $query);
    $row = mysqli_fetch_array($result);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['d_id'] = $row['id']; // make sure 'id' is correct
        $_SESSION['delivery_name'] = $row['name'];

        echo "<script>
            if (confirm('Login Successful. Click OK to continue.')) {
                window.location.href = 'dashboard.php';
            }
        </script>";
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delivery Boy Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.9); /* Semi-transparent white */
            border-radius: 16px;
            padding: 40px 30px;
            width: 360px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .login-container img {
            width: 80px;
            margin-bottom: 20px;
        }

        .login-container h2 {
            margin-bottom: 20px;
            font-weight: 600;
            color: #333;
        }

        .login-container input[type="email"],
        .login-container input[type="password"] {
            width: calc(100% - 24px); /* Adjust width for padding */
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: #fafafa;
            color: #333;
            box-sizing: border-box; /* Include padding and border in element's total width and height */
        }

        .login-container input::placeholder {
            color: #999;
        }

        .login-container input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 8px;
            background-color: #d4af37;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .login-container input[type="submit"]:hover {
            background-color: #b9962f;
        }

        .info-text {
            font-size: 15px;
            color: #666;
            margin-bottom: 15px;
        }

        .error-message {
            color: red;
            font-size: 14px;
            margin-bottom: 10px;
        }

        @media(max-width: 400px) {
            .login-container {
                width: 90%;
            }
        }
    </style>
</head>

<body>
    <form class="login-container" method="post" action="">
        <img src="images/dboy.jpeg" alt="Delivery Icon">
        <h2>Delivery Boy Login</h2>
        <?php if (!empty($error)) { echo "<div class='error-message'>$error</div>"; } ?>
        <input type="email" name="email" placeholder="Email" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="submit" name="submit" value="Login" />
    </form>
</body>
</html>