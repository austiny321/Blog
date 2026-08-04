<?php
include 'partials/header.php';

$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($connection, $categories_query);

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    // Get category name
    $category_query = "SELECT * FROM categories WHERE id = $id";
    $category_result = mysqli_query($connection, $category_query);
    $category = mysqli_fetch_assoc($category_result);


    // Get posts inside category
    $posts_query = "SELECT posts.*, users.firstname, users.lastname, users.avatar
                FROM posts
                LEFT JOIN users
                ON posts.author_id = users.id
                WHERE posts.category = $id
                ORDER BY posts.id DESC";

    $posts_result = mysqli_query($connection, $posts_query);
} else {
    header('location: ' . ROOT_URL . 'index.php');
    die();
}



?>




<?php if ($category): ?>

    <header class="category__title">
        <h2><?= $category['title'] ?></h2>
    </header>

<?php else: ?>

    <header class="category__title">
        <h2><?= $category['title'] ?></h2>
    </header>

<?php endif; ?>
<!-- ========================== END OF CATEGORY TITLE ========================== -->

<?php if ($category): ?>
    <section class="posts">
        <div class="container posts__container">
            <?php while ($post = mysqli_fetch_assoc($posts_result)): ?>

                <article class="post">
                    <div class="post__thumbnail">
                        <img src="<?= ROOT_URL ?>images/<?= $post['thumbnail'] ?>">
                    </div>

                    <div class="post__info">
                        <a href="category-posts.php?id=<?= $id ?>" class="category__button">
                            <?= $category['title'] ?>
                        </a>

                        <h3 class="post__title">
                            <a href="post.php?id=<?= $post['id'] ?>">
                                <?= $post['title'] ?>
                            </a>
                        </h3>

                        <p class="post__body">
                            <?= $post['body'] ?>
                        </p>

                        <div class="post__author">
                            <div class="post__author-avatar">
                                <img src="<?= ROOT_URL ?>images/<?= $post['avatar'] ?>">
                            </div>

                            <div class="post__author-info">
                                <h5>By <?= $post['firstname'] ?> <?= $post['lastname'] ?></h5>
                                <small><?= $post['date_time'] ?></small>
                            </div>
                        </div>
                    </div>
                </article>

            <?php endwhile; ?>

        </div>
    </section>

<?php else: ?>

<?php endif; ?>
<!--================= END OF POSTS ========================-->




<section class="category__buttons">
    <div class="container category__buttons-container">
        <?php while ($category = mysqli_fetch_assoc($categories_result)) : ?>

            <a href="category-posts.php?id=<?= $category['id'] ?>" class="category__button">
                <?= $category['title'] ?>
            </a>
        <?php endwhile; ?>
    </div>
</section>
<!--================= END OF CATEGORY BUTTONS ========================-->





<?php
include 'partials/footer.php';

?>