<?php
include 'config.php';
if (isset($_GET['code'])) {

    $code = $_GET['code'];

    $url = "https://www.linkedin.com/oauth/v2/accessToken";

    $data = [
        "grant_type" => "authorization_code",
        "code" => $code,
        "redirect_uri" => $redirect_uri,
        "client_id" => $client_id,
        "client_secret" => $client_secret
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    echo "<h2>Access Token Response:</h2>";
    echo "<pre>";
    print_r(json_decode($response, true));
    echo "</pre>";

} else {
    echo "No authorization code found.";
}
?>
