<?php
require '../config/database.php';

if (isset($_POST['submit'])) {

    $title = filter_var($_POST['title'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Store entered values in session
    $_SESSION['category-title'] = $title;
    $_SESSION['category-description'] = $description;

    // Validate
    if (!$title) {

        $_SESSION['add-category'] = "Please enter a category title.";

        header('location: ' . ROOT_URL . 'admin/add-category.php');
        die();
    }

    // Check duplicate category
    $check_query = "SELECT * FROM categories WHERE title='$title'";
    $check_result = mysqli_query($connection, $check_query);

    if (mysqli_num_rows($check_result) > 0) {

        $_SESSION['add-category'] = "Category already exists.";

        header('location: ' . ROOT_URL . 'admin/add-category.php');
        die();
    }

    // Insert category
    $query = "INSERT INTO categories (title, description)
              VALUES ('$title', '$description')";

    $result = mysqli_query($connection, $query);

    if (mysqli_errno($connection)) {

        $_SESSION['add-category'] = "Couldn't add category.";

        header('location: ' . ROOT_URL . 'admin/add-category.php');
        die();
    }

    // Clear saved form values
    unset($_SESSION['category-title']);
    unset($_SESSION['category-description']);

    $_SESSION['add-category-success'] = "Category added successfully.";

    header('location: ' . ROOT_URL . 'admin/manage-categories.php');
    die();
}

header('location: ' . ROOT_URL . 'admin/add-category.php');
die();
