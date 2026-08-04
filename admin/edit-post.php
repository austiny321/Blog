<?php
include 'partials/header.php';

// Fetch categories from the database for the dropdown
$category_query = "SELECT * FROM categories ORDER BY title ASC";
$categories = mysqli_query($connection, $category_query);

// Fetch post data from the database if id is set
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT * FROM posts WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $post = mysqli_fetch_assoc($result);
} else {
    header('location: ' . ROOT_URL . 'admin/index.php');
    die();
}
?>

<section class="form__section">
    <div class="container form__section-container">
        <h2>Edit Post</h2>

        <form action="<?= ROOT_URL ?>admin/edit-post-logic.php" method="POST" enctype="multipart/form-data">

            <!-- Hidden inputs to pass the ID and current thumbnail name to the logic file -->
            <input type="hidden" name="id" value="<?= $post['id'] ?>">
            <input type="hidden" name="previous_thumbnail_name" value="<?= $post['thumbnail'] ?>">

            <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" placeholder="Title">

            <select name="category">
                <?php while ($cat = mysqli_fetch_assoc($categories)) : ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $post['category'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['title']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <textarea rows="10" name="body" placeholder="Body"><?= htmlspecialchars($post['body']) ?></textarea>

            <div class="form__control inline">
                <input type="checkbox" name="is_featured" value="1" id="is_featured" <?= $post['featured'] == 1 ? 'checked' : '' ?>>
                <label for="is_featured">Featured</label>
            </div>

            <div class="form__control">
                <label for="thumbnail">Change Thumbnail</label>
                <input type="file" name="thumbnail" id="thumbnail">
            </div>

            <button type="submit" name="submit" class="btn">Update Post</button>
        </form>
    </div>
</section>

<?php
include '../partials/footer.php';
?>