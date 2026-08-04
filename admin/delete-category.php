<?php
require '../config/database.php';

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // Verify category is not default
    $check_query = "SELECT is_default FROM categories WHERE id=$id LIMIT 1";
    $check_result = mysqli_query($connection, $check_query);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $category = mysqli_fetch_assoc($check_result);

        if ($category['is_default'] == 1) {
            $_SESSION['delete-category'] = "Default categories cannot be deleted.";
        } else {
            $query = "DELETE FROM categories WHERE id=$id LIMIT 1";
            $result = mysqli_query($connection, $query);

            if (mysqli_errno($connection)) {
                $_SESSION['delete-category'] = "Couldn't delete category.";
            } else {
                $_SESSION['delete-category-success'] = "Category deleted successfully.";
            }
        }
    }
}

header('location: ' . ROOT_URL . 'admin/manage-categories.php');
die();
