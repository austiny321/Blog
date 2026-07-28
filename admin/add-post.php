<?php
include 'partials/header.php'
?>


<section class="form__section">
    <div class="container form_section-container">
        <h2>Add Post</h2>
        <div class="alert__message error">
            <p>This is an error message</p>
        </div>
        <form action="<?= ROOT_URL ?>admin/add-post-logic.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Title">
            <select name="category">
                <option value="0">Travel</option>
                <option value="1">Art</option>
                <option value="2">Science & Technology</option>
                <option value="3">Health</option>
                <option value="4">Education</option>
                <option value="5">Business</option>
            </select>
            <textarea rows="10" name="body" placeholder="Body"></textarea>
            <div class="form__control inline">
                <input type="checkbox" name="is_featured" value="" id="is_featured" checked>
                <label for="is_featured">Featured</label>
            </div>
            <div class="form_control">
                <label for="thumbnail">Add Thumbnail</label>
                <input type="file" name="thumbnail" id="thumbnail">
            </div>
            <button type="submit" class="btn">Add Post</button>
        </form>
    </div>
</section>


<?php
include '../partials/footer.php'
?>