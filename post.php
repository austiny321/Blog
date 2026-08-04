<?php
include 'partials/header.php';

if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);
    $query = "SELECT posts.*, users.id AS user_id, users.firstname, users.lastname, users.avatar
    FROM posts 
    LEFT JOIN users
    ON posts.author_id = users.id 
    WHERE posts.id=$id";
    $result = mysqli_query($connection, $query);
    $post = mysqli_fetch_assoc($result);
} else {
    header('location: ' . ROOT_URL . 'index.php');
    die();
}

?>


<section class="singlepost">
    <div class="container singlepost__container">

        <h2><?= $post['title'] ?></h2>
        <div class="post__author">
            <div class="post__author-avatar">
                <img src="<?= ROOT_URL ?>Images/<?= $post['avatar'] ?>">
            </div>
            <div class="post__author-info">
                <h5>By: <?= $post['firstname'] ?> <?= $post['lastname'] ?></h5>
                <small><?= $post['date_time'] ?></small>
            </div>
        </div>
        <div class="singlepost__thumbnail">
            <img src="<?= ROOT_URL ?>Images/<?= $post['thumbnail'] ?>">
        </div>
        <p>
            <?= $post['body'] ?>
        </p>
    </div>
</section>
<!-- ========================== END OF SINGLE POST ========================== -->




<?php
include 'partials/footer.php';

?>