<?php

include "config.php";

$channel_id = "6ab0f4b5ea19ca0bdea33d17";

$query = '
mutation CreatePost {
    createPost(input: {
        text: "Testing X posting from my Social Approval System through Buffer."
        channelId: "' . $channel_id . '"
        schedulingType: automatic
        mode: addToQueue
    }) {
        ... on PostActionSuccess {
            post {
                id
                text
                dueAt
            }
        }

        ... on MutationError {
            message
        }
    }
}
';

$payload = [
    "query" => $query
];

$ch = curl_init("https://api.buffer.com");

curl_setopt_array($ch, [
    CURLOPT_POST => true,

    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . $buffer_api_key
    ],

    CURLOPT_POSTFIELDS => json_encode($payload),

    CURLOPT_RETURNTRANSFER => true
]);

$response = curl_exec($ch);

if ($response === false) {
    die("cURL Error: " . curl_error($ch));
}

curl_close($ch);

$data = json_decode($response, true);

echo "<h2>Buffer X Post Test</h2>";

echo "<pre>";
print_r($data);
echo "</pre>";

?>