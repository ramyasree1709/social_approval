<?php

include "config.php";

$organization_id = "6ab0f2c5387780365b29ac6b";

$query = '
query GetChannels {
    channels(input: {
        organizationId: "' . $organization_id . '"
    }) {
        id
        name
        displayName
        service
    }
}
';

$ch = curl_init("https://api.buffer.com");

curl_setopt_array($ch, [
    CURLOPT_POST => true,

    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . $buffer_api_key
    ],

    CURLOPT_POSTFIELDS => json_encode([
        "query" => $query
    ]),

    CURLOPT_RETURNTRANSFER => true
]);

$response = curl_exec($ch);

if ($response === false) {
    die("cURL Error: " . curl_error($ch));
}

curl_close($ch);

$data = json_decode($response, true);

echo "<h2>Buffer Channels</h2>";

echo "<pre>";
print_r($data);
echo "</pre>";

?>