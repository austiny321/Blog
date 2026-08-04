<?php
include 'partials/header.php';

// Get back data if there was an error
$title = $_SESSION['add-post-data']['title'] ?? NULL;
$category = $_SESSION['add-post-data']['category'] ?? NULL;
$body = $_SESSION['add-post-data']['body'] ?? NULL;
$is_featured = $_SESSION['add-post-data']['is_featured'] ?? NULL;

?>


<section class="form__section">
    <div class="container form__section-container">
        <h2>Add Post</h2>
        <?php if (isset($_SESSION['add-post'])) : ?>
            <div class="alert__message error">
                <p>
                    <?=
                    $_SESSION["add-post"];
                    unset($_SESSION['add-post']);
                    ?>
                </p>
            </div>
        <?php endif ?>
        <form action="<?= ROOT_URL ?>admin/add-post-logic.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="title" value="<?= $title ?>" placeholder="Title">
            <select name="category">
                <option value="1" <?= $category == 1 ? 'selected' : '' ?>>Travel</option>
                <option value="2" <?= $category == 2 ? 'selected' : '' ?>>Art</option>
                <option value="3" <?= $category == 3 ? 'selected' : '' ?>>Science & Technology</option>
                <option value="4" <?= $category == 4 ? 'selected' : '' ?>>Health</option>
                <option value="5" <?= $category == 5 ? 'selected' : '' ?>>Education</option>
                <option value="6" <?= $category == 6 ? 'selected' : '' ?>>Business</option>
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


<?php
include '../partials/footer.php'
?>