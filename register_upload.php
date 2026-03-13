<?php

$access_token = "AQVjex_CqQ_7C-OqZH92siB2xSsQAuM9cCUeFtqYxmaSJxWhJjPSP_c_T7KbVLpf-6OWknt-OxRfudwfSihXKKKBv4DSxmUuaONa93pDInTuyV700mzN0CNX-0C4KTQssTliK2j2SFQ-v9vtB_JHtwsp9StpXhpUfuI-HfCnVuk7WMRIUDvPzgLX2REo5evdQziGJRVI8bjSc7ZXbM0uhi31cdDRqmb6yVA1FCpPEHRhpwVI8SzkJiwp9UxjqrNM9rBiEXiI1SXbYS7f_C40iEPWWD5D9cAKn4bMmh7H2z2Xl1AhwsMP_U78KgvU4hQfSIjtmv-zFSPiltdmzVF40zax7I-q8w";
$person_urn = "urn:li:person:eH_sGSfuoh";

$url = "https://api.linkedin.com/v2/assets?action=registerUpload";

$body = [
    "registerUploadRequest" => [
        "owner" => $person_urn,
        "recipes" => ["urn:li:digitalmediaRecipe:feedshare-image"],
        "serviceRelationships" => [
            [
                "identifier" => "urn:li:userGeneratedContent",
                "relationshipType" => "OWNER"
            ]
        ]
    ]
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $access_token",
    "Content-Type: application/json",
    "X-Restli-Protocol-Version: 2.0.0",
    "LinkedIn-Version: 202405"
]);

curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo curl_error($ch);
}

curl_close($ch);

echo "<pre>";
echo $response;
echo "</pre>";
?>