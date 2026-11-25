<?php

include "config.php";


function buildOAuthHeader(
    $method,
    $url,
    $consumer_key,
    $consumer_secret,
    $access_token,
    $access_token_secret
) {

    $oauth = [
        "oauth_consumer_key" => $consumer_key,
        "oauth_nonce" => bin2hex(random_bytes(16)),
        "oauth_signature_method" => "HMAC-SHA1",
        "oauth_timestamp" => time(),
        "oauth_token" => $access_token,
        "oauth_version" => "1.0"
    ];

    // Sort OAuth parameters
    ksort($oauth);

    $base_params = [];

    foreach ($oauth as $key => $value) {
        $base_params[] =
            rawurlencode($key) . "=" . rawurlencode($value);
    }

    $parameter_string = implode("&", $base_params);

    $signature_base_string =
        strtoupper($method) . "&" .
        rawurlencode($url) . "&" .
        rawurlencode($parameter_string);

    $signing_key =
        rawurlencode($consumer_secret) . "&" .
        rawurlencode($access_token_secret);

    $oauth_signature = base64_encode(
        hash_hmac(
            "sha1",
            $signature_base_string,
            $signing_key,
            true
        )
    );

    $oauth["oauth_signature"] = $oauth_signature;

    $header_values = [];

    foreach ($oauth as $key => $value) {

        $header_values[] =
            rawurlencode($key) .
            '="' .
            rawurlencode($value) .
            '"';
    }

    return "OAuth " . implode(", ", $header_values);
}


// X API URL
$url = "https://api.x.com/2/tweets";


// Post content
$data = [
    "text" => "Hello! This post was published automatically from my Social Media Approval System 🚀"
];

$json_data = json_encode($data);


// Create OAuth Header
$oauth_header = buildOAuthHeader(
    "POST",
    $url,
    $x_consumer_key,
    $x_consumer_secret,
    $x_access_token,
    $x_access_token_secret
);


// CURL
$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: " . $oauth_header,
    "Content-Type: application/json"
]);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


$response = curl_exec($ch);

$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);


// Show result

echo "<h2>X API Test Result</h2>";

echo "<b>HTTP Code:</b> " . $http_code;

echo "<pre>";

print_r(json_decode($response, true));

echo "</pre>";

?>