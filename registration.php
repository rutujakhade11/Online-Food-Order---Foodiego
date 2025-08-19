<?php
// Enable error reporting for development (disable on production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include("connection/connect.php"); // Ensure this file defines $db

if (isset($_POST['submit'])) {
    // Sanitize inputs
    $username  = mysqli_real_escape_string($db, $_POST['username']);
    $email     = mysqli_real_escape_string($db, $_POST['email']);
    $f_name    = mysqli_real_escape_string($db, $_POST['f_name']);
    $l_name    = mysqli_real_escape_string($db, $_POST['l_name']);
    $phone     = mysqli_real_escape_string($db, $_POST['phone']);
    $password  = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $address   = mysqli_real_escape_string($db, $_POST['address']);
    $lat       = $_POST['lat'];
    $lng       = $_POST['lng'];
    
    // Check if passwords match
    if ($password !== $cpassword) {
        echo "<script>alert('Passwords do not match.');</script>";
        exit;
    }
    
    // Validate phone: accept only exactly 10 digits
    if (!preg_match('/^\\d{10}$/', $phone)) {
        echo "<script>alert('Invalid phone number. Please enter exactly 10 digits.');</script>";
        exit;
    }
    
    // Hash the password securely
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    // Prepare the INSERT query (adjust table/column names as needed)
    $query = "INSERT INTO users (username, email, f_name, l_name, phone, password, address, lat, lng)
              VALUES ('$username', '$email', '$f_name', '$l_name', '$phone', '$passwordHash', '$address', '$lat', '$lng')";
              
    if (mysqli_query($db, $query)) {
        echo "<script>alert('Registration Successful!'); window.location.href='index.php';</script>";
        exit;
    } else {
        $error = mysqli_error($db);
        echo "<script>alert('Error: $error');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <!-- Bootstrap, Font Awesome, and Custom CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/font-awesome.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <!-- Optional: Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700&display=swap" rel="stylesheet">
  <!-- Leaflet CSS & JS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
  <style>
    /* General Styles */
    body {
      font-family: 'Roboto', sans-serif;
      background: url('images/img/pimg.jpg') no-repeat center center fixed;
      background-size: cover;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    /* Header Styles - Minimized Height */
    header {
      position: fixed;
      top: 0;
      width: 100%;
      background: rgba(0, 0, 0, 0.6);
      padding: 5px 0;
      z-index: 1000;
    }
    .header-container {
      max-width: 960px;
      width: 100%;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: nowrap;
    }
    header .navbar-toggler {
      margin-right: 10px;
      font-size: 20px;
      color: #fff;
      border: none;
      background: transparent;
    }
    header .navbar-brand,
    header .navbar-nav li a {
      white-space: nowrap;
    }
    header .navbar-brand img {
      max-height: 40px;
    }
    header .navbar-nav {
      display: flex;
      align-items: center;
      list-style: none;
      margin: 0;
      padding: 0;
    }
    header .navbar-nav li {
      margin-left: 20px;
    }
    header .navbar-nav li a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      font-size: 14px;
    }
    /* Responsive Header Adjustments */
    @media (max-width: 768px) {
      .header-container {
        flex-wrap: wrap;
        justify-content: center;
      }
      header .navbar-nav {
        width: 100%;
        justify-content: center;
        margin-top: 5px;
      }
      header .navbar-nav li {
        margin: 0 10px;
      }
    }
    /* Form Wrapper */
    .form-wrapper {
      margin-top: 100px;
      width: 100%;
      display: flex;
      justify-content: center;
      padding: 0 15px;
    }
    /* Registration Form Container */
    .container.form-container {
      background: rgba(255, 255, 255, 0.98);
      padding: 25px 30px;
      border-radius: 8px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      width: 500px;
      max-width: 100%;
      transition: transform 0.3s ease;
    }
    .container.form-container:hover {
      transform: translateY(-5px);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 24px;
      color: #333;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-control {
      height: 42px;
      border-radius: 4px;
      border: 1px solid #ccc;
      padding: 6px 12px;
      font-size: 14px;
    }
    textarea.form-control {
      height: auto;
      padding: 8px 12px;
      resize: none;
    }
    /* Map Styling */
    #map {
      height: 200px;
      width: 100%;
      margin: 15px 0;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    /* Button Styles */
    .btn {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      border-radius: 4px;
      transition: background 0.3s ease;
    }
    .btn-primary {
      background-color: #337ab7;
      border: none;
    }
    .btn-primary:hover {
      background-color: #286090;
    }
    .btn-success {
      background-color: #5cb85c;
      border: none;
    }
    .btn-success:hover {
      background-color: #4cae4c;
    }
    /* Responsive Form Adjustments */
    @media (max-width: 480px) {
      .container.form-container {
        width: 100%;
        padding: 20px;
      }
      h2 {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>
  <!-- Header / Navbar -->
  <header id="header">
    <nav class="navbar navbar-dark">
      <div class="header-container">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbarCollapse">
          &#9776;
        </button>
        <a class="navbar-brand" href="index.php">
          <img src="images/logo.png" alt="Logo">
        </a>
        <div class="collapse navbar-toggleable-md" id="mainNavbarCollapse">
          <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="restaurants.php">Restaurants</a></li>
            <!-- Additional navigation items -->
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <!-- Form Container Wrapper -->
  <div class="form-wrapper">
    <div class="container form-container">
      <h2>Register</h2>
      <form action="" method="post" onsubmit="return validateForm()">
        <div class="form-group">
          <label>Username</label>
          <input class="form-control" type="text" name="username" placeholder="Enter username" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input class="form-control" type="email" name="email" placeholder="Enter email" required>
        </div>
        <!-- New row for first name, last name, and phone -->
        <div class="row">
          <div class="form-group col-md-4">
            <label>First Name</label>
            <input class="form-control" type="text" name="f_name" placeholder="First Name" required>
          </div>
          <div class="form-group col-md-4">
            <label>Last Name</label>
            <input class="form-control" type="text" name="l_name" placeholder="Last Name" required>
          </div>
          <div class="form-group col-md-4">
            <label>Phone</label>
            <input class="form-control" type="text" name="phone" placeholder="Phone" required>
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input id="password" class="form-control" type="password" name="password" placeholder="Enter password" required>
        </div>
        <div class="form-group">
          <label>Confirm Password</label>
          <input id="cpassword" class="form-control" type="password" name="cpassword" placeholder="Confirm password" required>
        </div>
        <div class="form-group">
          <label>Delivery Address</label>
          <!-- Initially blank delivery address -->
          <textarea class="form-control" id="delivery_address" name="address" rows="2" placeholder="Your address" required></textarea>
        </div>
        <!-- Hidden inputs for lat and lng -->
        <input type="hidden" id="lat" name="lat" value="19.1044">
        <input type="hidden" id="lng" name="lng" value="74.7308">
        <!-- Use My Location button -->
        <button type="button" onclick="useMyLocation()" class="btn btn-primary">Use My Location</button>
        <div id="map"></div>
        <button type="submit" name="submit" class="btn btn-success">Register</button>
      </form>
    </div>
  </div>

  <!-- Map & Geolocation JavaScript -->
  <script>
        function validateForm() {
            let password = document.getElementById("password").value;
            let cpassword = document.getElementById("cpassword").value;
            if (password !== cpassword) {
                alert("Passwords do not match.");
                return false;
            }
            return true;
        }

        // Default location for IMS College, Ahmednagar
        var defaultLocation = [19.1044, 74.7308];
        var map = L.map('map').setView(defaultLocation, 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Draggable marker on default location
        var marker = L.marker(defaultLocation, { draggable: true }).addTo(map);

        // When marker is dragged, update hidden coordinates and delivery address field
        marker.on('dragend', function (e) {
            var newLatLng = marker.getLatLng();
            document.getElementById("lat").value = newLatLng.lat;
            document.getElementById("lng").value = newLatLng.lng;

            // Reverse Geocoding to get new address
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${newLatLng.lat}&lon=${newLatLng.lng}`)
                .then(response => response.json())
                .then(data => {
                    let newAddress = data.display_name;
                    document.getElementById("delivery_address").value = newAddress;
                })
                .catch(error => console.error('Error fetching address:', error));
        });

        // Use My Location: sets location to IMS College, Ahmednagar
        function useMyLocation() {
            document.getElementById("lat").value = defaultLocation[0];
            document.getElementById("lng").value = defaultLocation[1];
            // Set the delivery address field to IMS College, Ahmednagar
            document.getElementById("delivery_address").value = "IMS College, Ahmednagar";
            marker.setLatLng(defaultLocation);
            map.setView(defaultLocation, 14);
        }
  </script>

  <!-- Include JS files -->
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
