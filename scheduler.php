<?php

include "config.php";
include "social_auto_post.php";

date_default_timezone_set("Asia/Kolkata");

echo "Scheduler started...\n";

$current_datetime = date("Y-m-d H:i:s");

echo "Current time: " . $current_datetime . "\n";


/*
=====================================================
FIND SCHEDULED POSTS
=====================================================
*/

$sql = "SELECT * FROM posts
        WHERE scheduled_status='scheduled'
        AND CONCAT(scheduled_date, ' ', scheduled_time) <= '$current_datetime'";

$result = mysqli_query($conn, $sql);


if(!$result){

    echo "Database Error: " . mysqli_error($conn);

    exit();
}


if(mysqli_num_rows($result) == 0){

    echo "No scheduled posts are ready.\n";

    exit();
}


/*
=====================================================
PROCESS EACH SCHEDULED POST
=====================================================
*/

while($post = mysqli_fetch_assoc($result)){

    $post_id = $post['id'];

    $image_string = $post['image'];

    $caption = $post['content'];


    echo "\n";
    echo "=====================================\n";
    echo "Processing Post ID: " . $post_id . "\n";
    echo "=====================================\n";


    /*
    =================================================
    CALL EXISTING SOCIAL POST FUNCTION
    =================================================
    */

    autoPostToSocial(
        $image_string,
        $caption
    );


    /*
    =================================================
    MARK POST AS PUBLISHED
    =================================================
    */

    $published_time = date("Y-m-d H:i:s");

    $update_sql = "UPDATE posts SET
                   scheduled_status='published',
                   published_at='$published_time'
                   WHERE id='$post_id'";

    $update_result = mysqli_query($conn, $update_sql);


    if($update_result){

        echo "Post ID " . $post_id . " marked as Published.\n";

    }else{

        echo "Failed to update Post ID " . $post_id . ".\n";

    }

}

echo "\nScheduler completed.\n";

?>