<?php
session_start();
include("connection/connect.php"); // Database connection

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    echo "<script>alert('Please log in to submit feedback.'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION["user_id"];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_taste_rating = intval($_POST["food_taste"]);
    $delivery_time_rating = intval($_POST["delivery_time"]);
    $comments = trim($_POST["comments"]);

    if ($food_taste_rating < 1 || $food_taste_rating > 5 || $delivery_time_rating < 1 || $delivery_time_rating > 5) {
        echo "<script>alert('Invalid rating values. Please select ratings between 1 and 5.');</script>";
    } else {
        $stmt = $db->prepare("INSERT INTO feedback (u_id, food_taste_rating, delivery_time_rating, comments) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $user_id, $food_taste_rating, $delivery_time_rating, $comments);

        if ($stmt->execute()) {
            echo "<script>alert('Feedback submitted successfully!'); window.location.href='feedback.php';</script>";
        } else {
            echo "<script>alert('Error submitting feedback. Try again!');</script>";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: url('images/pattern.jpg') repeat;
            font-family: 'Arial', sans-serif;
        }

        .header-scroll {
            background: url('images/menu-bg.jpg') no-repeat center center;
            background-size: cover;
            padding: 15px 0;
        }
        .container {
            max-width: 600px;
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #ff5e62;
        }
        .btn-primary {
            background-color: #ff5e62;
            border: none;
        }
        .btn-primary:hover {
            background-color: #e04b50;
        }
    </style>
</head>
<body>

    <!-- Custom Header -->
    <header id="header" class="header-scroll top-header headrom">
        <nav class="navbar navbar-dark">
            <div class="container">
                <button class="navbar-toggler hidden-lg-up" type="button" data-toggle="collapse" data-target="#mainNavbarCollapse">&#9776;</button>
                <a class="navbar-brand" href="index.php">
                    <img class="img-rounded" src="images/logo.png" alt="Logo" width="18%">
                </a>
                <div class="collapse navbar-toggleable-md float-lg-right" id="mainNavbarCollapse">
                    <ul class="nav navbar-nav">
                        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link active" href="restaurants.php">Restaurants</a></li>
                        <?php
                        if (empty($_SESSION["user_id"])) {
                            echo '<li class="nav-item"><a href="login.php" class="nav-link active">Login</a></li>
                                  <li class="nav-item"><a href="registration.php" class="nav-link active">Register</a></li>';
                        } else {
                            echo '<li class="nav-item"><a href="your_orders.php" class="nav-link active">My Orders</a></li>';
                            echo '<li class="nav-item"><a href="feedback.php" class="nav-link active">Feedback</a></li>';
                            echo '<li class="nav-item"><a href="logout.php" class="nav-link active">Logout</a></li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Feedback Form -->
    <div class="container">
        <h2>Submit Your Feedback</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Food Taste Rating (1-5):</label>
                <select name="food_taste" class="form-control" required>
                    <option value="">Select Rating</option>
                    <option value="1">1 - Poor</option>
                    <option value="2">2 - Fair</option>
                    <option value="3">3 - Good</option>
                    <option value="4">4 - Very Good</option>
                    <option value="5">5 - Excellent</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Delivery Time Rating (1-5):</label>
                <select name="delivery_time" class="form-control" required>
                    <option value="">Select Rating</option>
                    <option value="1">1 - Poor</option>
                    <option value="2">2 - Fair</option>
                    <option value="3">3 - Good</option>
                    <option value="4">4 - Very Good</option>
                    <option value="5">5 - Excellent</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="comments" class="form-label">Additional Comments:</label>
                <textarea name="comments" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Submit Feedback</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
