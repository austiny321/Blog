<?php
include 'partials/header.php';

$posts_query = "SELECT posts.*, categories.title AS category_title, users.firstname, users.lastname, users.avatar
                FROM posts 
                LEFT JOIN categories
                 ON posts.category = categories.id 
                LEFT JOIN users
                 ON posts.author_id = users.id
                ORDER BY posts.id DESC";
$posts_result = mysqli_query($connection, $posts_query);


$featured_query = "SELECT posts.*, categories.title AS category_title, users.firstname, users.lastname, users.avatar
                FROM posts 
                LEFT JOIN categories
                 ON posts.category = categories.id
                LEFT JOIN users
                 ON posts.author_id = users.id
                WHERE featured = 1 
                ORDER BY posts.id DESC";
$featured_result = mysqli_query($connection, $featured_query);
$featured = mysqli_fetch_assoc($featured_result);

$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($connection, $categories_query);

?>


<section class="featured">
    <?php if (isset($featured)) : ?>

        <div class="container featured__container">
            <div class="post__thumbnail">
                <img src="<?= ROOT_URL ?>images/<?= $featured['thumbnail'] ?>">
            </div>
            <div class="post__info">
                <a href="category-posts.php?id=<?= $featured['category'] ?>" class="category__button">
                    <?= $featured['category_title'] ?>
                </a>
                <h2 class="post__title">
                    <a href="post.php?id=<?= $featured['id'] ?>">
                        <?= $featured['title'] ?>
                    </a>
                </h2>
                <p class="post__body">
                    <?= $featured['body'] ?>
                </p>
                <div class="post__author">
                    <div class="post__author-avatar">
                        <img src="<?= ROOT_URL ?>images/<?= $featured['avatar'] ?>">
                    </div>
                    <div class="post__author-info">
                        <h5>By: <?= $featured['firstname'] . ' ' . $featured['lastname'] ?></h5>
                        <small><?= $featured['date_time'] ?></small>


                    </div>
                </div>
            </div>
        </div>
    <?php endif ?>
</section>
<!--======================END OF FEATURED===========================-->





<section class="posts">

    <div class="container posts__container">
        <?php while ($post = mysqli_fetch_assoc($posts_result)) : ?>
            <article class="post">
                <div class="post__thumbnail">
                    <img src="<?= ROOT_URL ?>images/<?= $post['thumbnail'] ?>">
                </div>
                <div class="post__info">
                    <a href="category-posts.php?id=<?= $post['category'] ?>" class="category__button">
                        <?= $post['category_title'] ?>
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
                            <h5>By <?= $post['firstname'] . ' ' . $post['lastname'] ?></h5>
                            <small><?= $post['date_time'] ?></small>
                        </div>
                    </div>
                </div>
            </article>

        <?php endwhile; ?>
    </div>

</section>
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



<?php include 'partials/footer.php'; ?>