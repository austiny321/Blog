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

$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($connection, $categories_query);
?>


<section class="search__bar">
    <form class="container search__bar-container" action="<?= ROOT_URL ?>search.php" method="GET">
        <div>
            <i class="uil uil-search"></i>
            <input type="search" name="search" placeholder="Search">
        </div>
        <button type="submit" class="btn">Go</button>
    </form>
</section>
<!-- ========================== END OF SEARCH ========================== -->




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
                            <h5>By <?= $post['firstname'] ?> <?= $post['lastname'] ?></h5>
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





<?php
include 'partials/footer.php';

?>