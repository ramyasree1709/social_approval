<?php

include "config.php";

function autoPostToSocial($imageString, $caption)
{

    // =============================
    // CONFIGURATION
    // =============================

    global $linkedin_access_token;

    $instagram_account_id = "17841448079260426";
    $page_id = "1033250213197178";

    $instagram_token = "EAAhZBwvC8h1oBQ02S6gzVqR0nziPIVUvkZAQOkoV9l7hUYxeUf7QEnwsHflM5Ugl7Cd8Il0kXDyE6HvxZBpRH2YFZCocUQaK4zJZBaIcAv9pXEEWb1xUDnOsyZCcPc9PqJBIWIpSl39I5dFaylywXaSNbeNtWOs3O1E7R18jn1zI3i8Nk9Sea7HB4fafJYOZCP3Ds42";
    $page_access_token = "EAAhZBwvC8h1oBQ41z7mMxc7Sru6DzQIv40xKyBEwB8zLscDnQPkEbL1UI4MM4eaLO0i1LPDK5xCwHgCGZA8cSxDi91WEkhbNEUxOjnoVLWGMjDDf6LoY3Mv31pBSbtgBHqL6WtPzgrAt9QgUIukYiPyaudRhtM6tTRBjuIaDEwzrVEDZCiAoiDIz6jVXDNedxVt";

    $person_urn = "urn:li:person:eH_sGSfuoh";

    
    $base_url = "https://itunes-uniquely-raven.ngrok-free.dev/social_approval/uploads/";

    $images = explode(",", $imageString);
    $image_urls = [];

    foreach ($images as $img) {

        $img = trim($img);

        if ($img != "") {
            $image_urls[] = $base_url . $img;
        }
    }

  // =====================================================
// ================= INSTAGRAM SECTION =================
// =====================================================

$ig_media_url =
    "https://graph.facebook.com/v23.0/$instagram_account_id/media";


// =====================================================
// CASE 1 — ONE IMAGE
// =====================================================

if (count($image_urls) == 1) {

    $data = [
        'image_url' => $image_urls[0],
        'caption' => $caption,
        'access_token' => $instagram_token
    ];

    $ch = curl_init($ig_media_url);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $raw_response = curl_exec($ch);

    curl_close($ch);

    $response = json_decode($raw_response, true);

    if (isset($response['error'])) {

        echo "<pre>";
        echo "Instagram Single Image Error:\n\n";
        print_r($response);
        echo "</pre>";

        exit();
    }

    if (!isset($response['id'])) {

        echo "<pre>";
        echo "Instagram Single Image Container Error:\n\n";
        print_r($response);
        echo "</pre>";

        exit();
    }

    $parent_id = $response['id'];
}


// =====================================================
// CASE 2 — TWO OR MORE IMAGES
// =====================================================

else {

    $child_ids = [];


    foreach ($image_urls as $index => $img_url) {

        // ------------------------------------------
        // CHECK PUBLIC IMAGE URL
        // ------------------------------------------

        $headers = @get_headers(
            $img_url,
            1
        );

        if ($headers === false) {

            echo "<pre>";

            echo "Instagram Image URL Cannot Be Reached:\n";
            echo $img_url;

            echo "</pre>";

            exit();
        }


        // ------------------------------------------
        // CREATE CAROUSEL CHILD
        // ------------------------------------------

        $data = [

            'image_url' =>
                $img_url,

            'is_carousel_item' =>
                'true',

            'access_token' =>
                $instagram_token
        ];


        $ch = curl_init(
            $ig_media_url
        );


        curl_setopt(
            $ch,
            CURLOPT_POST,
            true
        );


        curl_setopt(
            $ch,
            CURLOPT_POSTFIELDS,
            $data
        );


        curl_setopt(
            $ch,
            CURLOPT_RETURNTRANSFER,
            true
        );


        $raw_response =
            curl_exec($ch);


        curl_close($ch);


        $response =
            json_decode(
                $raw_response,
                true
            );


        // ------------------------------------------
        // CHECK CHILD ERROR
        // ------------------------------------------

        if (isset($response['error'])) {

            echo "<pre>";

            echo "Instagram Child Error\n\n";

            echo "Image Number: " .
                ($index + 1) .
                "\n\n";

            echo "Image URL:\n" .
                $img_url .
                "\n\n";

            print_r(
                $response
            );

            echo "</pre>";

            exit();
        }


        if (!isset($response['id'])) {

            echo "<pre>";

            echo "Instagram Child Container ID Missing\n\n";

            echo "Image URL:\n" .
                $img_url .
                "\n\n";

            print_r(
                $response
            );

            echo "</pre>";

            exit();
        }


        $child_ids[] =
            $response['id'];
    }


    // =================================================
    // CREATE INSTAGRAM CAROUSEL PARENT
    // =================================================

    $parent_data = [

        'media_type' =>
            'CAROUSEL',

        'children' =>
            implode(
                ",",
                $child_ids
            ),

        'caption' =>
            $caption,

        'access_token' =>
            $instagram_token
    ];


    $ch = curl_init(
        $ig_media_url
    );


    curl_setopt(
        $ch,
        CURLOPT_POST,
        true
    );


    curl_setopt(
        $ch,
        CURLOPT_POSTFIELDS,
        $parent_data
    );


    curl_setopt(
        $ch,
        CURLOPT_RETURNTRANSFER,
        true
    );


    $raw_parent_response =
        curl_exec($ch);


    curl_close($ch);


    $parent_response =
        json_decode(
            $raw_parent_response,
            true
        );


    if (isset($parent_response['error'])) {

        echo "<pre>";

        echo "Instagram Carousel Parent Error:\n\n";

        print_r(
            $parent_response
        );

        echo "</pre>";

        exit();
    }


    if (!isset($parent_response['id'])) {

        echo "<pre>";

        echo "Instagram Carousel Parent ID Missing:\n\n";

        print_r(
            $parent_response
        );

        echo "</pre>";

        exit();
    }


    $parent_id =
        $parent_response['id'];
}


// =====================================================
// WAIT FOR INSTAGRAM MEDIA PROCESSING
// =====================================================

$ready = false;


for ($i = 0; $i < 12; $i++) {

    sleep(5);


    $status_url =
        "https://graph.facebook.com/v23.0/$parent_id" .
        "?fields=status_code" .
        "&access_token=" .
        $instagram_token;


    $ch = curl_init(
        $status_url
    );


    curl_setopt(
        $ch,
        CURLOPT_RETURNTRANSFER,
        true
    );


    $status_raw =
        curl_exec($ch);


    curl_close($ch);


    $status_response =
        json_decode(
            $status_raw,
            true
        );


    if (
        isset(
            $status_response['status_code']
        ) &&
        $status_response['status_code'] ===
        "FINISHED"
    ) {

        $ready = true;

        break;
    }


    if (
        isset(
            $status_response['status_code']
        ) &&
        $status_response['status_code'] ===
        "ERROR"
    ) {

        echo "<pre>";

        echo "Instagram Media Processing Error:\n\n";

        print_r(
            $status_response
        );

        echo "</pre>";

        exit();
    }
}


if (!$ready) {

    echo "<pre>";

    echo "Instagram Media is still processing.\n";
    echo "Please try again.";

    echo "</pre>";

    exit();
}


// =====================================================
// PUBLISH INSTAGRAM POST
// =====================================================

$publish_url =
    "https://graph.facebook.com/v23.0/" .
    "$instagram_account_id/media_publish";


$publish_data = [

    'creation_id' =>
        $parent_id,

    'access_token' =>
        $instagram_token
];


$ch = curl_init(
    $publish_url
);


curl_setopt(
    $ch,
    CURLOPT_POST,
    true
);


curl_setopt(
    $ch,
    CURLOPT_POSTFIELDS,
    $publish_data
);


curl_setopt(
    $ch,
    CURLOPT_RETURNTRANSFER,
    true
);


$raw_publish_response =
    curl_exec($ch);


curl_close($ch);


$publish_response =
    json_decode(
        $raw_publish_response,
        true
    );


if (isset($publish_response['error'])) {

    echo "<pre>";

    echo "Instagram Publish Error:\n\n";

    print_r(
        $publish_response
    );

    echo "</pre>";

    exit();
}


    // =====================================================
    // ================= FACEBOOK SECTION ==================
    // =====================================================

    $fb_photo_url =
        "https://graph.facebook.com/v23.0/" .
        "$page_id/photos";


    $photo_ids = [];


    foreach ($image_urls as $img_url) {

        $data = [

            'url' => $img_url,

            'published' => 'false',

            'access_token' =>
                $page_access_token
        ];


        $ch = curl_init(
            $fb_photo_url
        );

        curl_setopt(
            $ch,
            CURLOPT_POST,
            true
        );

        curl_setopt(
            $ch,
            CURLOPT_POSTFIELDS,
            $data
        );

        curl_setopt(
            $ch,
            CURLOPT_RETURNTRANSFER,
            true
        );


        $res =
            json_decode(
                curl_exec($ch),
                true
            );

        curl_close($ch);


        if (isset($res['error'])) {

            die(
                "Facebook Photo Error: " .
                $res['error']['message']
            );
        }


        $photo_ids[] =
            $res['id'];
    }


    // ==========================================
    // CREATE FACEBOOK POST
    // ==========================================

    $feed_url =
        "https://graph.facebook.com/v23.0/" .
        "$page_id/feed";


    $attached_media = [];


    foreach ($photo_ids as $pid) {

        $attached_media[] = [

            'media_fbid' =>
                $pid
        ];
    }


    $post_data = [

        'message' =>
            $caption,

        'attached_media' =>
            json_encode(
                $attached_media
            ),

        'access_token' =>
            $page_access_token
    ];


    $ch = curl_init(
        $feed_url
    );

    curl_setopt(
        $ch,
        CURLOPT_POST,
        true
    );

    curl_setopt(
        $ch,
        CURLOPT_POSTFIELDS,
        $post_data
    );

    curl_setopt(
        $ch,
        CURLOPT_RETURNTRANSFER,
        true
    );


    $post_response =
        json_decode(
            curl_exec($ch),
            true
        );

    curl_close($ch);


    if (isset($post_response['error'])) {

        die(
            "Facebook Post Error: " .
            $post_response['error']['message']
        );
    }


    // =====================================================
    // ================= LINKEDIN SECTION ==================
    // =====================================================

    $asset_list = [];


    foreach ($images as $img) {

        $img = trim($img);


        if ($img == "") {
            continue;
        }


        $image_path =
            __DIR__ .
            "/uploads/" .
            $img;


        // ==========================================
        // STEP 1 — REGISTER LINKEDIN UPLOAD
        // ==========================================

        $register_data = [

            "registerUploadRequest" => [

                "recipes" => [

                    "urn:li:digitalmediaRecipe:feedshare-image"
                ],

                "owner" =>
                    $person_urn,

                "serviceRelationships" => [

                    [

                        "relationshipType" =>
                            "OWNER",

                        "identifier" =>
                            "urn:li:userGeneratedContent"
                    ]
                ]
            ]
        ];


        $ch = curl_init(
            "https://api.linkedin.com/v2/assets?action=registerUpload"
        );


        curl_setopt(
            $ch,
            CURLOPT_POST,
            true
        );


        curl_setopt(
            $ch,
            CURLOPT_POSTFIELDS,
            json_encode(
                $register_data
            )
        );


        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            [

                "Authorization: Bearer $linkedin_access_token",

                "Content-Type: application/json",

                "X-Restli-Protocol-Version: 2.0.0"
            ]
        );


        curl_setopt(
            $ch,
            CURLOPT_RETURNTRANSFER,
            true
        );


        $register_response =
            json_decode(
                curl_exec($ch),
                true
            );

        curl_close($ch);


        if (
            isset(
                $register_response['message']
            )
        ) {

            die(
                "LinkedIn Register Error: " .
                $register_response['message']
            );
        }


        $upload_url =
            $register_response['value']
            ['uploadMechanism']
            ['com.linkedin.digitalmedia.uploading.MediaUploadHttpRequest']
            ['uploadUrl'];


        $asset =
            $register_response['value']
            ['asset'];


        // ==========================================
        // STEP 2 — UPLOAD IMAGE TO LINKEDIN
        // ==========================================

        $image_data =
            file_get_contents(
                $image_path
            );


        $ch =
            curl_init(
                $upload_url
            );


        curl_setopt(
            $ch,
            CURLOPT_CUSTOMREQUEST,
            "PUT"
        );


        curl_setopt(
            $ch,
            CURLOPT_POSTFIELDS,
            $image_data
        );


        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            [

                "Authorization: Bearer $linkedin_access_token",

                "Content-Type: application/octet-stream"
            ]
        );


        curl_setopt(
            $ch,
            CURLOPT_RETURNTRANSFER,
            true
        );


        curl_exec($ch);

        curl_close($ch);


        $asset_list[] = [

            "status" =>
                "READY",

            "description" => [

                "text" =>
                    "Image"
            ],

            "media" =>
                $asset,

            "title" => [

                "text" =>
                    "Image"
            ]
        ];
    }


    // =====================================================
    // CREATE LINKEDIN POST
    // =====================================================

    $linkedin_post_data = [

        "author" =>
            $person_urn,

        "lifecycleState" =>
            "PUBLISHED",

        "specificContent" => [

            "com.linkedin.ugc.ShareContent" => [

                "shareCommentary" => [

                    "text" =>
                        $caption
                ],

                "shareMediaCategory" =>
                    "IMAGE",

                "media" =>
                    $asset_list
            ]
        ],

        "visibility" => [

            "com.linkedin.ugc.MemberNetworkVisibility" =>

                "PUBLIC"
        ]
    ];


    $ch = curl_init(
        "https://api.linkedin.com/v2/ugcPosts"
    );


    curl_setopt(
        $ch,
        CURLOPT_POST,
        true
    );


    curl_setopt(
        $ch,
        CURLOPT_POSTFIELDS,
        json_encode(
            $linkedin_post_data
        )
    );


    curl_setopt(
        $ch,
        CURLOPT_HTTPHEADER,
        [

            "Authorization: Bearer $linkedin_access_token",

            "Content-Type: application/json",

            "X-Restli-Protocol-Version: 2.0.0"
        ]
    );


    curl_setopt(
        $ch,
        CURLOPT_RETURNTRANSFER,
        true
    );


    $linkedin_post_response =
        curl_exec($ch);


    $http =
        curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );


    curl_close($ch);


        if ($http != 201) {

        echo "<pre>";

        echo "LinkedIn Post Error\n";

        echo
            "HTTP CODE: " .
            $http .
            "\n";

        print_r(
            $linkedin_post_response
        );

        echo "</pre>";

        exit();
    }


    // =====================================================
    // ================= BUFFER / X SECTION ================
    // =====================================================

    global $buffer_api_key;


    // Buffer X channel ID
    $buffer_x_channel_id =
        "6ab0f4b5ea19ca0bdea33d17";


    // Build Buffer GraphQL image assets
$buffer_assets = [];

foreach ($image_urls as $img_url) {

    $buffer_assets[] =
        '{ image: { url: "' .
        addslashes($img_url) .
        '" } }';
}

$buffer_assets_string =
    implode(', ', $buffer_assets);


// Buffer GraphQL mutation
$buffer_query = '
mutation CreateXPost {

    createPost(
        input: {

            text: "' .
            addslashes($caption) .
            '"

            channelId: "' .
            $buffer_x_channel_id .
            '"

            schedulingType: automatic

            mode: shareNow

            assets: [' .
            $buffer_assets_string .
            ']
        }
    ) {

        ... on PostActionSuccess {

            post {

                id

                text

                dueAt

                assets {

                    id

                    mimeType
                }
            }
        }

        ... on MutationError {

            message
        }
    }
}
';


    $buffer_payload = [

        "query" =>
            $buffer_query
    ];


    // Send request to Buffer
    $ch = curl_init(
        "https://api.buffer.com"
    );


    curl_setopt_array(
        $ch,
        [

            CURLOPT_POST => true,

            CURLOPT_HTTPHEADER => [

                "Content-Type: application/json",

                "Authorization: Bearer " .
                $buffer_api_key
            ],

            CURLOPT_POSTFIELDS =>
                json_encode(
                    $buffer_payload
                ),

            CURLOPT_RETURNTRANSFER => true
        ]
    );


    $buffer_response =
        curl_exec($ch);


    if ($buffer_response === false) {

        echo "<pre>";

        echo
            "Buffer cURL Error: " .
            curl_error($ch);

        echo "</pre>";

        curl_close($ch);

        exit();
    }


    curl_close($ch);


    $buffer_result =
        json_decode(
            $buffer_response,
            true
        );


    // ==========================================
    // CHECK BUFFER ERROR
    // ==========================================

    if (
        isset(
            $buffer_result['errors']
        )
    ) {

        echo "<pre>";

        echo "Buffer API Error:\n\n";

        print_r(
            $buffer_result
        );

        echo "</pre>";

        exit();
    }


    if (
        isset(
            $buffer_result['data']
            ['createPost']
            ['message']
        )
    ) {

        echo "<pre>";

        echo "Buffer X Post Error:\n\n";

        print_r(
            $buffer_result
        );

        echo "</pre>";

        exit();
    }


    // ==========================================
    // BUFFER SUCCESS
    // ==========================================

    if (
        isset(
            $buffer_result['data']
            ['createPost']
            ['post']
            ['id']
        )
    ) {

        echo "<pre>";

        echo "X Post Added To Buffer Successfully!\n\n";

        echo "Buffer Post ID: " .
            $buffer_result['data']
            ['createPost']
            ['post']
            ['id'] .
            "\n";

        echo "Scheduled Time: " .
            $buffer_result['data']
            ['createPost']
            ['post']
            ['dueAt'] .
            "\n";

        echo "</pre>";
    }

}
?>