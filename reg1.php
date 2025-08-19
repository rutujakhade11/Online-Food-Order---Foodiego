<?php
include("connection/connect.php"); 
error_reporting(0); 
session_start(); 

if(isset($_POST['submit']))  
{
    $username = mysqli_real_escape_string($db, $_POST['username']);  
    $password = $_POST['password'];

    if(!empty($username) && !empty($password))   
    {
        $loginquery = "SELECT * FROM users WHERE username='$username'";
        $result = mysqli_query($db, $loginquery);
        $row = mysqli_fetch_array($result);
        
        if ($row) 
        {
            // Use password_verify to check hashed password
            if (password_verify($password, $row['password'])) 
            {
                $_SESSION["user_id"] = $row['u_id']; 
                header("Location: index.php"); // Redirect to homepage
                exit();
            } 
            else 
            {
                $message = "Invalid Username or Password!"; 
            }
        } 
        else 
        {
            $message = "Invalid Username or Password!"; 
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login || Code Camp BD</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="col-md-6 offset-md-3">
            <h2 class="text-center">Login to Your Account</h2>
            <span style="color:red;"><?php echo isset($message) ? $message : ''; ?></span>
            <form action="" method="post">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" name="username" required />
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" required />
                </div>
                <input type="submit" class="btn btn-primary btn-block" name="submit" value="Login" />
            </form>
            <p class="text-center mt-3">Not registered? <a href="registration.php">Create an account</a></p>
        </div>
    </div>
</body>
</html>
