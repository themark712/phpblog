<?php if ($action == 'add') : ?>
    <h1 class="h3 mb-3 fw-normal">Create category</h1>
    <div class="row">
        <form method="post" enctype="multipart/form-data">
            <?php if (!empty($errors)) : ?>
                <div class="alert alert-danger p-2 ps-3">
                    Create failed:<br>
                </div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-6">
                <input name="category" type="text" class="form-control ps-4" id="category" placeholder="Category name" maxlength="25" value="<?= old_value('category') ?>">
                <label for="category" class="ps-4">Category name</label>
            </div>
            <?php if (!empty($errors['category'])) : ?>
                <div class="text-danger ms-2"><?= $errors['category'] ?></div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-6">
                <select name="disabled" class="form-control form-select ps-4">
                    <option value="">--select--</option>
                    <option value="0">yes</option>
                    <option value="1">no</option>
                </select>
                <label for="disabled" class="ps-4">Active</label>
            </div>
            <?php if (!empty($errors['disabled'])) : ?>
                <div class="text-danger ms-2"><?= $errors['role'] ?></div>
            <?php endif; ?>
            <div class="form-floating mt-2 col-6">
                <button class="btn btn-primary w-50 py-2 mt-2 float-start" type="submit">Create Category</button>
                <a class="btn btn-secondary w-25 py-2 mt-2 float-end" href="<?= ROOT ?>/admin/categories">Back</a>
            </div>
        </form>
    </div>

<?php elseif ($action == 'edit') : ?>
    <h1 class="h3 mb-3 fw-normal">Edit category</h1>
    <div class="row">
        <form method="post" enctype="multipart/form-data">
            <?php if (!empty($row)) : ?>
                <?php if (!empty($errors)) : ?>
                    <div class="alert alert-danger p-2 ps-3">
                        Update failed: 
                    </div>
                <?php endif; ?>
                <div class="form-floating mt-2 col-6">
                    <input name="category" type="text" class="form-control ps-4" id="category" placeholder="category name" maxlength="25" value=<?= old_value('category', $row['category']) ?>>
                    <label for="category" class="ps-4">Category name</label>
                </div>
                <?php if (!empty($errors['category'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['category'] ?></div>
                <?php endif; ?>
                <div class="form-floating mt-2 col-6">
                    <select name="disabled" class="form-control form-select ps-4">
                        <option value="">--select--</option>
                        <option value="0" <?=old_select('disabled','0',$row['disabled'])?>>yes</option>
                        <option value="1" <?=old_select('disabled','1',$row['disabled'])?>>no</option>
                    </select>
                    <label for="disabled" class="ps-4">Active</label>
                </div>
                <?php if (!empty($errors['role'])) : ?>
                    <div class="text-danger ms-2"><?= $errors['disabled'] ?></div>
                <?php endif; ?>
                <div class="form-floating mt-3 col-6">
                    <button class="btn btn-primary w-50 float-start" type="submit">Save</button>
                    <a class="btn btn-secondary  w-25 float-end" href="<?= ROOT ?>/admin/categories">Back</a>
                </div>
            <?php else : ?>
                <div class="alert alert-danger">Category record not found</div>
            <?php endif; ?>
        </form>
    </div>

<?php elseif ($action == 'delete') : ?>
    <h1 class="h3 mb-3 fw-normal">Delete category</h1>
    <div class="row">
        <form method="post">
            <?php if (!empty($row)) : ?>
                <div class="form-floating py-0 mt-2 col-6">
                    <div class="form-control p-3" id="id"><?= $id ?></div>
                </div>
                <div class="form-floating p-0 mt-2 col-6">
                    <div class="form-control p-3" id="category"><?= old_value('category', $row['category']) ?></div>
                </div>
                <div class="form-floating p-0 mt-2 col-6">
                    <div class="form-control p-3" id="email"><?= old_value('slug', $row['slug']) ?></div>
                </div>
                <div class="form-floating mt-3 col-6">
                    <button class="btn btn-danger w-50 float-start" type="submit">Delete</button>
                    <a class="btn btn-secondary  w-25 float-end" href="<?= ROOT ?>/admin/categories">Back</a>
                </div>
            <?php else : ?>
                <div class="alert alert-danger">Category record not found</div>
            <?php endif; ?>
        </form>
    </div>

<?php else : ?>
    <h4>Categories <a class="btn btn-primary sub" href="<?= ROOT ?>/admin/categories/add">Add New</a></h4>

    <div class="table-responsive">
        <table class="table">
            <tr>
                <th>Category ID</th>
                <th>Category</th>
                <th>Slug</th>
                <th>Active</th>
                <th>Action</th>
            </tr>

            <?php
                $limit = 10;
                $offset = ($PAGE['page_number'] - 1) * $limit;

                $query = "SELECT * FROM blog_categories ORDER BY category limit $limit offset $offset";
                $rows = query($query);
            ?>

            <?php if (!empty($rows)) : ?>
                <?php foreach ($rows as $row) : ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= esc($row['category']) ?></td>
                        <td><?= $row['slug'] ?></td>
                        <td><?= $row['disabled'] ? 'no' : 'yes' ?></td>
                        <td>
                            <a class="btn btn-success sub me-1" href="<?= ROOT ?>/admin/categories/edit/<?= $row['id'] ?>"><i class="bi bi-pencil"></i></button>
                                <a class="btn btn-danger sub ms-1" href="<?= ROOT ?>/admin/categories/delete/<?= $row['id'] ?>"><i class="bi bi-trash-fill"></i></button>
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