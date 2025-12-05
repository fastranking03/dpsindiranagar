<?php
 
$apiUrl = "https://allenp.superhouseerp.com/api/form-enquiry/get-cities";
$response = file_get_contents($apiUrl);

if ($response === FALSE) {
    echo "<option value=''>Error fetching cities</option>";
    exit;
}

$cities = json_decode($response, true);

if (!is_array($cities)) {
    echo "<option value=''>Invalid API response</option>";
    exit;
}

foreach ($cities as $city) {
    echo "<option value='" . htmlspecialchars($city['CityName']) . "'>" 
        . htmlspecialchars($city['CityName']) . "</option>"; 
}
?>
