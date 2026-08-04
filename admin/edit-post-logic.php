<?php
require '../config/database.php';

if (isset($_POST['submit'])) {
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $previous_thumbnail_name = filter_var($_POST['previous_thumbnail_name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $category = filter_var($_POST['category'], FILTER_SANITIZE_NUMBER_INT);
    $body = filter_var($_POST['body'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $thumbnail = $_FILES['thumbnail'];

    // Check and validate inputs
    if (!$title || !$category || !$body) {
        $_SESSION['edit-post'] = "Couldn't update post. Invalid form data on Edit page.";
    } else {
        // Delete existing thumbnail if a new one is uploaded
        if ($thumbnail['name']) {
            $previous_thumbnail_path = '../images/' . $previous_thumbnail_name;
            if ($previous_thumbnail_path) {
                unlink($previous_thumbnail_path); // Remove old image from directory
            }

            // WORK ON NEW THUMBNAIL
            $time = time();
            $thumbnail_name = $time . $thumbnail['name'];
            $thumbnail_tmp_name = $thumbnail['tmp_name'];
            $thumbnail_destination_path = '../images/' . $thumbnail_name;

            $allowed_files = ['png', 'jpg', 'jpeg'];
            $extension = explode('.', $thumbnail_name);
            $extension = end($extension);

            if (in_array($extension, $allowed_files)) {
                if ($thumbnail['size'] < 1000000) {
                    move_uploaded_file($thumbnail_tmp_name, $thumbnail_destination_path);
                } else {
                    $_SESSION['edit-post'] = "File size is too big. Should be less than 1MB.";
                }
            } else {
                $_SESSION['edit-post'] = "File should be png, jpg, or jpeg.";
            }
        }
    }

    if (isset($_SESSION['edit-post'])) {
        // Redirect to manage posts if there was an error
        header('location: ' . ROOT_URL . 'admin/index.php');
        die();
    } else {
        // Determine whether to use the new thumbnail or keep the old one
        $thumbnail_to_insert = $thumbnail['name'] ? $thumbnail_name : $previous_thumbnail_name;

        // Update post in database
        $query = "UPDATE posts SET title='$title', category=$category, body='$body', thumbnail='$thumbnail_to_insert', featured=$is_featured WHERE id=$id LIMIT 1";
        $result = mysqli_query($connection, $query);

        if (!mysqli_errno($connection)) {
            $_SESSION['edit-post-success'] = "Post updated successfully.";
        }
    }
}

header('location: ' . ROOT_URL . 'admin/index.php');
die();
