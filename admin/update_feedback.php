<?php
include("../connection/connect.php");
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "SELECT * FROM feedback WHERE id = '$id'";
    $result = mysqli_query($db, $sql);
    $feedback = mysqli_fetch_assoc($result);
    
    if (!$feedback) {
        echo "<script>alert('Feedback not found!'); window.location.href='all_feedback.php';</script>";
        exit();
    }
}

if (isset($_POST['update'])) {
    $food_taste_rating = $_POST['food_taste_rating'];
    $delivery_time_rating = $_POST['delivery_time_rating'];
    $comments = $_POST['comments'];
    
    $updateQuery = "UPDATE feedback SET 
                    food_taste_rating='$food_taste_rating', 
                    delivery_time_rating='$delivery_time_rating', 
                    comments='$comments' 
                    WHERE id='$id'";

    if (mysqli_query($db, $updateQuery)) {
        echo "<script>alert('Feedback updated successfully!'); window.location.href='all_feedback.php';</script>";
    } else {
        echo "<script>alert('Error updating feedback!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Update Feedback</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .feedback-container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .rating input {
            display: none;
        }
        .rating label {
            font-size: 30px;
            color: #ddd;
            cursor: pointer;
        }
        .rating input:checked ~ label {
            color: #ffcc00;
        }
        .btn-custom {
            width: 100%;
            font-size: 18px;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="feedback-container">
        <h2 class="text-center mb-4">Update Feedback</h2>
        <form method="POST">
            <!-- Food Taste Rating -->
            <div class="mb-3">
                <label class="form-label">Food Taste Rating</label>
                <div class="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="food_taste_rating" id="food_taste_<?php echo $i; ?>" value="<?php echo $i; ?>" <?php if ($feedback['food_taste_rating'] == $i) echo 'checked'; ?>>
                        <label for="food_taste_<?php echo $i; ?>">★</label>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Delivery Time Rating -->
            <div class="mb-3">
                <label class="form-label">Delivery Time Rating</label>
                <div class="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="delivery_time_rating" id="delivery_time_<?php echo $i; ?>" value="<?php echo $i; ?>" <?php if ($feedback['delivery_time_rating'] == $i) echo 'checked'; ?>>
                        <label for="delivery_time_<?php echo $i; ?>">★</label>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Comments -->
            <div class="mb-3">
                <label class="form-label">Comments</label>
                <textarea class="form-control" name="comments" rows="4" required><?php echo $feedback['comments']; ?></textarea>
            </div>

            <!-- Buttons -->
            <button type="submit" name="update" class="btn btn-success btn-custom">Update Feedback</button>
            <a href="all_feedback.php" class="btn btn-danger btn-custom">Cancel</a>
        </form>
    </div>
</body>
</html>
