<?php
require '../config/database.php';

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // Fetch the post from database to get the thumbnail name
    $query = "SELECT * FROM posts WHERE id=$id";
    $result = mysqli_query($connection, $query);

    // Make sure the post exists
    if (mysqli_num_rows($result) == 1) {
        $post = mysqli_fetch_assoc($result);
        $thumbnail_name = $post['thumbnail'];
        $thumbnail_path = '../images/' . $thumbnail_name;

        // Delete the image file from the images folder
        if ($thumbnail_path) {
            unlink($thumbnail_path);
        }

        // Delete post from database
        $delete_query = "DELETE FROM posts WHERE id=$id LIMIT 1";
        $delete_result = mysqli_query($connection, $delete_query);

        if (!mysqli_errno($connection)) {
            $_SESSION['delete-post-success'] = "Post deleted successfully.";
        }
    }
}

header('location: ' . ROOT_URL . 'admin/index.php');
die();
