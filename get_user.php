<?php

$access_token = "AQVjex_CqQ_7C-OqZH92siB2xSsQAuM9cCUeFtqYxmaSJxWhJjPSP_c_T7KbVLpf-6OWknt-OxRfudwfSihXKKKBv4DSxmUuaONa93pDInTuyV700mzN0CNX-0C4KTQssTliK2j2SFQ-v9vtB_JHtwsp9StpXhpUfuI-HfCnVuk7WMRIUDvPzgLX2REo5evdQziGJRVI8bjSc7ZXbM0uhi31cdDRqmb6yVA1FCpPEHRhpwVI8SzkJiwp9UxjqrNM9rBiEXiI1SXbYS7f_C40iEPWWD5D9cAKn4bMmh7H2z2Xl1AhwsMP_U78KgvU4hQfSIjtmv-zFSPiltdmzVF40zax7I-q8w";

$ch = curl_init("https://api.linkedin.com/v2/userinfo");

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $access_token"
]);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";
?>