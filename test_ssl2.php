<?php
$ch = curl_init('https://cloud.laravel.com');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CAINFO, 'C:\Users\uccte\.config\herd\config\php\cacert.pem');
$response = curl_exec($ch);
$error = curl_error($ch);

if ($error) {
    echo "Error: $error\n";
} else {
    echo "Success! Got " . strlen($response) . " bytes\n";
}