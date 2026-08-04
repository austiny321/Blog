<?php
include 'partials/header.php';

// Fetch all categories (default + custom) from database
$query = "SELECT * FROM categories ORDER BY title ASC";
$categories = mysqli_query($connection, $query);

// Retrieve form values if previous submission failed
$title = $_SESSION['add-post-data']['title'] ?? NULL;
$selected_category = $_SESSION['add-post-data']['category'] ?? NULL;
$body = $_SESSION['add-post-data']['body'] ?? NULL;
$is_featured = $_SESSION['add-post-data']['is_featured'] ?? NULL;

unset($_SESSION['add-post-data']);
?>

<section class="form__section">
    <div class="container form__section-container">
        <h2>Add Post</h2>

        <?php if (isset($_SESSION['add-post'])) : ?>
            <div class="alert__message error">
                <p>
                    <?= $_SESSION["add-post"];
                    unset($_SESSION['add-post']); ?>
                </p>
            </div>
        <?php endif ?>

        <form action="<?= ROOT_URL ?>admin/add-post-logic.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="title" value="<?= htmlspecialchars($title ?? '') ?>" placeholder="Title">

            <select name="category">
                <option value="">Select Category</option>
                <?php while ($cat = mysqli_fetch_assoc($categories)) : ?>
                    <option value="<?= $cat['id'] ?>" <?= $selected_category == $cat['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['title']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <textarea rows="10" name="body" placeholder="Body"><?= htmlspecialchars($body ?? '') ?></textarea>

            <div class="form__control inline">
                <input type="checkbox" name="is_featured" value="1" id="is_featured" <?= $is_featured ? 'checked' : '' ?>>
                <label for="is_featured">Featured</label>
            </div>

            <div class="form_control">
                <label for="thumbnail">Add Thumbnail</label>
                <input type="file" name="thumbnail" id="thumbnail">
            </div>

            <button type="submit" name="submit" class="btn">Add Post</button>
        </form>
    </div>
</section>

<?php include '../partials/footer.php'; ?>