<?php
session_start();
include("connection/connect.php");

if (isset($_POST['submit'])) {
    $username  = mysqli_real_escape_string($db, $_POST['username']);
    $email     = mysqli_real_escape_string($db, $_POST['email']);
    $f_name    = mysqli_real_escape_string($db, $_POST['f_name']);
    $l_name    = mysqli_real_escape_string($db, $_POST['l_name']);
    $phone     = mysqli_real_escape_string($db, $_POST['phone']);
    $password  = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $address   = mysqli_real_escape_string($db, $_POST['address']);
    $lat       = floatval($_POST['lat']);
    $lng       = floatval($_POST['lng']);

    $imsLat = 19.1076;
    $imsLng = 74.7405;

    function calculateDistance($lat1, $lon1, $lat2, $lon2) {
        $R = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $R * $c;
    }

    $distance = calculateDistance($imsLat, $imsLng, $lat, $lng);

    if ($distance > 20) {
        echo "<script>alert('Registration is restricted to within 20km of Ahmednagar.'); window.location.href='register.php';</script>";
        exit;
    }

    if ($password !== $cpassword) {
        echo "<script>alert('Passwords do not match.');</script>";
        exit;
    }

    if (!preg_match('/^\d{10}$/', $phone)) {
        echo "<script>alert('Invalid phone number. Enter exactly 10 digits.');</script>";
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, f_name, l_name, phone, password, address, lat, lng, distance)
              VALUES ('$username', '$email', '$f_name', '$l_name', '$phone', '$passwordHash', '$address', '$lat', '$lng', '$distance')";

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
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
  <style>
    body { font-family: 'Roboto', sans-serif; background: #f8f9fa; }
    .container { max-width: 500px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); }
    #map { height: 250px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Register</h2>
    <form action="" method="post">
      <div class="form-group">
        <label>Username</label>
        <input class="form-control" type="text" name="username" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input class="form-control" type="email" name="email" required>
      </div>
      <div class="row">
        <div class="form-group col-md-4">
          <label>First Name</label>
          <input class="form-control" type="text" name="f_name" required>
        </div>
        <div class="form-group col-md-4">
          <label>Last Name</label>
          <input class="form-control" type="text" name="l_name" required>
        </div>
        <div class="form-group col-md-4">
          <label>Phone</label>
          <input class="form-control" type="text" name="phone" required>
        </div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input class="form-control" type="password" name="password" required>
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input class="form-control" type="password" name="cpassword" required>
      </div>
      <div class="form-group">
        <label>Delivery Address</label>
        <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
      </div>
      <input type="hidden" id="lat" name="lat">
      <input type="hidden" id="lng" name="lng">
      <div id="map"></div>
      <button type="submit" name="submit" class="btn btn-success">Register</button>
    </form>
  </div>

  <script>
    var imsLat = 19.1076, imsLng = 74.7405;
    var map = L.map('map').setView([imsLat, imsLng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    var marker = L.marker([imsLat, imsLng], { draggable: true }).addTo(map);
    document.getElementById('lat').value = imsLat;
    document.getElementById('lng').value = imsLng;

    function updateAddress(lat, lng) {
      fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(response => response.json())
        .then(data => {
          document.getElementById('address').value = data.display_name;
          document.getElementById('lat').value = lat;
          document.getElementById('lng').value = lng;
        })
        .catch(error => console.error("Error fetching address:", error));
    }

    marker.on('dragend', function(e) {
      var latlng = marker.getLatLng();
      updateAddress(latlng.lat, latlng.lng);
    });

    map.on('click', function(e) {
      marker.setLatLng(e.latlng);
      updateAddress(e.latlng.lat, e.latlng.lng);
    });
  </script>
</body>
</html>
