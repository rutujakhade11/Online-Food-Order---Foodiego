<?php
if (isset($_GET['lat']) && isset($_GET['lon'])) {
    $user_lat = $_GET['lat'];
    $user_lon = $_GET['lon'];

    // Ahmednagar coordinates
    $ahmednagar_lat = 19.0948;
    $ahmednagar_lon = 74.7480;

    // Function to calculate distance between two coordinates using Haversine formula
    function getDistance($lat1, $lon1, $lat2, $lon2) {
        $earthRadius = 6371; // Earth radius in km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = $earthRadius * $c;
        return $distance;
    }

    $distance = getDistance($user_lat, $user_lon, $ahmednagar_lat, $ahmednagar_lon);

    // Reverse geocoding to get city name using Google Maps API
    $api_key = "YOUR_GOOGLE_MAPS_API_KEY";
    $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng={$user_lat},{$user_lon}&key={$api_key}";

    $response = file_get_contents($url);
    $data = json_decode($response);

    $city = "";
    if ($data->status == "OK") {
        foreach ($data->results[0]->address_components as $component) {
            if (in_array("locality", $component->types)) {
                $city = $component->long_name;
                break;
            }
        }
    }

    if ($city != "Ahmednagar") {
        echo "<script>
            alert('Registration restricted to Ahmednagar only. Your city: $city');
            window.history.back();
        </script>";
        exit;
    }

    if ($distance > 20) {
        echo "<script>
            alert('Delivery allowed within 20 km only. Your distance: " . round($distance, 2) . " km');
            window.history.back();
        </script>";
        exit;
    }

    echo "<script>
        alert('Location verified: $city, Distance: " . round($distance, 2) . " km');
        window.history.back();
    </script>";
} else {
    echo "<script>
        alert('Failed to get location');
        window.history.back();
    </script>";
}
