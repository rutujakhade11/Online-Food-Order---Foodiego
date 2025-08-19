<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container">
        <h2 class="text-center mt-4">Register</h2>
        <form action="" method="post">
            <div class="row">
                <div class="form-group col-sm-6">
                    <label>Username</label>
                    <input class="form-control" type="text" name="username" required>
                </div>
                <div class="form-group col-sm-6">
                    <label>First Name</label>
                    <input class="form-control" type="text" name="firstname" required>
                </div>
                <div class="form-group col-sm-6">
                    <label>Last Name</label>
                    <input class="form-control" type="text" name="lastname" required>
                </div>
                <div class="form-group col-sm-6">
                    <label>Email Address</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="form-group col-sm-6">
                    <label>Phone Number</label>
                    <input class="form-control" type="text" name="phone" required>
                </div>
                <div class="form-group col-sm-6">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="form-group col-sm-6">
                    <label>Confirm Password</label>
                    <input type="password" class="form-control" name="cpassword" required>
                </div>
                <div class="form-group col-sm-12">
                    <label>Delivery Address</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                    <button type="button" class="btn btn-primary mt-2" onclick="setIMSCollegeLocation()">📍 My Current Location</button>
                </div>
            </div>
            <button type="submit" name="submit" class="btn btn-success">Register</button>
        </form>
    </div>

    <script>
        function setIMSCollegeLocation() {
            // IMS College Address
            const imsAddress = "IMS Campus, Station Road, Ahmednagar, Maharashtra 414001";
            const imsLatitude = 19.095208; // Latitude of IMS College
            const imsLongitude = 74.749592; // Longitude of IMS College

            // Set the address field to IMS College address
            document.getElementById('address').value = imsAddress;

            // Optionally, you can display the location on a map or perform other actions using the coordinates
            console.log(`Latitude: ${imsLatitude}, Longitude: ${imsLongitude}`);
        }
    </script>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>
