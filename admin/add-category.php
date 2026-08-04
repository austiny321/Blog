<?php
include 'partials/header.php';
?>

<section class="form__section">
    <div class="container form__section-container">
        <h2>Add Category</h2>

        <?php if (isset($_SESSION['add-category'])) : ?>
            <div class="alert__message error">
                <p>
                    <?= $_SESSION['add-category'];
                    unset($_SESSION['add-category']); ?>
                </p>
            </div>
        <?php endif; ?>

        <form action="<?= ROOT_URL ?>admin/add-category-logic.php" method="POST">

            <input
                type="text"
                name="title"
                placeholder="Title"
                value="<?= $_SESSION['category-title'] ?? '' ?>">

            <textarea
                rows="4"
                name="description"
                placeholder="Description"><?= $_SESSION['category-description'] ?? '' ?></textarea>

            <button type="submit" name="submit" class="btn">
                Add Category
            </button>

        </form>
    </div>
</section>

<?php
unset($_SESSION['category-title']);
unset($_SESSION['category-description']);

include '../partials/footer.php';
?>