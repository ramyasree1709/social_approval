<?php

function autoPostToSocial($imageString, $caption)
{

    // =============================
    // CONFIGURATION
    // =============================

    $instagram_account_id = "17841448079260426";
    $page_id = "1033250213197178";

    $instagram_token = "EAAhZBwvC8h1oBQ02S6gzVqR0nziPIVUvkZAQOkoV9l7hUYxeUf7QEnwsHflM5Ugl7Cd8Il0kXDyE6HvxZBpRH2YFZCocUQaK4zJZBaIcAv9pXEEWb1xUDnOsyZCcPc9PqJBIWIpSl39I5dFaylywXaSNbeNtWOs3O1E7R18jn1zI3i8Nk9Sea7HB4fafJYOZCP3Ds42";
    $page_access_token = "EAAhZBwvC8h1oBQ41z7mMxc7Sru6DzQIv40xKyBEwB8zLscDnQPkEbL1UI4MM4eaLO0i1LPDK5xCwHgCGZA8cSxDi91WEkhbNEUxOjnoVLWGMjDDf6LoY3Mv31pBSbtgBHqL6WtPzgrAt9QgUIukYiPyaudRhtM6tTRBjuIaDEwzrVEDZCiAoiDIz6jVXDNedxVt";

    $linkedin_access_token = "AQVjex_CqQ_7C-OqZH92siB2xSsQAuM9cCUeFtqYxmaSJxWhJjPSP_c_T7KbVLpf-6OWknt-OxRfudwfSihXKKKBv4DSxmUuaONa93pDInTuyV700mzN0CNX-0C4KTQssTliK2j2SFQ-v9vtB_JHtwsp9StpXhpUfuI-HfCnVuk7WMRIUDvPzgLX2REo5evdQziGJRVI8bjSc7ZXbM0uhi31cdDRqmb6yVA1FCpPEHRhpwVI8SzkJiwp9UxjqrNM9rBiEXiI1SXbYS7f_C40iEPWWD5D9cAKn4bMmh7H2z2Xl1AhwsMP_U78KgvU4hQfSIjtmv-zFSPiltdmzVF40zax7I-q8w";
    $person_urn = "urn:li:person:eH_sGSfuoh";

    $base_url = "https://unstoically-overshot-martha.ngrok-free.dev/social_approval/uploads/";

    // =============================
    // PREPARE IMAGES
    // =============================

    $images = explode(",", $imageString);
    $image_urls = [];

    foreach($images as $img){
        $image_urls[] = $base_url . trim($img);
    }

    // =====================================================
    // ================= INSTAGRAM SECTION =================
    // =====================================================

    $ig_media_url = "https://graph.facebook.com/v23.0/$instagram_account_id/media";
    $child_ids = [];

    foreach($image_urls as $img_url){

        $data = [
            'image_url' => $img_url,
            'is_carousel_item' => 'true',
            'access_token' => $instagram_token
        ];

        $ch = curl_init($ig_media_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if(isset($response['error'])){
            die("Instagram Error: " . $response['error']['message']);
        }

        $child_ids[] = $response['id'];
    }

    // Create carousel parent
    $parent_data = [
        'media_type' => 'CAROUSEL',
        'children' => implode(",", $child_ids),
        'caption' => $caption,
        'access_token' => $instagram_token
    ];

    $ch = curl_init($ig_media_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $parent_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $parent_response = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if(isset($parent_response['error'])){
        die("Instagram Parent Error: " . $parent_response['error']['message']);
    }

    $parent_id = $parent_response['id'];

    // Publish
    $publish_url = "https://graph.facebook.com/v23.0/$instagram_account_id/media_publish";

    $publish_data = [
        'creation_id' => $parent_id,
        'access_token' => $instagram_token
    ];

    $ch = curl_init($publish_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $publish_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $publish_response = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if(isset($publish_response['error'])){
        die("Instagram Publish Error: " . $publish_response['error']['message']);
    }

    // =====================================================
    // ================= FACEBOOK SECTION ==================
    // =====================================================

    $fb_photo_url = "https://graph.facebook.com/v23.0/$page_id/photos";
    $photo_ids = [];

    foreach($image_urls as $img_url){

        $data = [
            'url' => $img_url,
            'published' => 'false',
            'access_token' => $page_access_token
        ];

        $ch = curl_init($fb_photo_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $res = json_decode(curl_exec($ch), true);
        curl_close($ch);

        if(isset($res['error'])){
            die("Facebook Photo Error: " . $res['error']['message']);
        }

        $photo_ids[] = $res['id'];
    }

    $feed_url = "https://graph.facebook.com/v23.0/$page_id/feed";
    $attached_media = [];

    foreach($photo_ids as $pid){
        $attached_media[] = ['media_fbid' => $pid];
    }

    $post_data = [
        'message' => $caption,
        'attached_media' => json_encode($attached_media),
        'access_token' => $page_access_token
    ];

    $ch = curl_init($feed_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $post_response = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if(isset($post_response['error'])){
        die("Facebook Post Error: " . $post_response['error']['message']);
    }

    // =====================================================
// ================= LINKEDIN SECTION ==================
// =====================================================

$asset_list = [];

foreach($images as $img){

    $img = trim($img);
    $image_path = __DIR__ . "/uploads/" . $img;

    // STEP 1 — Register Upload
    $register_data = [
        "registerUploadRequest" => [
            "recipes" => ["urn:li:digitalmediaRecipe:feedshare-image"],
            "owner" => $person_urn,
            "serviceRelationships" => [[
                "relationshipType" => "OWNER",
                "identifier" => "urn:li:userGeneratedContent"
            ]]
        ]
    ];

    $ch = curl_init("https://api.linkedin.com/v2/assets?action=registerUpload");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($register_data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $linkedin_access_token",
        "Content-Type: application/json",
        "X-Restli-Protocol-Version: 2.0.0"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $register_response = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if(isset($register_response['message'])){
        die("LinkedIn Register Error: " . $register_response['message']);
    }

    $upload_url = $register_response['value']['uploadMechanism']
        ['com.linkedin.digitalmedia.uploading.MediaUploadHttpRequest']['uploadUrl'];

    $asset = $register_response['value']['asset'];

    // STEP 2 — Upload Binary Image
    $image_data = file_get_contents($image_path);

    $ch = curl_init($upload_url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $image_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $linkedin_access_token",
        "Content-Type: application/octet-stream"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);

    $asset_list[] = [
    "status" => "READY",
    "description" => [
        "text" => "Image"
    ],
    "media" => $asset,
    "title" => [
        "text" => "Image"
    ]
];
}

// STEP 3 — Create Multi Image Post

// STEP 3 — Create Multi Image Post (UGC API)

$post_data = [
    "author" => $person_urn,
    "lifecycleState" => "PUBLISHED",
    "specificContent" => [
        "com.linkedin.ugc.ShareContent" => [
            "shareCommentary" => [
                "text" => $caption
            ],
            "shareMediaCategory" => "IMAGE",
            "media" => $asset_list
        ]
    ],
    "visibility" => [
        "com.linkedin.ugc.MemberNetworkVisibility" => "PUBLIC"
    ]
];

$ch = curl_init("https://api.linkedin.com/v2/ugcPosts");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $linkedin_access_token",
    "Content-Type: application/json",
    "X-Restli-Protocol-Version: 2.0.0"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$post_response = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if($http != 201){
    echo "<pre>";
    echo "LinkedIn Post Error\n";
    echo "HTTP CODE: " . $http . "\n";
    print_r($post_response);
    exit();
}
}
?>