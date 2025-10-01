<?php if ($action == 'add') : ?>
    <h1 class="h3 mb-3 fw-normal">Create post</h1>
    <div class="row">
        <form method="post" enctype="multipart/form-data">
            <?php if (!empty($errors)) : ?>
                <div class="alert alert-danger p-2 ps-3">
                    Add failed:<br>
                </div>
            <?php endif; ?>
            <div class="my-2">
                Featured Image:
                <label class="d-block">
                    <img class="d-block image-preview-edit" src="<?= get_image('') ?>" style="cursor: pointer;width: 150px;height: 150px;object-fit: cover;">
                    <input onchange="display_image_edit(this.files[0])" type="file" name="image" class="d-none">
                </label>
                <?php if (!empty($errors['image'])) : ?>
                    <div class="text-danger"><?= $errors['image'] ?></div>
                <?php endif; ?>
                <script>
                    function display_image_edit(file) {
                        document.querySelector(".image-preview-edit").src = URL.createObjectURL(file);
                    }
                </script>
            </div>
            <div class="form-floating mt-2 col-10">
                <input name="title" type="text" class="form-control ps-4" id="title" placeholder="title" maxlength="25" value="<?= old_value('title') ?>">
                <label for="title" class="ps-4">Title</label>
            </div>
            <?php if (!empty($errors['title'])) : ?>
                <div class="text-danger ms-2"><?= $errors['title'] ?></div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-10">
                <textarea name="content" class="form-control" id="summernote" rows="100" placeholder="content" value="<?= old_value('content') ?>"></textarea>
                <label for="content" class="ps-4">Content</label>
            </div>
            <?php if (!empty($errors['content'])) : ?>
                <div class="text-danger ms-2"><?= $errors['content'] ?></div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-10">
                <select name="category_id" class="form-control form-select ps-4">
                    <option value="">--select category--</option>
                    <?php
                    $query = "SELECT * FROM blog_categories ORDER BY category";
                    $categories = query($query);

                    if (!empty($categories)) {
                    ?>
                        <?php foreach ($categories as $cat) : ?>
                            <option value="<?= $cat['id'] ?>" <?= old_select('category_id', $cat['id']) ?>><?= $cat['category'] ?></option>
                        <?php endforeach; ?>
                    <?php } ?>
                </select>
                <label for="category" class="ps-4">Category</label>
            </div>
            <?php if (!empty($errors['category'])) : ?>
                <div class="text-danger ms-2"><?= $errors['category'] ?></div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-10">
                <button class="btn btn-primary w-50 py-2 mt-2 float-start" type="submit">Create Post</button>
                <a class="btn btn-secondary w-25 py-2 mt-2 float-end" href="<?= ROOT ?>/admin/posts">Back</a>
            </div>
        </form>
    </div>

<?php elseif ($action == 'edit') : ?>
    <h1 class="h3 mb-3 fw-normal">Edit post</h1>
    <div class="row">
        <form method="post" enctype="multipart/form-data">
            <?php if (!empty($row)) : ?>
                <?php if (!empty($errors)) : ?>
                    <div class="alert alert-danger p-2 ps-3">
                        Update failed:
                    </div>
                <?php endif; ?>
                <div class="my-2">
                    <label class="d-block">
                        <img class="d-block image-preview-edit" src="<?= get_image($row['image'], 'post') ?>" style="cursor:pointer;width:150px;height:150px;object-fix:cover;">
                        <input type="file" name="image" class="d-none" onchange="display_image_edit(this.files[0]);">
                    </label>
                    <?php if (!empty($errors['image'])) : ?>
                        <div class="text-danger"><?= $errors['image'] ?></div>
                    <?php endif; ?>
                    <script>
                        function display_image_edit(file) {
                            document.querySelector(".image-preview-edit").src = URL.createObjectURL(file);
                        }
                    </script>
                </div>
                <div class="form-floating mt-2 col-10">
                    <input name="title" type="text" class="form-control ps-4" id="title" placeholder="title" maxlength="25" value="<?= old_value('title', $row['title']) ?>">
                    <label for="title" class="ps-4">Title</label>
                </div>
                <?php if (!empty($errors['title'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['title'] ?></div>
                <?php endif; ?>
                <div class="form-floating mt-2 col-10">
                    <textarea name="content" class="form-control ps-4" id="summernote" rows="100" placeholder="content"><?= old_value('content', add_root_to_images($row['content'])) ?></textarea>
                    <label for="content" class="ps-4">Content</label>
                </div>
                <?php if (!empty($errors['content'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['content'] ?></div>
                <?php endif; ?>
                <div class="form-floating mt-2 col-10">
                    <select name="category_id" class="form-control form-select ps-4">
                        <option value="">--select category--</option>
                        <?php
                        $query = "SELECT * FROM blog_categories ORDER BY category";
                        $categories = query($query);

                        if (!empty($categories)) {
                        ?>
                            <?php foreach ($categories as $cat) : ?>
                                <option value="<?= $cat['id'] ?>" <?= old_select('category_id', $cat['id'], $row['category_id']) ?>><?= $cat['category'] ?></option>
                            <?php endforeach; ?>
                        <?php } ?>
                    </select>
                    <label for="category" class="ps-4">Category</label>
                </div>
                <?php if (!empty($errors['category'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['category'] ?></div>
                <?php endif; ?>

                <div class="form-floating mt-3 col-10">
                    <button class="btn btn-primary w-50 float-start" type="submit">Save</button>
                    <a class="btn btn-secondary  w-25 float-end" href="<?= ROOT ?>/admin/posts">Back</a>
                </div>
            <?php else : ?>
                <div class="alert alert-danger">Post record not found</div>
            <?php endif; ?>
        </form>
    </div>
<?php elseif ($action == 'delete') : ?>
    <h1 class="h3 mb-3 fw-normal">Delete post</h1>
    <div class="row">
        <form method="post">
            <?php if (!empty($row)) : ?>
                <div class="form-floating py-0 mt-2 col-10">
                    <div class="form-control p-3" id="id"><?= $id ?></div>
                </div>
                <div class="form-floating p-0 mt-2 col-10">
                    <div class="form-control p-3" id="title"><?= old_value('title', $row['title']) ?></div>
                </div>
                <div class="form-floating p-0 mt-2 col-10">
                    <div class="form-control p-3" id="slug"><?= old_value('slug', $row['slug']) ?></div>
                </div>
                <div class="form-floating mt-3 col-10">
                    <button class="btn btn-danger w-50 float-start" type="submit">Delete</button>
                    <a class="btn btn-secondary  w-25 float-end" href="<?= ROOT ?>/admin/posts">Back</a>
                </div>
            <?php else : ?>
                <div class="alert alert-danger">post record not found</div>
            <?php endif; ?>
        </form>
    </div>

<?php else : ?>
    <h4>Posts <a class="btn btn-primary sub" href="<?= ROOT ?>/admin/posts/add">Add New</a></h4>

    <div class="table-responsive">
        <table class="table">
            <tr>
                <th>Post ID</th>
                <th>Title</th>
                <th>Slug</th>
                <th>Image</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

            <?php
            $limit = 10;
            $offset = ($PAGE['page_number'] - 1) * $limit;

            $query = "SELECT * FROM blog_posts ORDER BY title limit $limit offset $offset";
            $rows = query($query);
            ?>

            <?php if (!empty($rows)) : ?>
                <?php foreach ($rows as $row) : ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= esc($row['title']) ?></td>
                        <td><?= $row['slug'] ?></td>
                        <td><img src="<?= get_image($row['image'], 'post') ?>" class="rounded-circle" style="width:30px;height:30px;object-fix:cover;"></td>
                        <td><?= date("j F Y", strtotime($row['date'])) ?></td>
                        <td>
                            <a class="btn btn-success sub me-1" href="<?= ROOT ?>/admin/posts/edit/<?= $row['id'] ?>"><i class="bi bi-pencil"></i></a>
                            <a class="btn btn-danger sub ms-1" href="<?= ROOT ?>/admin/posts/delete/<?= $row['id'] ?>"><i class="bi bi-trash-fill"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
    <div class="row">
        <div class="col-6">
            <a class="btn btn-primary sub" href="<?= $PAGE['first_link'] ?>">First Page</a>
        </div>
        <div class="col-3">
            <a class="btn btn-primary sub float-end" href="<?= $PAGE['prev_link'] ?>">Previous Page</a>
        </div>
        <div class="col-3">
            <a class="btn btn-primary sub float-end" href="<?= $PAGE['next_link'] ?>">Next Page</a>
        </div>
    </div>
<?php endif; ?>