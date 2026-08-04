<?php
include 'partials/header.php';

if (isset($_GET['id'])) {

    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    $query = "SELECT * FROM categories WHERE id=$id LIMIT 1";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) == 1) {
        $category = mysqli_fetch_assoc($result);
    } else {
        header('location: ' . ROOT_URL . 'admin/manage-categories.php');
        die();
    }
} else {
    header('location: ' . ROOT_URL . 'admin/manage-categories.php');
    die();
}
?>

<section class="form__section">
    <div class="container form__section-container">

        <h2>Edit Category</h2>

        <?php if (isset($_SESSION['edit-category'])) : ?>
            <div class="alert__message error">
                <p>
                    <?= $_SESSION['edit-category'];
                    unset($_SESSION['edit-category']); ?>
                </p>
            </div>
        <?php endif; ?>

        <form action="<?= ROOT_URL ?>admin/edit-category-logic.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?= $category['id'] ?>">

            <input
                type="text"
                name="title"
                value="<?= htmlspecialchars($category['title']) ?>"
                placeholder="Title">

            <textarea
                name="description"
                rows="5"
                placeholder="Description"><?= htmlspecialchars($category['description']) ?></textarea>

            <button class="btn" type="submit" name="submit">
                Update Category
            </button>

        </form>

    </div>
</section>

<?php
include '../partials/footer.php';
?>