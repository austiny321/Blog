<?php
include 'partials/header.php';

$query = "
SELECT posts.*,
       categories.title AS category_title,
       users.firstname,
       users.lastname,
       users.avatar
FROM posts
LEFT JOIN categories
    ON posts.category = categories.id
LEFT JOIN users
    ON posts.author_id = users.id
WHERE posts.title LIKE '%$search%'
ORDER BY posts.id DESC";

$result = mysqli_query($connection, $query);
?>

<section class="posts">
    <div class="container posts__container">

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($post = mysqli_fetch_assoc($result)): ?>

                <article class="post">

                    <div class="post__thumbnail">
                        <img src="<?= ROOT_URL ?>images/<?= $post['thumbnail'] ?>">
                    </div>

                    <div class="post__info">

                        <a href="category-posts.php" class="category__button">
                            <?= $post['category_title'] ?>
                        </a>

                        <h3 class="post__title">
                            <a href="post.php">
                                <?= $post['title'] ?>
                            </a>
                        </h3>

                        <p class="post__body">
                            <?= substr($post['body'], 0, 150) ?>...
                        </p>

                        <div class="post__author">

                            <div class="post__author-avatar">
                                <img src="<?= ROOT_URL ?>images/<?= $post['avatar'] ?>">
                            </div>

                            <div class="post__author-info">
                                <h5>
                                    By <?= $post['firstname'] ?> <?= $post['lastname'] ?>
                                </h5>

                                <small>
                                    <?= $post['date_time'] ?>
                                </small>

                            </div>

                        </div>

                    </div>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <h2>No posts found.</h2>

        <?php endif; ?>

    </div>
</section>

<?php include 'partials/footer.php'; ?>