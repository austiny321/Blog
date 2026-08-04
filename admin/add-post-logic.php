<?php
require 'config/database.php';

if (isset($_POST['submit'])) {
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $thumbnail = $_FILES['thumbnail'];
    $author_id = $_SESSION['user-id'];

    if (!$title) {
        $_SESSION['add-post'] = "Enter post title";
    } elseif (!$category) {
        $_SESSION['add-post'] = "Select post category";
    } elseif (!$body) {
        $_SESSION['add-post'] = "Enter post body";
    } elseif (!$thumbnail['name']) {
        $_SESSION['add-post'] = "Choose post thumbnail";
    } else {
        // set is_featured of all posts to 0 if is_featured for this post is 1
        // if ($is_featured == 1) {
        //     $zero_all_is_featured_query = "UPDATE posts SET is_featured=0";
        //     $zero_all_is_featured_result = mysqli_query($connection, $zero_all_is_featured_query);
        // }

        // Check if post title already exists in database
        $post_title_query = "SELECT * FROM posts WHERE title='$title'";
        $post_title_result = mysqli_query($connection, $post_title_query);
        if (mysqli_num_rows($post_title_result) > 0) {
            $_SESSION['add-post'] = "Post title already exists";
        } else {
            // WORK ON THUMBNAIL
            // rename thumbnail
            $time = time();
            $thumbnail_name = $time . $thumbnail['name'];
            $thumbnail_tmp_name = $thumbnail['tmp_name'];
            $thumbnail_destination_path = '../images/' . $thumbnail_name;

            // make sure thummbnail is an image
            $allowed_files = ['png', 'jpg', 'jpeg'];
            $extension = explode('.', $thumbnail_name);
            $extension = end($extension);
            if (in_array($extension, $allowed_files)) {
                //make sure file is not too large (1mb+)
                if ($thumbnail['size'] > 1000000) {
                    $_SESSION['add-post'] = "File size is too big, Should be less than 1MB";
                } else {
                    // upload thumbnail
                    move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path);
                }
            } else {
                $_SESSION['add-post'] = "File should be png, jpg or jpeg";
            }
        }
    }
    // Redirect back if there was any problem. Pass back add-post data.
    if (isset($_SESSION['add-post'])) {
        $_SESSION['add-post-data'] = $_POST;
        header('location: ' . ROOT_URL . 'admin/add-post.php');
        die();
    } else {
        $insert_post_query = "INSERT INTO posts SET title = '$title', category = '$category', body = '$body', featured = '$is_featured', thumbnail = '$thumbnail_name', author_id = '$author_id'";
        $insert_post_result = mysqli_query($connection, $insert_post_query);

        if (!mysqli_errno($connection)) {
            // Redirect to manage posts page with success message
            $_SESSION['add-post-success'] = "New post $title added successfully";
            header('location: ' . ROOT_URL . 'admin/index.php');
            die();
        }
    }
} else {
    header('location: ' . ROOT_URL . 'admin/add-post.php');
    die();
}
